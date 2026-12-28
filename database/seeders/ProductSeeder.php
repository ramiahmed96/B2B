<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Realistic Egyptian export lines, priced per unit with MOQs an importer
     * would actually see. Prices are illustrative seed data, not live quotes.
     */
    public function run(): void
    {
        $catalogue = [
            'citrus' => [
                ['Valencia oranges, export grade', 'kg', 20000, 0.42, 0.68, 'USD'],
                ['Navel oranges, calibre 72-80', 'kg', 24000, 0.55, 0.82, 'USD'],
                ['Egyptian lemons, class I', 'kg', 8000, 0.48, 0.70, 'USD'],
            ],
            'dates' => [
                ['Medjool dates, jumbo', 'kg', 2000, 2.10, 3.40, 'USD'],
                ['Barhi dates, khalal stage', 'kg', 3000, 1.40, 2.05, 'USD'],
                ['Deglet Nour dates, pitted', 'kg', 5000, 1.15, 1.80, 'USD'],
            ],
            'grapes' => [
                ['Early Sweet white grapes', 'kg', 6000, 1.10, 1.65, 'USD'],
                ['Crimson seedless grapes', 'kg', 6000, 1.25, 1.90, 'USD'],
            ],
            'strawberries' => [
                ['Frozen strawberries, IQF', 'kg', 12000, 0.95, 1.35, 'USD'],
                ['Fresh Festival strawberries', 'kg', 3000, 1.30, 1.95, 'USD'],
            ],
            'onions-and-garlic' => [
                ['Red onions, 40-60mm', 'kg', 28000, 0.20, 0.34, 'USD'],
                ['Fresh garlic, peeled cloves', 'kg', 4000, 1.05, 1.60, 'USD'],
            ],
            'potatoes' => [
                ['Spunta potatoes, washed', 'kg', 26000, 0.24, 0.38, 'USD'],
                ['Frozen french fries, 9mm', 'kg', 10000, 0.75, 1.05, 'USD'],
            ],
            'olive-oil' => [
                ['Extra virgin olive oil, 5L tin', 'tin', 500, 22.00, 28.50, 'USD'],
                ['Bulk extra virgin olive oil', 'litre', 2000, 4.10, 5.30, 'USD'],
            ],
            'pickles-and-preserves' => [
                ['Pickled cucumbers, 720ml jar', 'carton', 300, 9.50, 12.80, 'USD'],
                ['Fig jam, private label', 'carton', 400, 11.00, 14.20, 'USD'],
            ],
            'juices-and-concentrates' => [
                ['Concentrated orange juice, 65 Brix', 'drum', 120, 780.00, 890.00, 'USD'],
                ['Mango puree, aseptic', 'drum', 150, 620.00, 740.00, 'USD'],
            ],
            'frozen-vegetables' => [
                ['Frozen okra, zero', 'kg', 10000, 0.85, 1.20, 'USD'],
                ['Frozen artichoke bottoms', 'kg', 5000, 1.60, 2.30, 'USD'],
            ],
            'halva-and-tahini' => [
                ['Tahini, 800g jar', 'carton', 350, 18.00, 23.50, 'USD'],
                ['Plain halva, 1kg block', 'carton', 300, 21.00, 26.00, 'USD'],
            ],
            'cotton-yarn' => [
                ['Giza 86 combed cotton yarn, Ne 30', 'kg', 1500, 4.80, 6.10, 'USD'],
                ['Carded cotton yarn, Ne 20', 'kg', 2000, 3.90, 5.00, 'USD'],
            ],
            'woven-fabrics' => [
                ['Poplin shirting, 120 gsm', 'metre', 3000, 1.85, 2.60, 'USD'],
                ['Twill bottom-weight, 240 gsm', 'metre', 2500, 2.40, 3.30, 'USD'],
            ],
            'ready-made-garments' => [
                ['Men’s cotton shirt, cut and sew', 'piece', 1200, 6.20, 9.40, 'USD'],
                ['Kids’ jersey set, 100% cotton', 'piece', 2000, 3.10, 4.80, 'USD'],
            ],
            'home-textiles' => [
                ['Cotton bath towel, 500 gsm', 'piece', 3000, 2.60, 3.90, 'USD'],
                ['Percale bed sheet set', 'set', 1500, 8.50, 12.40, 'USD'],
            ],
            'towels-and-bedding' => [
                ['Hotel-grade towel bundle', 'set', 800, 14.00, 19.50, 'USD'],
                ['Cotton duvet cover, 200 TC', 'piece', 1200, 9.20, 13.10, 'USD'],
            ],
            'marble-and-granite' => [
                ['Galala beige marble slab', 'm²', 400, 32.00, 46.00, 'USD'],
                ['Grey granite block, 1.2 m³', 'block', 60, 210.00, 280.00, 'USD'],
            ],
            'ceramics-and-tiles' => [
                ['Porcelain floor tile 60x60', 'm²', 1200, 5.60, 7.90, 'USD'],
                ['Glazed wall tile 25x40', 'm²', 1500, 4.20, 5.90, 'USD'],
            ],
            'cement-and-clinker' => [
                ['Ordinary Portland cement 50kg', 'tonne', 500, 62.00, 74.00, 'USD'],
                ['Grey clinker, bulk', 'tonne', 5000, 38.00, 46.00, 'USD'],
            ],
            'steel-and-rebar' => [
                ['Deformed rebar B500B, 12mm', 'tonne', 200, 560.00, 620.00, 'USD'],
                ['Hot rolled steel coil', 'tonne', 300, 590.00, 650.00, 'USD'],
            ],
            'insulation' => [
                ['Rock wool insulation board', 'm³', 300, 48.00, 62.00, 'USD'],
                ['EPS foam panel, 40mm', 'm²', 1000, 4.10, 5.60, 'USD'],
            ],
            'polymer-resins' => [
                ['PVC resin SG-5, 25kg bag', 'tonne', 40, 780.00, 860.00, 'USD'],
                ['HDPE film grade pellets', 'tonne', 40, 940.00, 1020.00, 'USD'],
            ],
            'fertilisers' => [
                ['Urea 46% granular, bulk', 'tonne', 200, 330.00, 380.00, 'USD'],
                ['Calcium nitrate, 25kg bag', 'tonne', 100, 410.00, 460.00, 'USD'],
            ],
            'industrial-salts' => [
                ['Sodium chloride, industrial grade', 'tonne', 500, 55.00, 68.00, 'USD'],
                ['Sodium sulphate, 99%', 'tonne', 100, 180.00, 215.00, 'USD'],
            ],
            'paints-and-coatings' => [
                ['Water-based wall paint, 20L', 'pail', 400, 34.00, 44.00, 'USD'],
                ['Anti-corrosive primer, 18L', 'pail', 300, 41.00, 52.00, 'USD'],
            ],
            'detergents' => [
                ['Liquid laundry detergent, 4L', 'carton', 500, 12.40, 16.20, 'USD'],
                ['Dishwash gel, 1L', 'carton', 800, 8.10, 10.60, 'USD'],
            ],
            'handmade-rugs' => [
                ['Hand-knotted wool rug 2x3m', 'piece', 30, 420.00, 610.00, 'USD'],
                ['Kilim flatweave runner', 'piece', 60, 180.00, 260.00, 'USD'],
            ],
            'glassware' => [
                ['Hand-blown water glass, set of 6', 'set', 400, 11.00, 15.50, 'USD'],
                ['Cut glass serving bowl', 'piece', 300, 14.00, 19.00, 'USD'],
            ],
            'copper-and-brass' => [
                ['Hand-hammered copper tray', 'piece', 150, 28.00, 41.00, 'USD'],
                ['Brass lantern, medium', 'piece', 200, 19.00, 27.50, 'USD'],
            ],
            'basketry' => [
                ['Palm leaf storage basket', 'piece', 600, 6.40, 9.20, 'USD'],
                ['Woven bread basket, natural', 'piece', 800, 4.10, 6.30, 'USD'],
            ],
            'fragrance-and-incense' => [
                ['Bakhoor incense, 50g pack', 'carton', 300, 26.00, 34.00, 'USD'],
                ['Jasmine essential oil, 10ml', 'piece', 500, 9.50, 13.20, 'USD'],
            ],
            'food-processing-machinery' => [
                ['Date pitting line, 500 kg/h', 'unit', 1, 18500.00, 24000.00, 'USD'],
                ['Citrus juicing line, 2 t/h', 'unit', 1, 42000.00, 56000.00, 'USD'],
            ],
            'packaging-machines' => [
                ['Semi-auto carton sealer', 'unit', 2, 1450.00, 1900.00, 'USD'],
                ['Flow wrap machine, 80 packs/min', 'unit', 1, 12800.00, 16400.00, 'USD'],
            ],
            'pumps-and-valves' => [
                ['Stainless centrifugal pump 5.5kW', 'unit', 4, 980.00, 1290.00, 'USD'],
                ['Sanitary butterfly valve DN50', 'piece', 50, 46.00, 62.00, 'USD'],
            ],
            'spare-parts' => [
                ['Conveyor belt 600mm, EP400', 'metre', 100, 38.00, 49.00, 'USD'],
                ['Stainless roller assembly', 'piece', 200, 12.50, 17.40, 'USD'],
            ],
            'hand-tools' => [
                ['Forged wrench set, 12 pieces', 'set', 400, 15.50, 21.00, 'USD'],
                ['Steel trowel, wooden handle', 'piece', 1000, 3.20, 4.60, 'USD'],
            ],
            'corrugated-cartons' => [
                ['5-ply export carton, 600x400x400', 'piece', 5000, 0.78, 1.05, 'USD'],
                ['3-ply carton, printed 2 colours', 'piece', 8000, 0.46, 0.68, 'USD'],
            ],
            'flexible-films' => [
                ['BOPP laminated film, 20 micron', 'kg', 1000, 2.40, 3.15, 'USD'],
                ['Vacuum pouch, 500g', 'piece', 20000, 0.09, 0.14, 'USD'],
            ],
            'labels-and-shrink-sleeves' => [
                ['Shrink sleeve, full body', 'piece', 50000, 0.03, 0.06, 'USD'],
                ['Self-adhesive label, 4-colour', 'roll', 500, 8.40, 11.60, 'USD'],
            ],
            'glass-containers' => [
                ['Clear glass jar 720ml, 63mm', 'pallet', 6, 320.00, 395.00, 'USD'],
                ['Amber glass bottle 250ml', 'pallet', 8, 285.00, 350.00, 'USD'],
            ],
            'caps-and-closures' => [
                ['Twist-off cap 63mm, gold', 'carton', 200, 26.00, 33.50, 'USD'],
                ['Flip-top dispenser cap', 'carton', 250, 31.00, 39.00, 'USD'],
            ],
            'finished-leather' => [
                ['Chrome-free tanned cowhide', 'm²', 800, 16.00, 22.50, 'USD'],
                ['Goat leather, garment weight', 'm²', 600, 12.40, 17.20, 'USD'],
            ],
            'shoe-uppers' => [
                ['Leather shoe upper, men’s derby', 'pair', 1200, 7.80, 10.60, 'USD'],
                ['Canvas sneaker upper, vulcanised', 'pair', 2000, 4.20, 5.90, 'USD'],
            ],
            'footwear' => [
                ['Men’s leather loafer, stitched', 'pair', 800, 14.50, 19.80, 'USD'],
                ['Safety boot, steel toe', 'pair', 600, 21.00, 27.50, 'USD'],
            ],
            'bags-and-wallets' => [
                ['Full-grain leather wallet', 'piece', 1000, 6.80, 9.40, 'USD'],
                ['Canvas tote, printed', 'piece', 2000, 2.90, 4.30, 'USD'],
            ],
            'skincare' => [
                ['Private label day cream, 50ml', 'piece', 3000, 2.40, 3.60, 'USD'],
                ['Argan body lotion, 250ml', 'piece', 2400, 2.90, 4.10, 'USD'],
            ],
            'hair-care' => [
                ['Sulphate-free shampoo, 400ml', 'piece', 2400, 2.20, 3.30, 'USD'],
                ['Leave-in hair mask, 250ml', 'piece', 2000, 2.60, 3.80, 'USD'],
            ],
            'essential-oils' => [
                ['Cold-pressed lemon oil', 'kg', 25, 68.00, 92.00, 'USD'],
                ['Sweet orange essential oil', 'kg', 25, 54.00, 74.00, 'USD'],
            ],
            'contract-manufacturing' => [
                ['Full-service cosmetic filling, 50ml', 'unit', 10000, 0.85, 1.40, 'USD'],
                ['Formula development package', 'project', 1, 3500.00, 6800.00, 'USD'],
            ],
        ];

        // Licensed photographs from Wikimedia Commons (see CREDITS.md). Trade lines
        // without a suitable photo keep the generated SVG tile.
        $photos = [
            'citrus' => 'citrus-oranges.jpg',
            'dates' => 'dates.jpg',
            'grapes' => 'grapes.jpg',
            'onions-and-garlic' => 'onions.jpg',
            'cotton-yarn' => 'cotton-yarn.jpg',
            'towels-and-bedding' => 'towels.jpg',
            'marble-and-granite' => 'marble.jpg',
            'cement-and-clinker' => 'cement.jpg',
            'insulation' => 'insulation.jpg',
            'fertilisers' => 'fertilisers.jpg',
            'industrial-salts' => 'salt.jpg',
            'glassware' => 'glassware.jpg',
            'finished-leather' => 'leather.jpg',
            'footwear' => 'shoes.jpg',
            'essential-oils' => 'essential-oil.jpg',
            'handmade-rugs' => 'handmade-rug.jpg',
            'strawberries' => 'strawberries.jpg',
            'basketry' => 'basketry.jpg',
            'labels-and-shrink-sleeves' => 'labels-sleeves.jpg',
        ];

        // Photos that only fit some listings in a trade line: a listing whose
        // product the photo does not show keeps the drawn tile instead. Null
        // means no photo even when the trade line has one.
        $photoExceptions = [
            'grey-clinker-bulk' => null,
            'egyptian-lemons-class-i' => null,
            'cut-glass-serving-bowl' => null,
            'rock-wool-insulation-board' => null,
            'fresh-garlic-peeled-cloves' => null,
            'safety-boot-steel-toe' => null,
            'frozen-strawberries-iqf' => null,
            'cotton-duvet-cover-200-tc' => null,
        ];

        // One photo per listing where the trade line's photo did not fit, or
        // where the trade line has none. Every file here was opened and checked
        // against the listing itself.
        $listingPhotos = [
            'grey-clinker-bulk' => 'clinker-grey.jpg',
            'fresh-garlic-peeled-cloves' => 'garlic-peeled-cloves.jpg',
            'egyptian-lemons-class-i' => 'lemons-egyptian.jpg',
            'spunta-potatoes-washed' => 'potatoes-spunta.jpg',
            'water-based-wall-paint-20l' => 'paint-wall-20l.jpg',
            'hotel-grade-towel-bundle' => 'towels-hotel-bundle.jpg',
            'cotton-bath-towel-500-gsm' => 'towels-bath-500gsm.jpg',
            'pickled-cucumbers-720ml-jar' => 'pickles-jars.jpg',
            'tahini-800g-jar' => 'tahini-bowl.jpg',
            'plain-halva-1kg-block' => 'halva-block.jpg',
            'mens-cotton-shirt-cut-and-sew' => 'cotton-shirt.jpg',
            'crimson-seedless-grapes' => 'grapes-red.jpg',
            'fig-jam-private-label' => 'fig-jam-jars.jpg',
            'mango-puree-aseptic' => 'mango-puree.jpg',
            'glazed-wall-tile-25x40' => 'glazed-wall-tile-white.jpg',
            'giza-86-combed-cotton-yarn-ne-30' => 'cotton-yarn-cones.jpg',
            'twill-bottom-weight-240-gsm' => 'cotton-twill-blue.jpg',
            'poplin-shirting-120-gsm' => 'cotton-weave-macro.jpg',
            'kids-jersey-set-100-cotton' => 'kids-jersey-tee.jpg',
            'safety-boot-steel-toe' => 'safety-boots.jpg',
            'hdpe-film-grade-pellets' => 'hdpe-pellets.jpg',
        ];

        // Suppliers are matched to their trade line, so a copper tray is listed by
        // a metalwork house and not by a cosmetics lab. The keys are top-level
        // category slugs; every child category inherits its parent's sector.
        $sectorSuppliers = [
            'fresh-produce' => ['nile-delta-farms', 'delta-food-processing'],
            'processed-food' => ['delta-food-processing', 'nile-delta-farms'],
            'textiles-and-garments' => ['alexandria-cotton-mills', 'anatolia-textiles'],
            'building-materials' => ['sinai-stone-works'],
            'chemicals-and-plastics' => ['cairo-chemical-solutions'],
            'handicrafts-and-home' => ['el-mina-handicrafts'],
            'machinery-and-parts' => ['gulf-machinery-trading', 'ningbo-trade-partners'],
            'packaging-and-printing' => ['suez-packaging-industries'],
            'leather-and-footwear' => ['giza-leather-group'],
            'cosmetics-and-personal-care' => ['barcelona-cosmetic-lab'],
        ];

        $bySlug = Supplier::all()->keyBy('slug');
        $fallback = $bySlug->values();
        $sectorCursor = [];
        $index = 0;

        foreach ($catalogue as $categorySlug => $items) {
            $category = Category::query()->where('slug', $categorySlug)->first();

            if ($category === null) {
                continue;
            }

            foreach ($items as $position => [$name, $unit, $moq, $min, $max, $currency]) {
                $sector = $category->parent?->slug ?? $category->slug;
                $candidates = collect($sectorSuppliers[$sector] ?? [])
                    ->map(fn (string $slug) => $bySlug->get($slug))
                    ->filter()
                    ->values();

                if ($candidates->isEmpty()) {
                    $candidates = $fallback;
                }

                $cursor = $sectorCursor[$sector] ?? 0;
                $sectorCursor[$sector] = $cursor + 1;
                $supplier = $candidates[$cursor % max($candidates->count(), 1)];

                Product::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'name' => $name,
                        'category_id' => $category->id,
                        'supplier_id' => $supplier->id,
                        'description' => $category->name.' from '.$supplier->city.', '.$supplier->country?->name.'. Export packing and documentation available on request.',
                        'price_min' => $min,
                        'price_max' => $max,
                        'currency' => $currency,
                        'moq' => $moq,
                        'unit' => $unit,
                        'status' => 'published',
                        'is_featured' => $position === 0,
                        'image_path' => array_key_exists(Str::slug($name), $listingPhotos)
                            ? (is_file(public_path('media/products/'.$listingPhotos[Str::slug($name)]))
                                ? $listingPhotos[Str::slug($name)] : null)
                            : (array_key_exists(Str::slug($name), $photoExceptions)
                                ? $photoExceptions[Str::slug($name)]
                                : (isset($photos[$categorySlug]) && is_file(public_path('media/products/'.$photos[$categorySlug]))
                                    ? $photos[$categorySlug] : null)),
                        'lead_time_days' => 7 + (($index * 3) % 5) * 7,
                    ],
                );

                $index++;
            }
        }
    }
}
