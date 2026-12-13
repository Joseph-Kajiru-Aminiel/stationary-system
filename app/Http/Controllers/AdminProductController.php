<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index() { $this->authorize('viewAny',\App\Models\Product::class); $query=\App\Models\Product::with('category'); if(!request()->user()->can('products.view_cost_price')) $query->select(['id','category_id','name','slug','sku','barcode','sell_price','stock','low_stock_alert','is_active','is_featured','created_at','updated_at']); $products=$query->latest()->paginate(20); return view('admin.products.index',compact('products')); }
    public function create() { $this->authorize('create',\App\Models\Product::class); return view('admin.products.form',['product'=>null,'categories'=>\App\Models\Category::all()]); }
    public function store(Request $request) {
        $this->authorize('create',\App\Models\Product::class);
        $data=$request->validate(['name'=>'required|string|max:255','category_id'=>'required|exists:categories,id','sku'=>'required|string|max:100|unique:products,sku','barcode'=>'nullable|string|max:100','buy_price'=>'required|numeric|min:0','sell_price'=>'required|numeric|min:0','stock'=>'required|integer|min:0','low_stock_alert'=>'required|integer|min:0']);
        \Illuminate\Support\Facades\DB::transaction(function () use ($data,$request) {
            $data['slug']=\Illuminate\Support\Str::slug($data['name']).'-'.uniqid();
            $data['is_active']=$request->boolean('is_active');
            $product=\App\Models\Product::create($data);
            if ($product->stock>0) {
                \App\Models\StockMovement::create([
                    'product_id'=>$product->id,'user_id'=>$request->user()->id,'type'=>'adjustment',
                    'quantity'=>$product->stock,'balance_after'=>$product->stock,'reason'=>'Stoo ya mwanzo ya bidhaa.',
                ]);
            }
        });
        return redirect()->route('admin.bidhaa.index')->with('success','Bidhaa imeongezwa.');
    }
    public function edit(\App\Models\Product $product) { $this->authorize('update',$product); if(!request()->user()->can('products.view_cost_price')) $product->makeHidden('buy_price'); return view('admin.products.form',['product'=>$product,'categories'=>\App\Models\Category::all()]); }
    public function update(Request $request,\App\Models\Product $product) {
        $this->authorize('update',$product);
        $rules=['name'=>'required|string|max:255','category_id'=>'required|exists:categories,id','sku'=>'required|string|max:100|unique:products,sku,'.$product->id,'barcode'=>'nullable|string|max:100','low_stock_alert'=>'required|integer|min:0'];
        if ($request->user()->can('products.view_cost_price')) $rules['buy_price']=['required','numeric','min:0'];
        if ($request->user()->can('products.edit_sell_price')) $rules['sell_price']=['required','numeric','min:0'];
        $data=$request->validate($rules);
        $data['is_active']=$request->boolean('is_active'); $product->update($data);
        return redirect()->route('admin.bidhaa.index')->with('success','Bidhaa imesasishwa.');
    }
    public function destroy(\App\Models\Product $product) { $this->authorize('delete',$product); $product->delete(); return back()->with('success','Bidhaa imefutwa.'); }
}
