<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'sales.create','sales.view_own','sales.view_all','sales.return','sales.return_approve','sales.delete','receipts.reprint',
            'payments.receive','debts.view','debts.collect','debts.remind',
            'customers.view','customers.create','customers.edit','customers.delete',
            'products.view','products.create','products.edit','products.delete','products.edit_sell_price','products.view_cost_price','products.import','products.print_barcode',
            'stock.view','stock.receive','stock.adjust','stock.take','stock.view_movements',
            'suppliers.manage','purchases.create','purchases.view',
            'orders.view','orders.update_status','print_jobs.view','print_jobs.update',
            'expenses.manage','reports.financial','reports.sales_own','reports.stock',
            'notifications.send','notifications.templates','users.manage','roles.manage','settings.manage','audit.view','shift.close',
        ];
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin=Role::findOrCreate('admin','web');
        $cashier=Role::findOrCreate('cashier','web');
        $stock=Role::findOrCreate('stock_keeper','web');

        foreach ([
            'Admin' => 'admin',
            'Cashier' => 'cashier',
            'Stock Keeper' => 'stock_keeper',
        ] as $legacy => $canonical) {
            $oldRole=Role::query()->where('name',$legacy)->where('guard_name','web')->first();
            if ($oldRole && $oldRole->name === $legacy && $oldRole->name !== $canonical) {
                foreach ($oldRole->users as $user) {
                    $user->assignRole($canonical);
                    $user->removeRole($oldRole);
                }
                if ($oldRole->users()->count() === 0) $oldRole->delete();
            }
        }

        $admin->syncPermissions(Permission::all());
        $cashier->syncPermissions([
            'sales.create','sales.view_own','sales.return','receipts.reprint',
            'payments.receive','debts.view','debts.collect','debts.remind',
            'customers.view','customers.create','customers.edit',
            'products.view','orders.view','orders.update_status',
            'print_jobs.view','print_jobs.update','reports.sales_own','shift.close',
        ]);
        $stock->syncPermissions([
            'products.view','products.create','products.edit','products.view_cost_price','products.import','products.print_barcode',
            'stock.view','stock.receive','stock.adjust','stock.take','stock.view_movements',
            'suppliers.manage','purchases.create','purchases.view','reports.stock',
        ]);
    }
}
