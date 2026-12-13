<?php

namespace App\Http\Controllers;

use App\Models\{AuditLog,Customer,Expense,Order,Payment,PrintJob,Product,Purchase,Sale,StockMovement,Supplier};
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
    private const PERMISSIONS=[
        'sales'=>'sales.view_all','my-sales'=>'sales.view_own','customers'=>'customers.view',
        'purchases'=>'purchases.view','printing'=>'print_jobs.view','expenses'=>'expenses.manage',
        'reports'=>'reports.financial','stock-reports'=>'reports.stock','notifications'=>'notifications.send',
        'audit'=>'audit.view','orders'=>'orders.view','price-search'=>'products.view','suppliers'=>'suppliers.manage',
        'barcode'=>'products.print_barcode','stock-take'=>'stock.take','receiving'=>'stock.receive','shift'=>'shift.close',
    ];

    public function show(string $section): View
    {
        abort_unless(isset(self::PERMISSIONS[$section]),404);
        Gate::authorize(self::PERMISSIONS[$section]);
        $role=auth()->user()->hasRole('cashier')?'cashier':(auth()->user()->hasRole('stock_keeper')?'stock_keeper':'admin');
        abort_unless($this->sectionAllowedForRole($section,$role),403);
        [$title,$columns,$rows]=$this->dataFor($section);

        return view('admin.workspace.index',compact('section','title','columns','rows','role'));
    }

    private function sectionAllowedForRole(string $section,string $role): bool
    {
        $allowed=[
            'admin'=>['sales','customers','purchases','printing','expenses','reports','stock-reports','notifications','audit','orders'],
            'cashier'=>['my-sales','customers','printing','orders','price-search','shift'],
            'stock_keeper'=>['purchases','stock-reports','suppliers','barcode','stock-take','receiving'],
        ];
        return in_array($section,$allowed[$role] ?? [],true);
    }

    private function dataFor(string $section): array
    {
        return match($section) {
            'sales','my-sales' => [
                $section==='my-sales'?'Mauzo Yangu':'Mauzo',
                ['Risiti','Mteja','Muuza','Jumla','Hali','Tarehe'],
                ($section==='my-sales'?Sale::where('user_id',auth()->id()):Sale::query())->with(['customer','user'])->latest()->limit(30)->get()->map(fn($sale)=>[$sale->invoice_number,$sale->customer?->name ?? 'Mteja wa kawaida',$sale->user?->name ?? '—',number_format($sale->total).' TZS',$sale->status,$sale->created_at->format('d/m/Y H:i')]),
            ],
            'customers'=>['Wateja na Madeni',['Jina','Simu','Anwani','Kikomo cha deni'],Customer::latest()->limit(50)->get(['name','phone','address','debt_limit'])->map(fn($row)=>[$row->name,$row->phone,$row->address,number_format($row->debt_limit).' TZS'])],
            'purchases'=>['Manunuzi',['Rejea','Supplier','Jumla','Lipa','Hali','Tarehe'],Purchase::with('supplier')->latest()->limit(30)->get()->map(fn($row)=>[$row->reference,$row->supplier?->name ?? '—',number_format($row->total).' TZS',number_format($row->paid).' TZS',$row->status,$row->purchased_at?->format('d/m/Y')])],
            'suppliers'=>['Suppliers',['Jina','Simu','Barua pepe','Salio'],Supplier::latest()->limit(50)->get(['name','phone','email','balance'])->map(fn($row)=>[$row->name,$row->phone,$row->email,number_format($row->balance).' TZS'])],
            'orders'=>['Oda za Mtandaoni',['Oda','Mteja','Simu','Jumla','Hali'],Order::latest()->limit(30)->get()->map(fn($row)=>[$row->order_number,$row->customer_name,$row->phone,number_format($row->total).' TZS',$row->status])],
            'printing'=>['Kazi za Printing',['Huduma','Mteja','Idadi','Hali'],PrintJob::latest()->limit(30)->get()->map(fn($row)=>[$row->service ?? 'Printing',$row->customer_name ?? '—',$row->copies ?? '—',$row->status ?? '—'])],
            'expenses'=>['Matumizi',['Aina','Maelezo','Kiasi','Tarehe'],Expense::latest()->limit(30)->get()->map(fn($row)=>[$row->category,$row->description,number_format($row->amount).' TZS',$row->spent_at?->format('d/m/Y')])],
            'audit'=>['Audit Log',['Kitendo','Mtumiaji','Rekodi','Muda'],AuditLog::with('user')->latest()->limit(50)->get()->map(fn($row)=>[$row->action,$row->user?->name ?? '—',$row->model_type ? class_basename($row->model_type).' #'.$row->model_id : '—',$row->created_at->format('d/m/Y H:i')])],
            'price-search'=>['Tafuta Bei',['Bidhaa','SKU','Barcode','Bei ya kuuza','Stoo'],Product::select(['name','sku','barcode','sell_price','stock'])->where('is_active',true)->latest()->limit(50)->get()->map(fn($row)=>[$row->name,$row->sku,$row->barcode,number_format($row->sell_price).' TZS',$row->stock])],
            'stock-reports'=>['Ripoti za Stoo',['Bidhaa','SKU','Stoo','Bei ya kununua','Thamani ya stoo'],Product::select(['name','sku','stock','buy_price'])->where('is_active',true)->orderBy('name')->limit(50)->get()->map(fn($row)=>[$row->name,$row->sku,$row->stock,number_format($row->buy_price).' TZS',number_format($row->stock*$row->buy_price).' TZS'])],
            'notifications'=>['Notifications',[],collect()],
            'reports'=>['Ripoti za Fedha',[],collect()],
            'barcode'=>['Chapisha Barcode',[],collect()],
            'stock-take'=>['Stock Take',[],collect()],
            'receiving'=>['Pokea Bidhaa',[],collect()],
            'shift'=>['Funga Zamu',[],collect()],
            default=>abort(404),
        };
    }
}
