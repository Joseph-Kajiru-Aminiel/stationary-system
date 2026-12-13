<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Product,Category,Order};

class PublicStoreController extends Controller
{
    public function home() {
        $featured = Product::with(['category','images'])->where('is_featured',true)->where('is_active',true)->take(8)->get();
        $offers = Product::with(['category','images'])->whereNotNull('offer_price')->whereColumn('offer_price','<','sell_price')->where('is_active',true)->take(4)->get();
        $newest = Product::with(['category','images'])->where('is_active',true)->latest()->take(8)->get();
        $categories = Category::withCount(['products'=>fn($query)=>$query->where('is_active',true)])->where('is_active',true)->take(8)->get();
        $store = [
            'name'=>\App\Models\Setting::value('store_name','JK Developer Stationary'),
            'address'=>\App\Models\Setting::value('store_address','Moshi, Kilimanjaro, Tanzania'),
            'phone'=>\App\Models\Setting::value('store_phone','+255 754 000 000'),
            'hours'=>\App\Models\Setting::value('store_hours','Jumatatu–Jumamosi, 2:00 asubuhi – 12:00 jioni'),
        ];
        return view('store.home', compact('featured','offers','newest','categories','store'));
    }
    public function products(Request $request) {
        $products = Product::with('category')->where('is_active',true)->when($request->category,fn($q,$v)=>$q->whereHas('category',fn($c)=>$c->where('slug',$v)))
            ->when($request->q,fn($q,$v)=>$q->where(fn($search)=>$search->where('name','like',"%{$v}%")->orWhere('sku','like',"%{$v}%")->orWhere('barcode','like',"%{$v}%")))
            ->when($request->sort==='price_low',fn($q)=>$q->orderBy('sell_price'))
            ->when($request->sort==='price_high',fn($q)=>$q->orderByDesc('sell_price'))->paginate(12)->withQueryString();
        $categories = Category::where('is_active',true)->get();
        return view('store.products', compact('products','categories'));
    }
    public function show(Product $product) {
        abort_unless($product->is_active,404);
        return view('store.show', ['product'=>$product->load('category','images')]);
    }
    public function cart() { return view('store.cart'); }
    public function addToCart(Request $request, Product $product) {
        abort_unless($product->is_active,404);
        $cart = session()->get('cart', []);
        $cart[$product->id] = ['id'=>$product->id,'name'=>$product->name,'price'=>$product->offer_price ?? $product->sell_price,'quantity'=>($cart[$product->id]['quantity']??0)+1];
        session()->put('cart',$cart);
        return back()->with('success','Bidhaa imeongezwa kwenye kikapu.');
    }
    public function checkout(Request $request) {
        if ($request->isMethod('post')) {
            $data=$request->validate(['customer_name'=>'required|string|max:100','phone'=>'required|string|max:20','address'=>'required|string|max:255','delivery_type'=>'required|in:pickup,delivery']);
            $cart=session('cart',[]);
            abort_if(!$cart,422,'Kikapu kiko tupu.');
            $total=collect($cart)->sum(fn($i)=>$i['price']*$i['quantity']);
            $fee=$data['delivery_type']==='delivery'?5000:0;
            $order=Order::create([...$data,'order_number'=>'JK-'.now()->format('YmdHis'),'delivery_fee'=>$fee,'total'=>$total+$fee,'status'=>'new']);
            foreach($cart as $item){ $order->items()->create(['product_id'=>$item['id'],'quantity'=>$item['quantity'],'unit_price'=>$item['price'],'subtotal'=>$item['price']*$item['quantity']]); }
            session()->forget('cart');
            return redirect()->route('track.show',['order'=>$order->order_number])->with('success','Oda imepokelewa! Namba yako ni '.$order->order_number);
        }
        return view('store.checkout');
    }
    public function track(Request $request) { $order=$request->order ? Order::where('order_number',$request->order)->first() : null; return view('store.track',['order'=>$order]); }
}
