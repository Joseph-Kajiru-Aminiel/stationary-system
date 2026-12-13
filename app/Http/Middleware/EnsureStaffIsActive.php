<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            abort(403, 'Akaunti hii imesimamishwa. Wasiliana na msimamizi.');
        }

        if ($request->user()) {
            $timeoutMinutes=max(1,(int)Setting::value('session_timeout_minutes',30));
            if (($request->user()->hasRole('cashier') || $request->user()->hasRole('Cashier')) && str_starts_with((string)$request->route()?->getName(),'cashier.')) {
                $timeoutMinutes=min($timeoutMinutes,10);
            }
            $lastActivity=(int)$request->session()->get('staff.last_activity',now()->timestamp);
            if (now()->timestamp-$lastActivity > $timeoutMinutes*60) {
                auth()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')->with('status','Muda wa kutotumia mfumo umeisha. Ingia tena.');
            }
            $request->session()->put('staff.last_activity',now()->timestamp);
        }

        return $next($request);
    }
}
