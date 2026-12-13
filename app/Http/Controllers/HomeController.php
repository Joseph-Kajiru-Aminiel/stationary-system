<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the JK Stationary storefront home page.
     */
    public function index(): View
    {
        $whatsappNumber = '255679103431';

        $heroSlides = [
            [
                'badge' => 'ANDIKA. PANGA. BUNI.',
                'title_line_1' => 'Kila Unachohitaji,',
                'title_line_2' => 'Mahali Pamoja.',
                'description' => 'Pata daftari bora, kalamu za kisasa, planners na vifaa vyote vya shule na ofisi kwa bei nafuu kote Tanzania.',
                'image' => 'images/hero-stationery-1.jpg',
                'image_alt' => 'Daftari za spiral, kikombe cha penseli na kalamu, mmea na ukuta wa pegboard wa JK Stationary',
            ],
            [
                'badge' => 'UBORA WA KUDUMU.',
                'title_line_1' => 'Vifaa Bora vya',
                'title_line_2' => 'Shule na Ofisi.',
                'description' => 'Kuanzia daftari za kurasa nene hadi vifaa vya dawati, kila bidhaa imechaguliwa kukidhi mahitaji yako ya kila siku.',
                'image' => 'images/hero-stationery-2.svg',
                'image_alt' => 'Planners za kifahari, kalamu na karatasi za kubandika za JK Stationary',
            ],
            [
                'badge' => 'AGIZA KWA URAHISI.',
                'title_line_1' => 'Buni, Andika na',
                'title_line_2' => 'Panga kwa Mtindo.',
                'description' => 'Agiza moja kwa moja kupitia WhatsApp au duka letu mtandaoni na uletewe haraka popote ulipo.',
                'image' => 'images/hero-stationery-3.svg',
                'image_alt' => 'Kalamu za gel, highlighters na vifaa vya kupanga meza kutoka JK Stationary',
            ],
        ];

        $features = [
            ['icon' => 'truck', 'title' => 'Usafirishaji', 'subtitle' => 'Ufikishaji wa haraka mjini'],
            ['icon' => 'wallet', 'title' => 'Malipo rahisi', 'subtitle' => 'M-Pesa, Tigo & Airtel'],
            ['icon' => 'badge', 'title' => 'Bidhaa bora', 'subtitle' => 'Ubora uliothibitishwa'],
            ['icon' => 'tag', 'title' => 'Bei nafuu', 'subtitle' => 'Punguzo na ofa za mara kwa mara'],
            ['icon' => 'chat', 'title' => 'Msaada wa haraka', 'subtitle' => 'Jibu papo hapo WhatsApp'],
        ];

        $categories = [
            ['name' => 'Daftari', 'slug' => 'daftari-vitabu', 'image' => 'images/cat-daftari.jpg'],
            ['name' => 'Kalamu na Penseli', 'slug' => 'kalamu-penseli', 'image' => 'images/cat-kalamu.jpg'],
            ['name' => 'Vifaa vya Ofisi', 'slug' => 'zana-za-ofisi', 'image' => 'images/cat-ofisi.svg'],
            ['name' => 'Mikoba', 'slug' => 'mikoba-ya-shule', 'image' => 'images/cat-mikoba.svg'],
            ['name' => 'Sanaa na Ufundi', 'slug' => 'sanaa-na-ufundi', 'image' => 'images/cat-sanaa.svg'],
            ['name' => 'Planners', 'slug' => 'planners', 'image' => 'images/cat-planners.svg'],
            ['name' => 'Zawadi', 'slug' => 'zawadi', 'image' => 'images/cat-zawadi.svg'],
        ];

        $bestsellers = $this->loadBestsellers();

        return view('home', [
            'whatsappNumber' => $whatsappNumber,
            'heroSlides' => $heroSlides,
            'features' => $features,
            'categories' => $categories,
            'bestsellers' => $bestsellers,
        ]);
    }

    /**
     * Load bestselling products safely using Schema::hasColumn checks and pad with sample items if fewer than 6.
     */
    private function loadBestsellers(): Collection
    {
        $products = collect();

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'name') && Schema::hasColumn('products', 'sell_price')) {
            $columns = ['id', 'name', 'sell_price'];
            $optionalColumns = ['slug', 'description', 'old_price', 'offer_price', 'image', 'unit', 'is_featured', 'is_active'];

            foreach ($optionalColumns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $columns[] = $column;
                }
            }

            $query = Product::query()->select($columns);

            if (Schema::hasColumn('products', 'is_active')) {
                $query->where('is_active', true);
            }

            if (Schema::hasColumn('products', 'is_featured')) {
                $query->orderByDesc('is_featured');
            }

            $dbProducts = $query->latest('id')->take(12)->get();
            $usedImages = [];

            foreach ($dbProducts as $index => $product) {
                $sellPrice = (float) $product->sell_price;
                $offerPrice = isset($product->offer_price) && $product->offer_price !== null ? (float) $product->offer_price : null;
                $oldPrice = isset($product->old_price) && $product->old_price !== null ? (float) $product->old_price : null;

                $currentPrice = ($offerPrice !== null && $offerPrice > 0 && $offerPrice < $sellPrice)
                    ? $offerPrice
                    : $sellPrice;

                if ($oldPrice === null && $currentPrice < $sellPrice) {
                    $oldPrice = $sellPrice;
                }

                $discountPercent = ($oldPrice !== null && $oldPrice > $currentPrice && $oldPrice > 0)
                    ? (int) round((($oldPrice - $currentPrice) / $oldPrice) * 100)
                    : null;

                $imagePath = $this->resolveProductImage(
                    $product->image ?? null,
                    (string) $product->name,
                    $index,
                    $usedImages
                );
                $usedImages[] = $imagePath;

                $unit = ! empty($product->unit) ? $product->unit : 'kipande';
                $description = ! empty($product->description)
                    ? Str::limit(strip_tags((string) $product->description), 65)
                    : "Ubora wa hali ya juu • Kipimo: {$unit}";

                $products->push([
                    'name' => $product->name,
                    'description' => $description,
                    'sell_price' => $currentPrice,
                    'old_price' => ($oldPrice !== null && $oldPrice > $currentPrice) ? $oldPrice : null,
                    'discount_percent' => $discountPercent,
                    'unit' => $unit,
                    'image' => $imagePath,
                    'slug' => $product->slug ?? null,
                ]);
            }
        }

        if ($products->count() < 6) {
            foreach ($this->fallbackProducts() as $fallback) {
                if ($products->count() >= 6) {
                    break;
                }
                $alreadyIncluded = $products->contains(
                    fn (array $item) => Str::lower($item['name']) === Str::lower($fallback['name'])
                );
                if (! $alreadyIncluded) {
                    $products->push($fallback);
                }
            }
        }

        return $products;
    }

    /**
     * Resolve a valid image path for a product, falling back to local curated stationery images.
     *
     * @param  array<int, string>  $usedImages
     */
    private function resolveProductImage(?string $imageColumn, string $name, int $index, array $usedImages = []): string
    {
        if (! empty($imageColumn)) {
            if (Str::startsWith($imageColumn, ['http://', 'https://'])) {
                return $imageColumn;
            }
            if (file_exists(public_path($imageColumn))) {
                return $imageColumn;
            }
            if (file_exists(public_path('storage/' . ltrim($imageColumn, '/')))) {
                return 'storage/' . ltrim($imageColumn, '/');
            }
        }

        $pool = [
            'images/prod-daftari-spiral.jpg',
            'images/prod-kalamu-gel.jpg',
            'images/prod-highlighters.svg',
            'images/prod-desk-organizer.svg',
            'images/prod-paper-clips.svg',
            'images/prod-planner.svg',
            'images/cat-daftari.jpg',
            'images/cat-kalamu.jpg',
        ];

        $lower = Str::lower($name);
        $preferred = null;

        if (Str::contains($lower, ['daftari', 'notebook', 'spiral', 'kitabu'])) {
            $preferred = 'images/prod-daftari-spiral.jpg';
        } elseif (Str::contains($lower, ['gel', 'kalamu', 'pen', 'penseli'])) {
            $preferred = 'images/prod-kalamu-gel.jpg';
        } elseif (Str::contains($lower, ['highlighter', 'rangi', 'marker'])) {
            $preferred = 'images/prod-highlighters.svg';
        } elseif (Str::contains($lower, ['organizer', 'desk', 'faili', 'folda', 'tray'])) {
            $preferred = 'images/prod-desk-organizer.svg';
        } elseif (Str::contains($lower, ['clip', 'rula', 'karatasi', 'stapler'])) {
            $preferred = 'images/prod-paper-clips.svg';
        } elseif (Str::contains($lower, ['planner', 'kalenda', 'diary', 'agenda'])) {
            $preferred = 'images/prod-planner.svg';
        }

        if ($preferred !== null && ! in_array($preferred, $usedImages, true)) {
            return $preferred;
        }

        foreach ($pool as $candidate) {
            if (! in_array($candidate, $usedImages, true)) {
                return $candidate;
            }
        }

        return $preferred ?? $pool[$index % count($pool)];
    }

    /**
     * Sample Swahili stationery products used to pad bestsellers when the database has fewer than 6 items.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fallbackProducts(): array
    {
        return [
            [
                'name' => 'Daftari la Spiral A5',
                'description' => 'Jalada gumu la rangi ya bluu, kurasa 160 laini zisizochuja wino.',
                'sell_price' => 6500,
                'old_price' => 8000,
                'discount_percent' => 19,
                'unit' => 'daftari',
                'image' => 'images/prod-daftari-spiral.jpg',
                'slug' => null,
            ],
            [
                'name' => 'Kalamu za Gel (10)',
                'description' => 'Seti ya kalamu 10 zinazoandika kwa ulaini na wino unaokauka haraka.',
                'sell_price' => 12000,
                'old_price' => 15000,
                'discount_percent' => 20,
                'unit' => 'pakiti',
                'image' => 'images/prod-kalamu-gel.jpg',
                'slug' => null,
            ],
            [
                'name' => 'Highlighters 6 Rangi',
                'description' => 'Rangi tulivu za pastel kwa kusisitiza maandishi muhimu darasani na ofisini.',
                'sell_price' => 9500,
                'old_price' => 12000,
                'discount_percent' => 21,
                'unit' => 'seti',
                'image' => 'images/prod-highlighters.svg',
                'slug' => null,
            ],
            [
                'name' => 'Desk Organizer',
                'description' => 'Chombo imara cha kupanga kalamu, karatasi na vifaa vidogo mezani.',
                'sell_price' => 25000,
                'old_price' => 32000,
                'discount_percent' => 22,
                'unit' => 'kipande',
                'image' => 'images/prod-desk-organizer.svg',
                'slug' => null,
            ],
            [
                'name' => 'Paper Clips',
                'description' => 'Klipu za chuma zenye rangi ya dhahabu na bluu kwa kufunga nyaraka.',
                'sell_price' => 4500,
                'old_price' => 6000,
                'discount_percent' => 25,
                'unit' => 'boksi',
                'image' => 'images/prod-paper-clips.svg',
                'slug' => null,
            ],
            [
                'name' => 'Planner ya Mwaka',
                'description' => 'Ratiba ya siku, wiki na malengo ya mwaka mzima yenye jalada maridadi.',
                'sell_price' => 18500,
                'old_price' => 22000,
                'discount_percent' => 16,
                'unit' => 'kipande',
                'image' => 'images/prod-planner.svg',
                'slug' => null,
            ],
        ];
    }
}
