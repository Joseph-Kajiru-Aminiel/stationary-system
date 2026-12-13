<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Sale,Expense,Debt,Order,Product,Payment,SaleItem,AuditLog,User,Customer};
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request) {
        $this->authorize('reports.financial');
        $period = $request->string('period')->toString() ?: 'month';
        $custom = $request->date('date');
        $start = match($period) {
            'today' => now()->startOfDay(),
            'week' => now()->startOfWeek(),
            'year' => now()->startOfYear(),
            'custom' => $custom ? $custom->copy()->startOfDay() : now()->startOfDay(),
            default => now()->startOfMonth(),
        };
        $end = match($period) {
            'custom' => $custom ? $custom->copy()->endOfDay() : now()->endOfDay(),
            default => now()->endOfDay(),
        };
        $duration = $start->diffInSeconds($end) ?: 1;
        $previousStart = $start->copy()->subSeconds($duration);
        $previousEnd = $start->copy()->subSecond();

        $data = Cache::remember("admin.dashboard.$period.".$start->format('Y-m-d').".{$request->input('date')}", 300, function () use ($start,$end,$previousStart,$previousEnd) {
            $salesQuery = Sale::whereBetween('created_at',[$start,$end]);
            $previousSales = Sale::whereBetween('created_at',[$previousStart,$previousEnd]);
            $salesTotal=(float)$salesQuery->sum('total');
            $previousTotal=(float)$previousSales->sum('total');
            $expenses=(float)Expense::whereBetween('spent_at',[$start,$end])->sum('amount');
            $cost=(float)SaleItem::whereHas('sale',fn($q)=>$q->whereBetween('created_at',[$start,$end]))->get()->sum(fn($item)=>(float)$item->cost_price*(int)$item->quantity);
            $profit=$salesTotal-$cost-$expenses;
            $transactionCount=$salesQuery->count();
            $change=fn($current,$previous)=>$previous>0 ? round((($current-$previous)/$previous)*100,1) : ($current>0 ? 100 : 0);

            $salesByDay=Sale::selectRaw('DATE(created_at) date, SUM(total) total')
                ->where('created_at','>=',now()->subDays(30))->groupBy('date')->orderBy('date')->get();
            $profitByDay=SaleItem::selectRaw('DATE(sales.created_at) date, SUM(sale_items.subtotal - (sale_items.cost_price * sale_items.quantity)) profit')
                ->join('sales','sales.id','=','sale_items.sale_id')->where('sales.created_at','>=',now()->subDays(30))->groupBy('date')->orderBy('date')->get();
            $paymentMethods=Payment::selectRaw('method, SUM(amount) total')->whereBetween('paid_at',[$start,$end])->groupBy('method')->get();
            $paymentLabels=$paymentMethods->map(function($payment){
                return match($payment->method) {
                    'cash'=>'Cash','mpesa'=>'M-Pesa','tigopesa'=>'Tigo Pesa','airtel'=>'Airtel Money','halopesa'=>'HaloPesa','bank'=>'Benki',default=>ucfirst($payment->method),
                };
            })->values()->all();
            $categorySales=SaleItem::selectRaw('categories.name, SUM(sale_items.subtotal) total')->join('products','products.id','=','sale_items.product_id')->join('categories','categories.id','=','products.category_id')->join('sales','sales.id','=','sale_items.sale_id')->whereBetween('sales.created_at',[$start,$end])->groupBy('categories.name')->orderByDesc('total')->limit(8)->get();
            $topProducts=SaleItem::selectRaw('products.id, products.name, SUM(sale_items.quantity) quantity, SUM(sale_items.subtotal) total')->join('products','products.id','=','sale_items.product_id')->join('sales','sales.id','=','sale_items.sale_id')->whereBetween('sales.created_at',[$start,$end])->groupBy('products.id','products.name')->orderByDesc('quantity')->limit(5)->get();
            $cashierRows=Sale::selectRaw('user_id, SUM(total) total, COUNT(*) transactions')->whereBetween('created_at',[now()->startOfDay(),now()->endOfDay()])->groupBy('user_id')->orderByDesc('total')->limit(5)->get();
            $cashierNames=User::whereIn('id',$cashierRows->pluck('user_id')->filter())->pluck('name','id');
            $cashiers=$cashierRows->map(function($row) use ($cashierNames) {
                $row->cashier_name=$cashierNames->get($row->user_id,'Muuza');
                return $row;
            });
            $debtRows=Debt::selectRaw('customer_id, SUM(amount-paid_amount) balance')->where('status','!=','paid')->groupBy('customer_id')->havingRaw('SUM(amount-paid_amount)>0')->orderByDesc('balance')->limit(5)->get();
            $customers=Customer::whereIn('id',$debtRows->pluck('customer_id')->filter())->get(['id','name','phone'])->keyBy('id');
            $debtCustomers=$debtRows->map(function($row) use ($customers) {
                $customer=$customers->get($row->customer_id);
                $row->customer_name=$customer?->name ?? 'Mteja';
                $row->customer_phone=$customer?->phone ?? '';
                return $row;
            });
            $lowStock=Product::with('category')->whereColumn('stock','<=','low_stock_alert')->orderBy('stock')->limit(8)->get();
            $orders=Order::with('customer')->whereIn('status',['new','preparing','ready'])->latest()->limit(6)->get();
            $auditLogs=AuditLog::with('user')->latest()->limit(8)->get();

            return [
                'sales'=>$salesTotal,'previous_sales'=>$previousTotal,'profit'=>$profit,'expenses'=>$expenses,'transactions'=>$transactionCount,
                'debt'=>(float)Debt::where('status','!=','paid')->sum(DB::raw('amount-paid_amount')),
                'stockValue'=>(float)Product::selectRaw('SUM(stock*buy_price) value')->value('value'),
                'lowStockCount'=>Product::whereColumn('stock','<=','low_stock_alert')->count(),
                'newOrders'=>Order::where('status','new')->count(),
                'salesChange'=>$change($salesTotal,$previousTotal),
                'salesByDay'=>$salesByDay,'profitByDay'=>$profitByDay,'paymentMethods'=>$paymentMethods,'paymentLabels'=>$paymentLabels,'categorySales'=>$categorySales,'topProducts'=>$topProducts,'cashiers'=>$cashiers,'debtCustomers'=>$debtCustomers,'lowStock'=>$lowStock,'orders'=>$orders,'auditLogs'=>$auditLogs,
            ];
        });
        return view('admin.dashboard',['stats'=>$data,'period'=>$period,'customDate'=>$custom?->format('Y-m-d')]);
    }
}
