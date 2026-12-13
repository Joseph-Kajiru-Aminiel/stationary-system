<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool { return $user->can('products.view'); }
    public function view(User $user, Product $product): bool { return $user->can('products.view'); }
    public function create(User $user): bool { return $user->can('products.create'); }
    public function update(User $user, Product $product): bool { return $user->can('products.edit'); }
    public function delete(User $user, Product $product): bool { return $user->can('products.delete'); }
    public function changeSellPrice(User $user): bool { return $user->can('products.edit_sell_price'); }
    public function viewCostPrice(User $user): bool { return $user->can('products.view_cost_price'); }
}
