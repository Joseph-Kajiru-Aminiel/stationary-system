<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class InitialPasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.force-password');
    }

    public function update(Request $request): RedirectResponse
    {
        $data=$request->validate(['password'=>['required',Password::defaults(),'confirmed']]);
        $user=$request->user();
        $user->forceFill(['password'=>Hash::make($data['password']),'must_change_password'=>false,'password_changed_at'=>now()])->save();
        auth()->logoutOtherDevices($data['password']);
        $request->session()->regenerate();

        $destination=match(true){
            $user->hasRole('admin')=>route('admin.dashboard'),
            $user->hasRole('cashier')=>route('cashier.dashboard'),
            $user->hasRole('stock_keeper')=>route('stock.dashboard'),
            default=>route('home'),
        };
        return redirect()->intended($destination)->with('success','Nenosiri limebadilishwa kwa usalama.');
    }
}
