<?php

namespace App\Policies;

use App\Models\User;

class StockPolicy
{
    public function view(User $user): bool { return $user->can('stock.view'); }
    public function receive(User $user): bool { return $user->can('stock.receive'); }
    public function adjust(User $user): bool { return $user->can('stock.adjust'); }
    public function take(User $user): bool { return $user->can('stock.take'); }
    public function viewMovements(User $user): bool { return $user->can('stock.view_movements'); }
}
