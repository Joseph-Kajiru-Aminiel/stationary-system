<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool { return $user->can('sales.view_all') || $user->can('sales.view_own'); }
    public function view(User $user, Sale $sale): bool { return $user->can('sales.view_all') || ($user->can('sales.view_own') && $sale->user_id === $user->id); }
    public function create(User $user): bool { return $user->can('sales.create'); }
    public function delete(User $user, Sale $sale): bool { return $user->can('sales.delete'); }
    public function return(User $user, Sale $sale): bool { return $user->can('sales.return'); }
    public function approveReturn(User $user, Sale $sale): bool { return $user->can('sales.return_approve'); }
}
