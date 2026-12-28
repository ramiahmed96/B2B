<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Trade lines an Egyptian import/export marketplace actually trades in.
     */
    public function run(): void
    {
        $tree = [
            ['Fresh produce', '🌾', 'Fruit and vegetables for export, graded and cold-chain ready.', [
                'Citrus', 'Dates', 'Grapes', 'Strawberries', 'Onions and garlic', 'Potatoes',
            ]],
            ['Processed food', '🥫', 'Shelf-stable Egyptian food products for import and private label.', [
                'Olive oil', 'Pickles and preserves', 'Juices and concentrates', 'Frozen vegetables', 'Halva and tahini',
            ]],
            ['Textiles and garments', '🧵', 'Egyptian long-staple cotton through to cut-and-sew.', [
                'Cotton yarn', 'Woven fabrics', 'Ready-made garments', 'Home textiles', 'Towels and bedding',
            ]],
            ['Building materials', '🧱', 'Construction inputs for regional projects.', [
                'Marble and granite', 'Ceramics and tiles', 'Cement and clinker', 'Steel and rebar', 'Insulation',
            ]],
            ['Chemicals and plastics', '⚗️', 'Industrial inputs, resins and fertilisers.', [
                'Polymer resins', 'Fertilisers', 'Industrial salts', 'Paints and coatings', 'Detergents',
            ]],
            ['Handicrafts and home', '🏺', 'Craft-led lines with export packaging.', [
                'Handmade rugs', 'Glassware', 'Copper and brass', 'Basketry', 'Fragrance and incense',
            ]],
            ['Machinery and parts', '⚙️', 'Equipment, spare parts and tooling.', [
                'Food processing machinery', 'Packaging machines', 'Pumps and valves', 'Spare parts', 'Hand tools',
            ]],
            ['Packaging and printing', '📦', 'Primary and secondary packaging.', [
                'Corrugated cartons', 'Flexible films', 'Labels and shrink sleeves', 'Glass containers', 'Caps and closures',
            ]],
            ['Leather and footwear', '👞', 'Tanned leather, components and finished shoes.', [
                'Finished leather', 'Shoe uppers', 'Footwear', 'Bags and wallets',
            ]],
            ['Cosmetics and personal care', '🧴', 'Formulation and contract manufacturing.', [
                'Skincare', 'Hair care', 'Essential oils', 'Contract manufacturing',
            ]],
        ];

        foreach ($tree as $rootPosition => [$name, $icon, $description, $children]) {
            $parent = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'parent_id' => null,
                    'icon' => $icon,
                    'description' => $description,
                    'position' => $rootPosition,
                    'is_active' => true,
                ],
            );

            foreach ($children as $childPosition => $childName) {
                Category::updateOrCreate(
                    ['slug' => Str::slug($childName)],
                    [
                        'name' => $childName,
                        'parent_id' => $parent->id,
                        'icon' => null,
                        'description' => null,
                        'position' => $childPosition,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
