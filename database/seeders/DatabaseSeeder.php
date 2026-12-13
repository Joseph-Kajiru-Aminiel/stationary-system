<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->call(RolesAndPermissionsSeeder::class);

        $admin = User::updateOrCreate(
            ['email' => env('JK_ADMIN_EMAIL', 'admin@jkstationary.test')],
            [
                'name' => 'Msimamizi',
                'role' => 'admin',
                'password' => Hash::make(env('JK_ADMIN_PASSWORD', 'ChangeMe123!')),
                'is_active' => true,
                'must_change_password' => false,
                'password_changed_at' => now(),
                'email_verified_at' => now(),
            ],
        );
        $admin->forceFill(['email_verified_at' => now()])->save();
        $admin->syncRoles('admin');

        $cashier = User::updateOrCreate(
            ['email' => env('JK_CASHIER_EMAIL', 'cashier@jkstationary.test')],
            [
                'name' => 'Mhudumu wa Mauzo',
                'role' => 'cashier',
                'password' => Hash::make(env('JK_CASHIER_PASSWORD', 'ChangeMe123!')),
                'is_active' => true,
                'must_change_password' => false,
                'password_changed_at' => now(),
                'email_verified_at' => now(),
            ],
        );
        $cashier->forceFill(['email_verified_at' => now()])->save();
        $cashier->syncRoles('cashier');

        $categories = [
            ['name' => 'Daftari', 'slug' => 'daftari', 'description' => 'Daftari na vitabu vya shule na ofisi.', 'icon' => '📒'],
            ['name' => 'Kalamu na Penseli', 'slug' => 'kalamu-na-penseli', 'description' => 'Kalamu, penseli na vifaa vya kuandikia.', 'icon' => '✏️'],
            ['name' => 'Vifaa vya Ofisi', 'slug' => 'vifaa-vya-ofisi', 'description' => 'Vifaa muhimu vya kupanga na kutumia ofisini.', 'icon' => '📎'],
            ['name' => 'Mikoba', 'slug' => 'mikoba', 'description' => 'Mikoba ya shule, kazi na kompyuta.', 'icon' => '🎒'],
            ['name' => 'Sanaa na Ufundi', 'slug' => 'sanaa-na-ufundi', 'description' => 'Vifaa vya ubunifu, kuchora na kazi za mikono.', 'icon' => '🎨'],
            ['name' => 'Planners', 'slug' => 'planners', 'description' => 'Vitabu vya kupanga muda na malengo.', 'icon' => '🗓️'],
            ['name' => 'Zawadi', 'slug' => 'zawadi', 'description' => 'Vifaa vya stationery vinavyofaa kama zawadi.', 'icon' => '🎁'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                [...$category, 'is_active' => true],
            );
        }

        $products = [
            ['Daftari la Spiral A5', 'daftari', 1800, 2500, 3000, 'daftari', 'images/prod-daftari-spiral.jpg'],
            ['Daftari la Mazoezi A4', 'daftari', 1200, 1800, 2200, 'daftari', 'images/cat-daftari.jpg'],
            ['Daftari la Hard Cover', 'daftari', 3500, 5000, 6000, 'daftari', null],
            ['Seti ya Rangi za Maji', 'sanaa-na-ufundi', 2500, 3500, 4200, 'seti', 'images/cat-sanaa.svg'],
            ['Kalamu ya Gel ya Bluu', 'kalamu-na-penseli', 500, 1000, 1200, 'kalamu', 'images/prod-kalamu-gel.jpg'],
            ['Kalamu ya Gel Nyeusi', 'kalamu-na-penseli', 500, 1000, 1200, 'kalamu', 'images/cat-kalamu.jpg'],
            ['Penseli HB', 'kalamu-na-penseli', 300, 600, 800, 'penseli', null],
            ['Highlighters 6 Rangi', 'kalamu-na-penseli', 3000, 4500, 5500, 'seti', 'images/prod-highlighters.svg'],
            ['Marker ya Kudumu', 'kalamu-na-penseli', 800, 1500, 1800, 'kalamu', null],
            ['Seti ya Marker za Ubao', 'kalamu-na-penseli', 2500, 3800, 4500, 'seti', null],
            ['Desk Organizer', 'vifaa-vya-ofisi', 6500, 9000, 11000, 'kifaa', 'images/prod-desk-organizer.svg'],
            ['Karatasi A4 Ream', 'vifaa-vya-ofisi', 9500, 12500, 14500, 'ream', null],
            ['Stapler Ndogo', 'vifaa-vya-ofisi', 2800, 4000, 4800, 'kifaa', null],
            ['Paper Clips', 'vifaa-vya-ofisi', 700, 1200, 1500, 'pakiti', 'images/prod-paper-clips.svg'],
            ['Folder ya A4', 'vifaa-vya-ofisi', 900, 1500, 1800, 'moja', null],
            ['Mkoba wa Shule', 'mikoba', 18000, 25000, 30000, 'moja', 'images/cat-mikoba.svg'],
            ['Mkoba wa Laptop', 'mikoba', 28000, 38000, 45000, 'moja', null],
            ['Planner ya Mwaka', 'planners', 6000, 8500, 10000, 'moja', 'images/prod-planner.svg'],
            ['Planner ya Wiki', 'planners', 4000, 6000, 7200, 'moja', 'images/cat-planners.svg'],
            ['Seti ya Zawadi ya Stationery', 'zawadi', 9000, 13000, 15500, 'seti', 'images/cat-zawadi.svg'],
        ];

        foreach ($products as $index => [$name, $categorySlug, $buyPrice, $sellPrice, $oldPrice, $unit, $image]) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();
            $slug = Str::slug($name);

            Product::updateOrCreate(
                ['sku' => 'JK-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT)],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => $slug,
                    'description' => "Bidhaa bora ya {$name}, inafaa kwa shule na ofisi.",
                    'image' => $image,
                    'buy_price' => $buyPrice,
                    'sell_price' => $sellPrice,
                    'old_price' => $oldPrice,
                    'offer_price' => $index % 4 === 0 ? $sellPrice - 200 : null,
                    'stock' => 12 + ($index % 9),
                    'min_stock' => 5,
                    'low_stock_alert' => 5,
                    'unit' => $unit,
                    'is_featured' => $index < 6,
                    'is_active' => true,
                ],
            );
        }

        $customers = [
            ['Asha Mwakipesile', '0712345001', 'asha@example.test', 'Moshi'],
            ['Juma Hassan', '0712345002', 'juma@example.test', 'Pasua'],
            ['Neema Mushi', '0712345003', 'neema@example.test', 'Rau'],
            ['Baraka Kweka', '0712345004', 'baraka@example.test', 'Moshi mjini'],
            ['Rose Mollel', '0712345005', 'rose@example.test', 'Kilimanjaro'],
        ];

        foreach ($customers as [$name, $phone, $email, $address]) {
            Customer::updateOrCreate(
                ['phone' => $phone],
                [
                    'name' => $name,
                    'email' => $email,
                    'address' => $address,
                    'notes' => null,
                    'debt_limit' => 100000,
                ],
            );
        }

        $settings = [
            'store_name' => 'JK Stationary',
            'store_tagline' => 'STATIONERY STORE',
            'store_phone' => '+255679103431',
            'store_whatsapp' => '255679103431',
            'store_email' => 'josephkajiru44@gmail.com',
            'store_address' => 'Moshi, Kilimanjaro, Tanzania',
            'receipt_footer' => 'Asante kwa kununua JK Stationary.',
            'currency' => 'Tsh',
            'cashier_discount_limit' => '10',
            'default_low_stock' => '5',
            'receipt_size' => '80mm',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            cache()->forget('store-setting.'.$key);
        }
    }
}
