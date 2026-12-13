<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Debt;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CashierController extends Controller
{
    public function index()
    {
        $user = request()->user();
        $this->authorize('sales.view_own');
        $todayStart = today()->startOfDay();
        $todayEnd = today()->endOfDay();
        $salesQuery = $user->can('sales.view_all') ? Sale::query() : Sale::where('user_id', $user->id);
        $mySales = (clone $salesQuery)->whereBetween('created_at', [$todayStart, $todayEnd]);
        $todaySales=(clone $mySales)->with('payments')->get();
        $todayTotal=(float)$todaySales->sum('total');
        $todayCount=$todaySales->count();
        $paymentRows=$todaySales->flatMap(fn($sale)=>$sale->payments);
        $methods=$paymentRows->groupBy('method')->map(fn($rows)=>(float)$rows->sum('amount'));
        $cash=(float)($methods['cash'] ?? 0);
        $hourly=(clone $salesQuery)->whereBetween('created_at',[$todayStart,$todayEnd])->get(['created_at','total'])
            ->groupBy(fn($sale)=>$sale->created_at->format('H'))
            ->map(fn($rows,$hour)=> (object)['hour'=>(int)$hour,'total'=>(float)$rows->sum('total')])
            ->sortKeys();
        $hourlyLabels=$hourly->pluck('hour')->map(fn($hour)=>str_pad((string)$hour,2,'0',STR_PAD_LEFT).':00')->values()->all();
        $hourlyTotals=$hourly->pluck('total')->values()->all();
        return view('cashier.dashboard', [
            'products' => Product::query()->select(['id','name','sku','barcode','sell_price','stock'])->where('is_active', true)->where('stock', '>', 0)->orderBy('name')->get(),
            'customers' => Customer::orderBy('name')->get(),
            'todayTotal' => $todayTotal,
            'todayCount' => $todayCount,
            'cashTotal' => $cash,
            'methodTotals' => $methods,
            'hourly' => $hourly,
            'hourlyLabels' => $hourlyLabels,
            'hourlyTotals' => $hourlyTotals,
            'recentSales' => (clone $salesQuery)->with(['customer','payments'])->latest()->take(10)->get(),
            'pendingOrders' => \App\Models\Order::whereIn('status',['new','preparing','ready'])->latest()->take(6)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Sale::class);
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'paid' => ['required', 'numeric', 'min:0'],
            'method' => ['required', 'in:cash,mpesa,tigopesa,airtel,halopesa,bank'],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
        ]);
        $discountLimit = $request->user()->can('sales.view_all')
            ? null
            : (float)\App\Models\Setting::value('cashier_discount_limit',0);

        $sale = DB::transaction(function () use ($data, $request, $discountLimit) {
            $lines = [];
            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $product = Product::whereKey($item['product_id'])->lockForUpdate()->firstOrFail();
                if (!$product->is_active || $product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Stoo haitoshi kwa bidhaa: {$product->name}.",
                    ]);
                }

                $lineTotal = (float) $product->sell_price * $item['quantity'];
                $subtotal += $lineTotal;
                $lines[] = ['product' => $product, 'quantity' => $item['quantity'], 'subtotal' => $lineTotal];
            }

            $discount = (float) ($data['discount'] ?? 0);
            $total = $subtotal - $discount;
            $paid = (float) $data['paid'];
            if ($discount > $subtotal || $paid > $total) {
                throw ValidationException::withMessages(['paid' => 'Punguzo au malipo yamezidi jumla ya mauzo.']);
            }
            if ($discountLimit !== null && $discount > $subtotal * $discountLimit / 100) {
                throw ValidationException::withMessages(['discount' => "Punguzo linazidi kiwango cha {$discountLimit}% kilichowekwa na Admin."]);
            }

            $customer = isset($data['customer_id']) ? Customer::findOrFail($data['customer_id']) : null;
            $balance = $total - $paid;
            if ($balance > 0) {
                if (!$customer) {
                    throw ValidationException::withMessages(['customer_id' => 'Chagua mteja kwa mauzo ya deni.']);
                }
                $existingDebt = Debt::where('customer_id', $customer->id)
                    ->where('status', '!=', 'paid')
                    ->get()
                    ->sum(fn (Debt $debt) => (float) $debt->amount - (float) $debt->paid_amount);
                if ($existingDebt + $balance > (float) $customer->debt_limit) {
                    throw ValidationException::withMessages(['paid' => 'Deni hili litazidi kikomo cha deni cha mteja.']);
                }
            }

            $sale = Sale::create([
                'customer_id' => $customer?->id,
                'user_id' => $request->user()->id,
                'invoice_number' => 'JK-S-' . Str::upper(Str::random(10)),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => 0,
                'total' => $total,
                'paid' => $paid,
                'status' => $balance <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'debt'),
            ]);

            foreach ($lines as $line) {
                $product = $line['product'];
                $product->decrement('stock', $line['quantity']);
                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $line['quantity'],
                    'unit_price' => $product->sell_price,
                    'cost_price' => $product->buy_price,
                    'subtotal' => $line['subtotal'],
                ]);
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'type' => 'sale',
                    'quantity' => -$line['quantity'],
                    'balance_after' => $product->fresh()->stock,
                    'reason' => 'Mauzo ' . $sale->invoice_number,
                ]);
            }

            if ($paid > 0) {
                $sale->payments()->create([
                    'user_id' => $request->user()->id,
                    'method' => $data['method'],
                    'transaction_reference' => $data['transaction_reference'] ?? null,
                    'amount' => $paid,
                ]);
            }
            if ($balance > 0) {
                $sale->debts()->create([
                    'customer_id' => $customer->id,
                    'amount' => $total,
                    'paid_amount' => $paid,
                    'status' => $paid > 0 ? 'partial' : 'open',
                ]);
            }

            return $sale;
        });

        return redirect()->route('cashier.dashboard')->with('success', "Mauzo {$sale->invoice_number} yamehifadhiwa.");
    }
}
