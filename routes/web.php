<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicStoreController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StaffUserController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\WorkspaceController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/bidhaa',[PublicStoreController::class,'products'])->name('products');
Route::get('/bidhaa/{product:slug}',[PublicStoreController::class,'show'])->name('product.show');
Route::post('/bidhaa/{product}/cart',[PublicStoreController::class,'addToCart'])->name('cart.add');
Route::get('/huduma',fn()=>view('store.services'))->name('services');
Route::get('/kikapu',[PublicStoreController::class,'cart'])->name('cart');
Route::match(['get','post'],'/checkout',[PublicStoreController::class,'checkout'])->middleware('throttle:10,1')->name('checkout');
Route::get('/fuata-oda',[PublicStoreController::class,'track'])->name('track.show');
Route::view('/kuhusu','store.about')->name('about');
Route::view('/wasiliana','store.contact')->name('contact');
Route::get('/sitemap.xml',function(){
    return response()->view('store.sitemap',['products'=>Product::where('is_active',true)->get(['slug','updated_at'])])->header('Content-Type','application/xml');
})->name('sitemap');

Route::middleware(['auth','verified','staff.active','password.changed'])->group(function(){
    Route::get('/dashboard',function(){
        $user=request()->user();
        return match(true){
            $user->hasRole('admin')||$user->hasRole('Admin')=>redirect()->route('admin.dashboard'),
            $user->hasRole('cashier')||$user->hasRole('Cashier')=>redirect()->route('cashier.dashboard'),
            $user->hasRole('stock_keeper')||$user->hasRole('Stock Keeper')=>redirect()->route('stock.dashboard'),
            default=>abort(403),
        };
    })->middleware('password.changed')->name('dashboard');
    Route::get('/profile',[ProfileController::class,'edit'])->middleware('password.changed')->name('profile.edit');
    Route::patch('/profile',[ProfileController::class,'update'])->middleware('password.changed')->name('profile.update');
    Route::get('/password/change',[\App\Http\Controllers\Auth\InitialPasswordController::class,'edit'])->name('password.force');
    Route::put('/password/change',[\App\Http\Controllers\Auth\InitialPasswordController::class,'update'])->name('password.force.update');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function(){
        Route::get('/dashboard',[AdminDashboardController::class,'index'])->middleware('permission:reports.financial')->name('dashboard');
        Route::get('/workspace/{section}',[WorkspaceController::class,'show'])->name('workspace');
        Route::get('/users',[StaffUserController::class,'index'])->middleware('permission:users.manage')->name('users.index');
        Route::post('/users',[StaffUserController::class,'store'])->middleware('permission:users.manage')->name('users.store');
        Route::patch('/users/{user}/toggle',[StaffUserController::class,'toggle'])->middleware('permission:users.manage')->name('users.toggle');
        foreach (['store','sales','stock','notifications','users','roles','security'] as $settingSection) {
            Route::get('/settings/'.$settingSection,[SettingsController::class,'show'])->defaults('section',$settingSection)->middleware('permission:settings.manage')->name('settings.'.$settingSection);
        }
        foreach (['store','sales','stock','notifications','security'] as $settingSection) {
            Route::put('/settings/'.$settingSection,[SettingsController::class,'update'])->defaults('section',$settingSection)->middleware('permission:settings.manage')->name('settings.update.'.$settingSection);
        }
    });
    Route::redirect('/admin','/admin/dashboard')->middleware(['auth','role:admin']);

    Route::prefix('admin')->name('admin.')->group(function(){
        Route::get('/bidhaa',[AdminProductController::class,'index'])->middleware('permission:products.view')->name('bidhaa.index');
        Route::get('/bidhaa/create',[AdminProductController::class,'create'])->middleware('permission:products.create')->name('bidhaa.create');
        Route::post('/bidhaa',[AdminProductController::class,'store'])->middleware('permission:products.create')->name('bidhaa.store');
        Route::get('/bidhaa/{product}/edit',[AdminProductController::class,'edit'])->middleware('permission:products.edit')->name('bidhaa.edit');
        Route::put('/bidhaa/{product}',[AdminProductController::class,'update'])->middleware('permission:products.edit')->name('bidhaa.update');
        Route::patch('/bidhaa/{product}',[AdminProductController::class,'update'])->middleware('permission:products.edit')->name('bidhaa.update.patch');
        Route::delete('/bidhaa/{product}',[AdminProductController::class,'destroy'])->middleware('permission:products.delete')->name('bidhaa.destroy');
    });

    Route::prefix('cashier')->name('cashier.')->group(function(){
        Route::get('/dashboard',[CashierController::class,'index'])->middleware('permission:sales.create')->name('dashboard');
        Route::post('/sales',[CashierController::class,'store'])->middleware('permission:sales.create')->name('sales.store');
        Route::get('/workspace/{section}',[WorkspaceController::class,'show'])->middleware('role:cashier')->name('workspace');
    });
    Route::get('/admin/oda',[WorkspaceController::class,'show'])->defaults('section','orders')->middleware(['permission:orders.view','role:admin'])->name('admin.orders.index');

    Route::prefix('stock')->name('stock.')->group(function(){
        Route::get('/dashboard',[StockController::class,'index'])->middleware('permission:stock.view')->name('dashboard');
        Route::post('/adjustments',[StockController::class,'adjust'])->middleware('permission:stock.adjust')->name('adjustments.store');
        Route::get('/settings',[SettingsController::class,'show'])->defaults('section','stock')->middleware(['role:stock_keeper|admin','permission:stock.view'])->name('settings');
        Route::get('/workspace/{section}',[WorkspaceController::class,'show'])->middleware('role:stock_keeper')->name('workspace');
    });
    Route::get('/admin/orders/{order}/pdf',function(\App\Models\Order $order){
        $order->load('items.product');
        return app('dompdf.wrapper')->loadView('pdf.order',compact('order'))->download("oda-{$order->order_number}.pdf");
    })->middleware('permission:orders.view')->name('admin.orders.pdf');
});

require __DIR__.'/auth.php';
