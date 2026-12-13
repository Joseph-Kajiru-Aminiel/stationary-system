<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasTable('roles') || ! Schema::hasTable('model_has_roles')) {
            return;
        }

        $assignedRoles = DB::table('users')
            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_type', 'App\\Models\\User')
            ->orderByRaw("CASE WHEN roles.name IN ('admin', 'Admin') THEN 0 ELSE 1 END")
            ->get(['users.id', 'roles.name']);

        foreach ($assignedRoles as $assignedRole) {
            $role = match (strtolower($assignedRole->name)) {
                'admin' => 'admin',
                'cashier' => 'cashier',
                'stock keeper', 'stock_keeper' => 'stock_keeper',
                default => null,
            };

            if ($role !== null) {
                DB::table('users')->where('id', $assignedRole->id)->update(['role' => $role]);
            }
        }
    }

    public function down(): void {}
};
