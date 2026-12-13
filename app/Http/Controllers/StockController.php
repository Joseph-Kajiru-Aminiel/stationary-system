<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function index()
    {
        $this->authorize('stock.view');
        $slowIds=\Illuminate\Support\Facades\DB::table('sale_items')->join('sales','sales.id','=','sale_items.sale_id')->where('sales.created_at','>=',now()->subDays(60))->select('product_id')->pluck('product_id');
        return view('stock.dashboard', [
            'products' => Product::with('category')->orderBy('name')->get(),
            'lowStock' => Product::whereColumn('stock', '<=', 'low_stock_alert')->orderBy('stock')->get(),
            'movements' => StockMovement::with(['product', 'user'])->latest()->take(20)->get(),
            'stats' => [
                'products'=>Product::count(),
                'value'=>(float)Product::sum(DB::raw('stock*buy_price')),
                'low'=>Product::whereColumn('stock','<=','low_stock_alert')->where('stock','>',0)->count(),
                'out'=>Product::where('stock','<=',0)->count(),
                'slow'=>Product::whereNotIn('id',$slowIds)->count(),
                'pendingPurchases'=>\App\Models\Purchase::whereIn('status',['unpaid','partial'])->count(),
            ],
            'categoryStock'=>Product::selectRaw('categories.name, SUM(products.stock) stock')->join('categories','categories.id','=','products.category_id')->groupBy('categories.name')->orderByDesc('stock')->get(),
            'fastMovers'=>\App\Models\SaleItem::selectRaw('products.name, SUM(sale_items.quantity) quantity')->join('products','products.id','=','sale_items.product_id')->join('sales','sales.id','=','sale_items.sale_id')->where('sales.created_at','>=',now()->subDays(60)->toDateString())->groupBy('products.name')->orderByDesc('quantity')->limit(8)->get(),
            'slowMovers'=>Product::with('category')->whereNotIn('id',$slowIds)->where('is_active',true)->orderBy('stock','desc')->limit(8)->get(),
            'suppliers'=>\App\Models\Supplier::with(['purchases'=>fn($q)=>$q->latest()->limit(3)])->whereHas('purchases')->limit(5)->get(),
        ]);
    }

    public function adjust(Request $request)
    {
        $this->authorize('stock.adjust');
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'not_in:0', 'between:-99999,99999'],
            'type' => ['required', 'in:purchase,adjustment,damage,return'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        if (in_array($data['type'], ['purchase', 'return'], true) && $data['quantity'] < 1) {
            throw ValidationException::withMessages(['quantity' => 'Manunuzi na bidhaa zilizorejeshwa lazima ziongeze stoo.']);
        }
        if ($data['type'] === 'damage' && $data['quantity'] > -1) {
            throw ValidationException::withMessages(['quantity' => 'Bidhaa iliyoharibika lazima ipunguze stoo.']);
        }

        DB::transaction(function () use ($data, $request) {
            $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();
            $newBalance = $product->stock + $data['quantity'];
            if ($newBalance < 0) {
                throw ValidationException::withMessages(['quantity' => 'Stoo haiwezi kuwa chini ya sifuri.']);
            }

            $product->update(['stock' => $newBalance]);
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'balance_after' => $newBalance,
                'reason' => $data['reason'],
            ]);
            AuditLog::create([
                'user_id'=>$request->user()->id,
                'action'=>'Amesahihisha stoo',
                'model_type'=>Product::class,
                'model_id'=>$product->id,
                'changes'=>[
                    'quantity'=>$data['quantity'],
                    'balance_after'=>$newBalance,
                    'reason'=>$data['reason'],
                    'type'=>$data['type'],
                ],
                'ip_address'=>$request->ip(),
            ]);
        });

        return redirect()->route('stock.dashboard')->with('success', 'Mabadiliko ya stoo yamehifadhiwa.');
    }
}
