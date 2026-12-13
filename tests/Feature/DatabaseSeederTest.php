<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_schema_has_the_fields_required_for_inventory_sales_and_notifications(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['role', 'is_active']));
        $this->assertTrue(Schema::hasColumns('categories', ['name', 'slug', 'description', 'image']));
        $this->assertTrue(Schema::hasColumns('products', [
            'category_id', 'image', 'buy_price', 'sell_price', 'old_price', 'stock', 'min_stock', 'unit', 'deleted_at',
        ]));
        $this->assertTrue(Schema::hasColumns('customers', ['name', 'phone', 'email', 'address', 'notes']));
        $this->assertTrue(Schema::hasColumns('sales', [
            'invoice_no', 'customer_id', 'user_id', 'subtotal', 'discount', 'total', 'paid_amount', 'balance', 'status', 'sold_at',
        ]));
        $this->assertTrue(Schema::hasColumns('sale_items', ['sale_id', 'product_id', 'quantity', 'unit_price', 'buy_price', 'line_total']));
        $this->assertTrue(Schema::hasColumns('payments', ['sale_id', 'user_id', 'amount', 'method', 'reference', 'paid_at']));
        $this->assertTrue(Schema::hasColumns('stock_movements', ['product_id', 'user_id', 'type', 'quantity', 'note']));
        $this->assertTrue(Schema::hasColumns('notifications', ['id', 'type', 'notifiable_type', 'notifiable_id', 'data', 'read_at']));
        $this->assertTrue(Schema::hasIndex('categories', 'categories_name_unique'));
        $this->assertTrue(Schema::hasIndex('customers', 'customers_phone_unique'));
        $this->assertTrue(Schema::hasIndex('sales', 'sales_invoice_no_unique'));
    }

    public function test_demo_seed_creates_jk_stationary_staff_catalog_and_customers(): void
    {
        $this->seed();

        $this->assertDatabaseCount('categories', 7);
        $this->assertDatabaseCount('products', 20);
        $this->assertDatabaseCount('customers', 5);
        $this->assertDatabaseCount('users', 2);

        $admin = User::where('email', 'admin@jkstationary.test')->firstOrFail();
        $this->assertNotNull($admin->email_verified_at);
        $this->assertTrue($admin->is_active);
        $this->assertFalse($admin->must_change_password);
        $this->assertTrue($admin->hasRole('admin'));
        $this->assertDatabaseHas('users', [
            'email' => 'cashier@jkstationary.test',
            'role' => 'cashier',
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'store_whatsapp',
            'value' => '255679103431',
        ]);
        $this->assertDatabaseHas('products', [
            'name' => 'Daftari la Spiral A5',
            'min_stock' => 5,
            'unit' => 'daftari',
        ]);
    }
}
