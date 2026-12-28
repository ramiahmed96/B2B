<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ArabicContentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'fresh-produce' => 'منتجات طازجة', 'citrus' => 'موالح', 'dates' => 'تمور', 'grapes' => 'عنب',
            'strawberries' => 'فراولة', 'onions-and-garlic' => 'بصل وثوم', 'potatoes' => 'بطاطس',
            'processed-food' => 'أغذية مصنعة', 'olive-oil' => 'زيت زيتون', 'pickles-and-preserves' => 'مخللات ومربى',
            'juices-and-concentrates' => 'عصائر ومركزات', 'frozen-vegetables' => 'خضروات مجمدة', 'halva-and-tahini' => 'حلاوة وطحينة',
            'textiles-and-garments' => 'منسوجات وملابس', 'cotton-yarn' => 'خيوط قطنية', 'woven-fabrics' => 'أقمشة منسوجة',
            'ready-made-garments' => 'ملابس جاهزة', 'home-textiles' => 'منسوجات منزلية', 'towels-and-bedding' => 'مناشف ومفروشات',
            'building-materials' => 'مواد بناء', 'marble-and-granite' => 'رخام وجرانيت', 'ceramics-and-tiles' => 'سيراميك وبلاط',
            'cement-and-clinker' => 'أسمنت وكلنكر', 'steel-and-rebar' => 'حديد وصلب', 'insulation' => 'عوازل',
            'chemicals-and-plastics' => 'كيماويات وبلاستيك', 'polymer-resins' => 'راتنجات بوليمر', 'fertilisers' => 'أسمدة',
            'industrial-salts' => 'أملاح صناعية', 'paints-and-coatings' => 'دهانات وطلاءات', 'detergents' => 'منظفات',
            'handicrafts-and-home' => 'حرف يدوية ومستلزمات منزل', 'handmade-rugs' => 'سجاد يدوي', 'glassware' => 'زجاجيات',
            'copper-and-brass' => 'نحاس ونحاس أصفر', 'basketry' => 'منتجات خوص', 'fragrance-and-incense' => 'عطور وبخور',
            'machinery-and-parts' => 'آلات وقطع غيار', 'food-processing-machinery' => 'آلات تصنيع غذائي',
            'packaging-machines' => 'آلات تغليف', 'pumps-and-valves' => 'مضخات وصمامات', 'spare-parts' => 'قطع غيار',
            'hand-tools' => 'عدد يدوية',
            'packaging-and-printing' => 'تغليف وطباعة', 'corrugated-cartons' => 'كراتين مضلعة', 'flexible-films' => 'أفلام تغليف مرنة',
            'labels-and-shrink-sleeves' => 'ملصقات وأغلفة', 'glass-containers' => 'عبوات زجاجية', 'caps-and-closures' => 'أغطية وسدادات',
            'leather-and-footwear' => 'جلود وأحذية', 'finished-leather' => 'جلود مصنعة', 'shoe-uppers' => 'أجزاء علوية للأحذية',
            'footwear' => 'أحذية', 'bags-and-wallets' => 'حقائب ومحافظ',
            'cosmetics-and-personal-care' => 'مستحضرات تجميل وعناية', 'skincare' => 'عناية بالبشرة', 'hair-care' => 'عناية بالشعر',
            'essential-oils' => 'زيوت عطرية', 'contract-manufacturing' => 'تصنيع لدى الغير',
        ];

        $rootDescriptions = [
            'fresh-produce' => 'فواكه وخضروات للتصدير، مُصنّفة وجاهزة لسلسلة التبريد.',
            'processed-food' => 'أغذية مصرية معبأة للاستيراد والعلامات الخاصة.',
            'textiles-and-garments' => 'قطن مصري طويل التيلة حتى الملابس الجاهزة.',
            'building-materials' => 'مدخلات إنشاءات لمشروعات المنطقة.',
            'chemicals-and-plastics' => 'مدخلات صناعية وراتنجات وأسمدة.',
            'handicrafts-and-home' => 'منتجات حرفية بتغليف تصديري.',
            'machinery-and-parts' => 'معدات وقطع غيار وأدوات.',
            'packaging-and-printing' => 'تغليف أولي وثانوي.',
            'leather-and-footwear' => 'جلود مدبوغة ومكونات وأحذية تامة.',
            'cosmetics-and-personal-care' => 'تركيبات وتصنيع لدى الغير.',
        ];

        $countries = [
            'EG' => 'مصر', 'SA' => 'السعودية', 'AE' => 'الإمارات', 'KW' => 'الكويت', 'QA' => 'قطر',
            'BH' => 'البحرين', 'OM' => 'عُمان', 'JO' => 'الأردن', 'LB' => 'لبنان', 'IQ' => 'العراق',
            'LY' => 'ليبيا', 'SD' => 'السودان', 'TN' => 'تونس', 'DZ' => 'الجزائر', 'MA' => 'المغرب',
            'TR' => 'تركيا', 'IT' => 'إيطاليا', 'ES' => 'إسبانيا', 'FR' => 'فرنسا', 'DE' => 'ألمانيا',
            'NL' => 'هولندا', 'GB' => 'المملكة المتحدة', 'GR' => 'اليونان', 'RU' => 'روسيا', 'UA' => 'أوكرانيا',
            'CN' => 'الصين', 'IN' => 'الهند', 'PK' => 'باكستان', 'BD' => 'بنغلاديش', 'VN' => 'فيتنام',
            'ID' => 'إندونيسيا', 'MY' => 'ماليزيا', 'JP' => 'اليابان', 'KR' => 'كوريا الجنوبية', 'US' => 'الولايات المتحدة',
            'CA' => 'كندا', 'BR' => 'البرازيل', 'AR' => 'الأرجنتين', 'ZA' => 'جنوب أفريقيا', 'KE' => 'كينيا',
            'NG' => 'نيجيريا', 'ET' => 'إثيوبيا', 'GH' => 'غانا', 'AU' => 'أستراليا',
        ];

        foreach ($countries as $code => $name) {
            \App\Models\Country::query()->where('code', $code)->update(['name_ar' => $name]);
        }

        foreach ($categories as $slug => $name) {
            Category::query()->where('slug', $slug)->update([
                'name_ar' => $name,
                'description_ar' => $rootDescriptions[$slug] ?? null,
            ]);
        }

        $suppliers = [
            'nile-delta-farms' => ['مزارع دلتا النيل', 'طنطا'],
            'alexandria-cotton-mills' => ['مطاحن قطن الإسكندرية', 'الإسكندرية'],
            'suez-packaging-industries' => ['صناعات التغليف بالسويس', 'السويس'],
            'sinai-stone-works' => ['محاجر سيناء', 'شق الثعبان'],
            'cairo-chemical-solutions' => ['حلول كيماوية القاهرة', 'مدينة السادس من أكتوبر'],
            'el-mina-handicrafts' => ['حرف المينا', 'القاهرة'],
            'delta-food-processing' => ['تصنيع الأغذية بالدلتا', 'دمنهور'],
            'giza-leather-group' => ['مجموعة جلود الجيزة', 'القاهرة'],
            'anatolia-textiles' => ['منسوجات الأناضول', 'دنيزلي'],
            'gulf-machinery-trading' => ['تجارة آلات الخليج', 'دبي'],
            'ningbo-trade-partners' => ['شركاء نينغبو التجاريون', 'نينغبو'],
            'barcelona-cosmetic-lab' => ['مختبر برشلونة للتجميل', 'برشلونة'],
        ];

        foreach ($suppliers as $slug => [$name, $city]) {
            Supplier::query()->where('slug', $slug)->update(['name_ar' => $name, 'city_ar' => $city]);
        }

        $products = [
            'valencia-oranges-export-grade' => 'برتقال فالنسيا درجة تصدير',
            'navel-oranges-calibre-72-80' => 'برتقال أبو سرة عيار ٧٢-٨٠',
            'egyptian-lemons-class-i' => 'ليمون مصري درجة أولى',
            'medjool-dates-jumbo' => 'تمر مجدول جامبو',
            'barhi-dates-khalal-stage' => 'تمر برحي مرحلة خلال',
            'deglet-nour-dates-pitted' => 'تمر دقلة نور منزوع النوى',
            'early-sweet-white-grapes' => 'عنب أبيض إيرلي سويت',
            'crimson-seedless-grapes' => 'عنب كريمسون بدون بذر',
            'frozen-strawberries-iqf' => 'فراولة مجمدة IQF',
            'fresh-festival-strawberries' => 'فراولة فستيفال طازجة',
            'red-onions-40-60mm' => 'بصل أحمر ٤٠-٦٠ مم',
            'fresh-garlic-peeled-cloves' => 'ثوم طازج مقشر',
            'spunta-potatoes-washed' => 'بطاطس سبونتا مغسولة',
            'frozen-french-fries-9mm' => 'بطاطس مقلية مجمدة ٩ مم',
            'extra-virgin-olive-oil-5l-tin' => 'زيت زيتون بكر ممتاز ٥ لتر',
            'bulk-extra-virgin-olive-oil' => 'زيت زيتون بكر ممتاز سائب',
            'pickled-cucumbers-720ml-jar' => 'مخلل خيار برطمان ٧٢٠ مل',
            'fig-jam-private-label' => 'مربى تين علامة خاصة',
            'concentrated-orange-juice-65-brix' => 'عصير برتقال مركز ٦٥ بريكس',
            'mango-puree-aseptic' => 'بيوريه مانجو معقم',
            'frozen-okra-zero' => 'بامية مجمدة',
            'frozen-artichoke-bottoms' => 'قلوب خرتوف مجمدة',
            'tahini-800g-jar' => 'طحينة برطمان ٨٠٠ جم',
            'plain-halva-1kg-block' => 'حلاوة سادة ١ كجم',
            'giza-86-combed-cotton-yarn-ne-30' => 'خيوط قطن جيزة ٨٦ ممشط نمرة ٣٠',
            'carded-cotton-yarn-ne-20' => 'خيوط قطن مكرد نمرة ٢٠',
            'poplin-shirting-120-gsm' => 'قماش بوبلين للقمصان ١٢٠ جم',
            'twill-bottom-weight-240-gsm' => 'قماش تويل للبناطيل ٢٤٠ جم',
            'mens-cotton-shirt-cut-and-sew' => 'قميص رجالي قطن جاهز',
            'kids-jersey-set-100-cotton' => 'طقم أطفال جيرسي قطن',
            'cotton-bath-towel-500-gsm' => 'منشفة قطن ٥٠٠ جم',
            'percale-bed-sheet-set' => 'طقم ملاءات بيركال',
            'hotel-grade-towel-bundle' => 'طقم مناشف فنادق',
            'cotton-duvet-cover-200-tc' => 'غطاء لحاف قطن ٢٠٠ خيط',
            'galala-beige-marble-slab' => 'بلوكات رخام جلالة بيج',
            'grey-granite-block-1-2-m' => 'بلوك جرانيت رمادي ١٫٢ م³',
            'porcelain-floor-tile-60x60' => 'بلاط بورسلين أرضيات ٦٠×٦٠',
            'glazed-wall-tile-25x40' => 'بلاط حوائط مزجج ٢٥×٤٠',
            'ordinary-portland-cement-50kg' => 'أسمنت بورتلاندي عادي ٥٠ كجم',
            'grey-clinker-bulk' => 'كلنكر رمادي سائب',
            'deformed-rebar-b500b-12mm' => 'حديد تسليح مشرشب B500B ١٢ مم',
            'hot-rolled-steel-coil' => 'لفائف صلب مدرفلة على الساخن',
            'rock-wool-insulation-board' => 'ألواح صوف صخري للعزل',
            'eps-foam-panel-40mm' => 'ألواح فوم EPS ٤٠ مم',
            'pvc-resin-sg-5-25kg-bag' => 'راتنج PVC SG-5 شيكارة ٢٥ كجم',
            'hdpe-film-grade-pellets' => 'حبيبات HDPE لدرجة الأفلام',
            'urea-46-granular-bulk' => 'يوريا ٤٦٪ حبيبات سائبة',
            'calcium-nitrate-25kg-bag' => 'نترات كالسيوم شيكارة ٢٥ كجم',
            'sodium-chloride-industrial-grade' => 'كلوريد صوديوم درجة صناعية',
            'sodium-sulphate-99' => 'كبريتات صوديوم ٩٩٪',
            'water-based-wall-paint-20l' => 'دهان حوائط مائي ٢٠ لتر',
            'anti-corrosive-primer-18l' => 'برايمر مضاد للتآكل ١٨ لتر',
            'liquid-laundry-detergent-4l' => 'سائل غسيل ملابس ٤ لتر',
            'dishwash-gel-1l' => 'جل غسيل أطباق ١ لتر',
            'hand-knotted-wool-rug-2x3m' => 'سجادة صوف يدوية ٢×٣ م',
            'kilim-flatweave-runner' => 'سجادة كليم ممددة',
            'hand-blown-water-glass-set-of-6' => 'طقم كؤوس ماء منفوخة يدويًا',
            'cut-glass-serving-bowl' => 'طاسة تقديم كريستال',
            'hand-hammered-copper-tray' => 'صينية نحاس مطروقة يدويًا',
            'brass-lantern-medium' => 'فانوس نحاس متوسط',
            'palm-leaf-storage-basket' => 'سلة تخزين من سعف النخيل',
            'woven-bread-basket-natural' => 'سلة خبز منسوجة طبيعية',
            'bakhoor-incense-50g-pack' => 'بخور ٥٠ جم',
            'jasmine-essential-oil-10ml' => 'زيت ياسمين عطري ١٠ مل',
            'date-pitting-line-500-kg-h' => 'خط نزع نوى التمر ٥٠٠ كجم/ساعة',
            'citrus-juicing-line-2-t-h' => 'خط عصر موالح ٢ طن/ساعة',
            'semi-auto-carton-sealer' => 'ماكينة لصق كراتين نصف آلية',
            'flow-wrap-machine-80-packs-min' => 'ماكينة تغليف فلومنج ٨٠ عبوة/دقيقة',
            'stainless-centrifugal-pump-5-5kw' => 'مضخة طرد مركزي ستانلس ٥٫٥ كيلوواط',
            'sanitary-butterfly-valve-dn50' => 'محبس فراشة صحي DN50',
            'conveyor-belt-600mm-ep400' => 'سير ناقل ٦٠٠ مم EP400',
            'stainless-roller-assembly' => 'مجموعة بكرات ستانلس',
            'forged-wrench-set-12-pieces' => 'طقم مفاتيح مطروقة ١٢ قطعة',
            'steel-trowel-wooden-handle' => 'مسطرين صلب بمقبض خشبي',
            '5-ply-export-carton-600x400x400' => 'كرتونة تصدير ٥ طبقات ٦٠٠×٤٠٠×٤٠٠',
            '3-ply-carton-printed-2-colours' => 'كرتونة ٣ طبقات مطبوعة لونين',
            'bopp-laminated-film-20-micron' => 'فيلم BOPP مغلف ٢٠ ميكرون',
            'vacuum-pouch-500g' => 'كيس تفريغ هواء ٥٠٠ جم',
            'shrink-sleeve-full-body' => 'غلاف شرينك كامل',
            'self-adhesive-label-4-colour' => 'ملصق لاصق ٤ ألوان',
            'clear-glass-jar-720ml-63mm' => 'برطمان زجاج شفاف ٧٢٠ مل',
            'amber-glass-bottle-250ml' => 'زجاجة عنبرية ٢٥٠ مل',
            'twist-off-cap-63mm-gold' => 'غطاء تويست أوف ٦٣ مم ذهبي',
            'flip-top-dispenser-cap' => 'غطاء ضغط للعبوات',
            'chrome-free-tanned-cowhide' => 'جلد بقر مدبوغ بدون كروم',
            'goat-leather-garment-weight' => 'جلد ماعز للملابس',
            'leather-shoe-upper-mens-derby' => 'وجه حذاء جلد رجالي',
            'canvas-sneaker-upper-vulcanised' => 'وجه حذاء قماشي مفلكن',
            'mens-leather-loafer-stitched' => 'حذاء لوفر جلد رجالي مخيط',
            'safety-boot-steel-toe' => 'بوت سلامة بمقدمة صلب',
            'full-grain-leather-wallet' => 'محفظة جلد طبيعي كامل',
            'canvas-tote-printed' => 'شنطة قماش مطبوعة',
            'private-label-day-cream-50ml' => 'كريم نهاري علامة خاصة ٥٠ مل',
            'argan-body-lotion-250ml' => 'لوشن جسم أرغان ٢٥٠ مل',
            'sulphate-free-shampoo-400ml' => 'شامبو بدون سلفات ٤٠٠ مل',
            'leave-in-hair-mask-250ml' => 'ماسك شعر بدون غسل ٢٥٠ مل',
            'cold-pressed-lemon-oil' => 'زيت ليمون معصور على البارد',
            'sweet-orange-essential-oil' => 'زيت برتقال عطري',
            'full-service-cosmetic-filling-50ml' => 'تعبئة مستحضرات تجميل ٥٠ مل',
            'formula-development-package' => 'باقة تطوير تركيبة',
        ];

        foreach ($products as $slug => $name) {
            Product::query()->where('slug', $slug)->update(['name_ar' => $name]);
        }
    }
}
