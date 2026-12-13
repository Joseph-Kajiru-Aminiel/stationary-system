<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\StockMovement;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class PanelWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_cashier_can_use_pos_but_cannot_open_admin_pages_and_can_log_out(): void
    {
        $cashier = User::factory()->create();
        $cashier->assignRole('cashier');

        $this->assertTrue($cashier->hasRole('cashier'));
        $this->assertTrue($cashier->can('sales.create'));
        $this->assertTrue($cashier->can('sales.view_own'));
        $response=$this->actingAs($cashier)->get(route('cashier.dashboard'));
        if ($response->status()===403) $this->fail(strip_tags($response->getContent()));
        $response->assertOk();
        $this->actingAs($cashier)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($cashier)->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_pos_records_sale_and_reduces_stock_atomically(): void
    {
        $cashier = User::factory()->create();
        $cashier->assignRole('cashier');
        $product = $this->makeProduct(stock: 8);

        $response = $this->actingAs($cashier)->post(route('cashier.sales.store'), [
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'paid' => 3000,
            'method' => 'cash',
        ]);

        $response->assertRedirect(route('cashier.dashboard'));
        $sale = \App\Models\Sale::where('user_id', $cashier->id)->firstOrFail();
        $this->assertDatabaseHas('sales', [
            'id' => $sale->id,
            'user_id' => $cashier->id,
            'total' => 3000,
            'status' => 'paid',
            'invoice_no' => $sale->invoice_number,
            'paid_amount' => 3000,
            'balance' => 0,
        ]);
        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'buy_price' => 1000,
            'line_total' => 3000,
        ]);
        $this->assertDatabaseHas('payments', [
            'sale_id' => $sale->id,
            'user_id' => $cashier->id,
            'payable_type' => \App\Models\Sale::class,
        ]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 6]);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'quantity' => -2, 'balance_after' => 6]);
    }

    public function test_each_role_is_redirected_to_its_dashboard_and_cannot_open_other_dashboards(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $cashier = User::factory()->create();
        $cashier->assignRole('cashier');
        $keeper = User::factory()->create();
        $keeper->assignRole('stock_keeper');

        $this->actingAs($admin)->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($cashier)->get(route('dashboard'))->assertRedirect(route('cashier.dashboard'));
        $this->actingAs($keeper)->get(route('dashboard'))->assertRedirect(route('stock.dashboard'));

        $this->actingAs($cashier)->get(route('stock.dashboard'))->assertForbidden();
        $this->actingAs($cashier)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($keeper)->get(route('cashier.dashboard'))->assertForbidden();
        $this->actingAs($keeper)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_all_role_dashboards_render_successfully(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $cashier = User::factory()->create();
        $cashier->assignRole('cashier');
        $keeper = User::factory()->create();
        $keeper->assignRole('stock_keeper');

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($cashier)->get(route('cashier.dashboard'))->assertOk();
        $this->actingAs($keeper)->get(route('stock.dashboard'))->assertOk();
    }

    public function test_stock_keeper_can_record_a_damage_adjustment(): void
    {
        $keeper = User::factory()->create();
        $keeper->assignRole('stock_keeper');
        $product = $this->makeProduct(stock: 8);

        $response = $this->actingAs($keeper)->post(route('stock.adjustments.store'), [
            'product_id' => $product->id,
            'quantity' => -2,
            'type' => 'damage',
            'reason' => 'Zimeharibika',
        ]);

        $response->assertRedirect(route('stock.dashboard'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 6]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'user_id' => $keeper->id,
            'type' => 'damage',
            'quantity' => -2,
            'balance_after' => 6,
        ]);
        $this->assertDatabaseHas('audit_logs',[
            'action'=>'Amesahihisha stoo',
            'model_type'=>Product::class,
            'model_id'=>$product->id,
        ]);
    }

    public function test_cashier_dashboard_does_not_expose_buy_price(): void
    {
        $cashier=User::factory()->create();
        $cashier->assignRole('cashier');
        $product=$this->makeProduct(stock:8);
        $product->update(['buy_price'=>987654321]);

        $this->actingAs($cashier)->get(route('cashier.dashboard'))
            ->assertOk()
            ->assertDontSee('buy_price')
            ->assertDontSee('987654321');
    }

    public function test_non_admin_cannot_open_store_settings(): void
    {
        $cashier=User::factory()->create();
        $cashier->assignRole('cashier');
        $keeper=User::factory()->create();
        $keeper->assignRole('stock_keeper');

        $this->actingAs($cashier)->get(route('admin.settings.store'))->assertForbidden();
        $this->actingAs($keeper)->get(route('admin.settings.store'))->assertForbidden();
    }

    public function test_stock_keeper_can_view_but_not_edit_stock_settings(): void
    {
        $keeper=User::factory()->create();
        $keeper->assignRole('stock_keeper');

        $this->actingAs($keeper)->get(route('stock.settings'))
            ->assertOk()
            ->assertDontSee('name="default_low_stock"');
        $this->actingAs($keeper)->put(route('admin.settings.update.stock'),[
            'default_low_stock'=>5,
        ])->assertForbidden();
    }

    public function test_stock_keeper_cannot_change_sell_price_or_stock_in_product_edit(): void
    {
        $keeper=User::factory()->create();
        $keeper->assignRole('stock_keeper');
        $product=$this->makeProduct(stock:8);

        $this->actingAs($keeper)->put(route('admin.bidhaa.update',$product),[
            'name'=>$product->name,
            'category_id'=>$product->category_id,
            'sku'=>$product->sku,
            'buy_price'=>$product->buy_price,
            'sell_price'=>99,
            'stock'=>0,
            'low_stock_alert'=>$product->low_stock_alert,
            'is_active'=>'1',
        ])->assertRedirect(route('admin.bidhaa.index'));

        $this->assertDatabaseHas('products',[
            'id'=>$product->id,
            'sell_price'=>1500,
            'stock'=>8,
        ]);
    }

    public function test_sms_api_key_is_encrypted_and_never_rendered_back(): void
    {
        $admin=User::factory()->create();
        $admin->assignRole('admin');
        $secret='sms-provider-test-key';

        $this->actingAs($admin)->put(route('admin.settings.update.notifications'),[
            'sms_provider'=>'Beem',
            'sms_api_key'=>$secret,
            'sms_sender_name'=>'Duka',
        ])->assertSessionHasNoErrors();

        $stored=Setting::where('key','sms_api_key')->value('value');
        $this->assertNotSame($secret,$stored);
        $this->assertSame($secret,Crypt::decryptString($stored));
        $this->get(route('admin.settings.notifications'))
            ->assertOk()
            ->assertSee('API key imehifadhiwa.')
            ->assertDontSee($secret);
    }

    public function test_admin_created_staff_can_sign_in_and_must_change_password(): void
    {
        $admin=User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->post(route('admin.users.store'),[
            'name'=>'Mfanyakazi Mpya',
            'email'=>'mfanyakazi@example.test',
            'phone'=>'0712345678',
            'role'=>'cashier',
        ])->assertSessionHas('temporary_password');

        $staff=User::where('email','mfanyakazi@example.test')->firstOrFail();
        $this->assertNotNull($staff->email_verified_at);
        $this->assertTrue($staff->must_change_password);
        $this->assertTrue($staff->hasRole('cashier'));
        $this->actingAs($staff)->get(route('cashier.dashboard'))->assertRedirect(route('password.force'));
    }

    private function makeProduct(int $stock): Product
    {
        $category = Category::create(['name' => 'Daftari', 'slug' => 'daftari', 'is_active' => true]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Daftari A4',
            'slug' => 'daftari-a4',
            'sku' => 'TEST-A4',
            'buy_price' => 1000,
            'sell_price' => 1500,
            'stock' => $stock,
            'low_stock_alert' => 3,
            'is_active' => true,
        ]);
    }
}
