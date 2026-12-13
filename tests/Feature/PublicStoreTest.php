<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_sitemap_are_available_to_visitors(): void
    {
        $category=Category::create(['name'=>'Daftari','slug'=>'daftari','is_active'=>true]);
        Product::create([
            'category_id'=>$category->id,'name'=>'Daftari A4','slug'=>'daftari-a4',
            'sku'=>'DAF-A4','buy_price'=>1000,'sell_price'=>1500,'offer_price'=>1200,
            'stock'=>10,'low_stock_alert'=>2,'is_active'=>true,'is_featured'=>true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kila Unachohitaji,')
            ->assertSee('Mahali Pamoja.')
            ->assertSee('NUNUA KWA KATEGORIA')
            ->assertSee('ZINAZOUZWA ZAIDI')
            ->assertSee('OFA YA MUDA MFUPI')
            ->assertSee('Endelea kupata habari');

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<urlset', false)
            ->assertSee('daftari-a4');
    }

    public function test_inactive_product_is_not_publicly_viewable(): void
    {
        $category=Category::create(['name'=>'Daftari','slug'=>'daftari','is_active'=>true]);
        $product=Product::create([
            'category_id'=>$category->id,'name'=>'Bidhaa iliyozimwa','slug'=>'bidhaa-iliy-ozimwa',
            'sku'=>'OFF-001','buy_price'=>1000,'sell_price'=>1500,'stock'=>4,
            'low_stock_alert'=>2,'is_active'=>false,
        ]);

        $this->get(route('product.show',$product->slug))->assertNotFound();
    }
}
