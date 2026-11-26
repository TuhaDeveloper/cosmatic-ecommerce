<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BranchProductStock;
use App\Models\Brand;
use App\Models\GeneralSetting;
use App\Models\Product;
use App\Models\ProductServiceCategory;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class DemoProductSeeder extends Seeder
{
    /**
     * Seed 18 demo cosmetics products with pricing and initial branch stock.
     */
    public function run(): void
    {
        $categoryId = ProductServiceCategory::where('status', 'active')->value('id')
            ?? ProductServiceCategory::value('id');
        $brandId = Brand::value('id');
        $unitId = Unit::value('id');
        $userId = User::value('id');

        $settings = GeneralSetting::first();
        $branchId = ($settings && $settings->ecommerce_source_type === 'branch' && $settings->ecommerce_source_id)
            ? $settings->ecommerce_source_id
            : Branch::value('id');

        $products = [
            ['name' => 'Glow Radiance Vitamin C Serum 30ml', 'price' => 1250, 'wholesale' => 980, 'cost' => 750, 'discount' => 1150, 'qty' => 45],
            ['name' => 'Hydra Boost Hyaluronic Acid Gel 50ml', 'price' => 1100, 'wholesale' => 860, 'cost' => 650, 'discount' => 0, 'qty' => 60],
            ['name' => 'Niacinamide 10% + Zinc Pore Clarifying Serum', 'price' => 950, 'wholesale' => 740, 'cost' => 560, 'discount' => 880, 'qty' => 50],
            ['name' => 'UV Shield Matte Sunscreen SPF 50+ PA++++', 'price' => 890, 'wholesale' => 690, 'cost' => 520, 'discount' => 820, 'qty' => 80],
            ['name' => 'Gentle Rice Water Foaming Cleanser 150ml', 'price' => 720, 'wholesale' => 560, 'cost' => 420, 'discount' => 0, 'qty' => 70],
            ['name' => 'Rosewater Soothing Facial Toner 200ml', 'price' => 650, 'wholesale' => 500, 'cost' => 380, 'discount' => 590, 'qty' => 55],
            ['name' => 'Ceramide Barrier Repair Night Cream 50g', 'price' => 1450, 'wholesale' => 1150, 'cost' => 880, 'discount' => 1290, 'qty' => 35],
            ['name' => 'Velvet Matte Liquid Lipstick - Rose Nude', 'price' => 580, 'wholesale' => 440, 'cost' => 320, 'discount' => 0, 'qty' => 90],
            ['name' => 'Velvet Matte Liquid Lipstick - Berry Crush', 'price' => 580, 'wholesale' => 440, 'cost' => 320, 'discount' => 520, 'qty' => 75],
            ['name' => 'Silk Touch Full Coverage Foundation 30ml', 'price' => 1650, 'wholesale' => 1300, 'cost' => 980, 'discount' => 1490, 'qty' => 40],
            ['name' => 'Waterproof Volume Boost Mascara 10ml', 'price' => 690, 'wholesale' => 520, 'cost' => 390, 'discount' => 0, 'qty' => 65],
            ['name' => 'Precision Waterproof Liquid Eyeliner - Black', 'price' => 450, 'wholesale' => 340, 'cost' => 240, 'discount' => 0, 'qty' => 100],
            ['name' => 'Peach Glow Baked Mineral Blush 8g', 'price' => 780, 'wholesale' => 600, 'cost' => 450, 'discount' => 690, 'qty' => 48],
            ['name' => 'Micellar Cleansing Water Sensitive Skin 250ml', 'price' => 620, 'wholesale' => 480, 'cost' => 360, 'discount' => 0, 'qty' => 85],
            ['name' => '24K Gold Under-Eye Hydrogel Patches (60 pcs)', 'price' => 990, 'wholesale' => 770, 'cost' => 580, 'discount' => 890, 'qty' => 42],
            ['name' => 'Aloe & Green Tea Oil-Free Moisturizer 100ml', 'price' => 840, 'wholesale' => 650, 'cost' => 490, 'discount' => 780, 'qty' => 62],
            ['name' => 'Argan Oil Repair Hair Serum 100ml', 'price' => 1150, 'wholesale' => 900, 'cost' => 680, 'discount' => 1050, 'qty' => 38],
            ['name' => 'Lip Sleeping Mask Berry Complex 20g', 'price' => 540, 'wholesale' => 410, 'cost' => 300, 'discount' => 0, 'qty' => 72],
        ];

        foreach ($products as $index => $item) {
            $sku = sprintf('DEMO-COS-%03d', $index + 1);
            $slug = Str::slug($item['name']) . '-' . strtolower($sku);

            $product = Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'name' => $item['name'],
                    'slug' => $slug,
                    'type' => 'product',
                    'style_number' => $sku,
                    'short_desc' => 'Demo cosmetics product — edit name, description, and image anytime.',
                    'description' => '<p>' . e($item['name']) . ' is a demo product created for catalog setup. Replace this description and upload your product image when ready.</p>',
                    'category_id' => $categoryId,
                    'brand_id' => $brandId,
                    'unit_id' => $unitId,
                    'branch_id' => $branchId,
                    'price' => $item['price'],
                    'wholesale_price' => $item['wholesale'],
                    'cost' => $item['cost'],
                    'discount' => $item['discount'],
                    'status' => 'active',
                    'has_variations' => false,
                    'manage_stock' => true,
                    'alert_quantity' => 5,
                    'free_delivery' => false,
                    'show_in_ecommerce' => true,
                ]
            );

            if ($branchId) {
                BranchProductStock::updateOrCreate(
                    [
                        'branch_id' => $branchId,
                        'product_id' => $product->id,
                    ],
                    [
                        'quantity' => $item['qty'],
                        'opening_stock' => $item['qty'],
                        'updated_by' => $userId,
                        'last_updated_at' => now(),
                    ]
                );
            }
        }

        Artisan::call('cache:clear');
        $this->command?->info('Seeded ' . count($products) . ' demo cosmetics products.');
    }
}
