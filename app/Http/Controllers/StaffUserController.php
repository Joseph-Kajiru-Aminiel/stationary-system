<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffUserController extends Controller
{
    public function index(): View
    {
        $this->authorize('users.manage');
        $users=User::with('roles')->latest()->paginate(20);
        return view('admin.users.index',compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('users.manage');
        $data=$request->validate([
            'name'=>['required','string','max:120'],
            'email'=>['required','email','max:190','unique:users,email'],
            'phone'=>['nullable','string','max:30'],
            'role'=>['required',Rule::in(['admin','cashier','stock_keeper'])],
        ]);
        $temporaryPassword=Str::password(16);
        $user=User::create([
            'name'=>$data['name'],'email'=>$data['email'],'phone'=>$data['phone'] ?? null,
            'password'=>$temporaryPassword,'is_active'=>true,'must_change_password'=>true,
        ]);
        $user->forceFill(['email_verified_at'=>now()])->save();
        $user->assignRole($data['role']);
        AuditLog::create(['user_id'=>$request->user()->id,'action'=>'Ameunda akaunti ya mfanyakazi','model_type'=>User::class,'model_id'=>$user->id,'changes'=>['role'=>$data['role'],'email'=>$user->email],'ip_address'=>$request->ip()]);

        return back()->with('temporary_password',$temporaryPassword)->with('success','Akaunti imeundwa. Mpe mfanyakazi nenosiri la muda; atalibadilisha anapoingia.');
    }

    public function toggle(Request $request,User $user): RedirectResponse
    {
        $this->authorize('users.manage');
        abort_if($user->is($request->user()),422,'Huwezi kuzima akaunti yako mwenyewe.');
        $old=$user->is_active;
        $user->update(['is_active'=>!$old]);
        AuditLog::create(['user_id'=>$request->user()->id,'action'=>$user->is_active?'Amewezesha akaunti':'Amesimamisha akaunti','model_type'=>User::class,'model_id'=>$user->id,'changes'=>['is_active'=>['old'=>$old,'new'=>$user->is_active]],'ip_address'=>$request->ip()]);
        return back()->with('success',$user->is_active?'Akaunti imewezeshwa.':'Akaunti imesimamishwa.');
    }
}
