<?php
namespace Database\Seeders;
use App\Models\{Category, DrinkSlide, FeatureBand, HeroSlide, MenuItem, SiteSetting};
use Illuminate\Database\Seeder;
// بذرة الكافيه الكاملة: المنيو الشتوي الرسمي وشرائح الهيرو والمشروبات والإعدادات
class CafeSeeder extends Seeder
{
    public function run(): void
    {
        // كتالوج المنيو المنقول من منشور الكافيه الرسمي (الشريحتان 2 و3)
        $catalog = [['name' => 'القهوة', 'slug' => 'alqhwa', 'description' => 'قهوة مختصة وكلاسيكية', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'قهوة تركي', 'slug' => 'qhwa-trky', 'price' => null, 'image' => null, 'variants' => [['name' => 'S', 'price' => 7], ['name' => 'M', 'price' => 9], ['name' => 'L', 'price' => 12]]], ['name' => 'اسبريسو سنجل', 'slug' => 'asbrysw-snjl', 'price' => 12, 'image' => null, 'variants' => []], ['name' => 'اسبريسو دبل', 'slug' => 'asbrysw-dbl', 'price' => 15, 'image' => null, 'variants' => []], ['name' => 'أمريكانو', 'slug' => 'amrykanw', 'price' => 15, 'image' => null, 'variants' => []], ['name' => 'أفوقاتو', 'slug' => 'afwqatw', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'V60 (فلتر)', 'slug' => 'v60-fltr', 'price' => 18, 'image' => null, 'variants' => []]]]]], ['name' => 'القهوة الساخنة مع الحليب', 'slug' => 'alqhwa-alsakhna-ma-alhlyb', 'description' => 'دفء الشتاء في كل كوب', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'كورتادو', 'slug' => 'kwrtadw', 'price' => 15, 'image' => null, 'variants' => []], ['name' => 'امريكانو', 'slug' => 'amrykanw', 'price' => 15, 'image' => null, 'variants' => []], ['name' => 'كافيه لاتيه', 'slug' => 'kafyh-latyh', 'price' => 18, 'image' => 'images/cafe-latte.webp', 'variants' => [['name' => 'بندق', 'price' => 18], ['name' => 'فانيلا', 'price' => 18], ['name' => 'كراميل', 'price' => 18], ['name' => 'آيرش', 'price' => 18]]], ['name' => 'كابتشينو', 'slug' => 'kabtshynw', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'نسكافيه بالحليب', 'slug' => 'nskafyh-balhlyb', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'كراميل ماكياتو', 'slug' => 'kramyl-makyatw', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'موكا', 'slug' => 'mwka', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'سبانش لاتيه', 'slug' => 'sbansh-latyh', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'كافيه نوتيلا', 'slug' => 'kafyh-nwtyla', 'price' => 20, 'image' => null, 'variants' => []]]]]], ['name' => 'القهوة الباردة', 'slug' => 'alqhwa-albarda', 'description' => 'انتعاش على مدار السنة', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'آيس أمريكانو', 'slug' => 'ays-amrykanw', 'price' => 15, 'image' => null, 'variants' => []], ['name' => 'آيس موكا', 'slug' => 'ays-mwka', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'آيس لاتيه', 'slug' => 'ays-latyh', 'price' => 20, 'image' => null, 'variants' => [['name' => 'بندق', 'price' => 20], ['name' => 'فانيلا', 'price' => 20], ['name' => 'كراميل', 'price' => 20], ['name' => 'آيرش', 'price' => 20]]], ['name' => 'آيس سبانش لاتيه', 'slug' => 'ays-sbansh-latyh', 'price' => 20, 'image' => 'images/iced-spanish-latte.webp', 'variants' => []], ['name' => 'آيس لاتيه بستاشيو', 'slug' => 'ays-latyh-bstashyw', 'price' => 20, 'image' => 'images/iced-pistachio-latte.webp', 'variants' => []], ['name' => 'آيس لاتيه نوتيلا', 'slug' => 'ays-latyh-nwtyla', 'price' => 20, 'image' => 'images/iced-nutella-latte.webp', 'variants' => []], ['name' => 'آيس كافيه 08', 'slug' => 'ays-kafyh-08', 'price' => 25, 'image' => null, 'variants' => []]]]]], ['name' => 'الميلك شيك', 'slug' => 'almylk-shyk', 'description' => 'كلاسيك وسبشل', 'subs' => [['name' => 'كلاسيك', 'slug' => 'klasyk', 'items' => [['name' => 'شوكولاتة', 'slug' => 'shwkwlata', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'فانيلا', 'slug' => 'fanyla', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'فراولة', 'slug' => 'frawla', 'price' => 20, 'image' => null, 'variants' => []]]], ['name' => 'سبشل', 'slug' => 'sbshl', 'items' => [['name' => 'بلوبيري', 'slug' => 'blwbyry', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'كراميل', 'slug' => 'kramyl', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'أوريو', 'slug' => 'awryw', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'نوتيلا', 'slug' => 'nwtyla', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'كندر', 'slug' => 'kndr', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'لوتس', 'slug' => 'lwts', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'بستاشيو', 'slug' => 'bstashyw', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'جوز هند', 'slug' => 'jwz-hnd', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'زيرو إيت', 'slug' => 'zyrw-iyt', 'price' => 28, 'image' => null, 'variants' => []]]]]], ['name' => 'الحلويات', 'slug' => 'alhlwyat', 'description' => 'حلو يليق بقهوتك', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'كوكيز 08', 'slug' => 'kwkyz-08', 'price' => 5, 'image' => null, 'variants' => []], ['name' => 'شتوي', 'slug' => 'shtwy', 'price' => 5, 'image' => null, 'variants' => []], ['name' => 'براونيز', 'slug' => 'brawnyz', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'لقيمات', 'slug' => 'lqymat', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'كريب', 'slug' => 'kryb', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'نودلز كريب', 'slug' => 'nwdlz-kryb', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'ميني بان كيك', 'slug' => 'myny-ban-kyk', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'وافل', 'slug' => 'wafl', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'بان كيك', 'slug' => 'ban-kyk', 'price' => 20, 'image' => null, 'variants' => []], ['name' => 'كريب 08', 'slug' => 'kryb-08', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'لقيمات مكس', 'slug' => 'lqymat-mks', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'وافل مكس', 'slug' => 'wafl-mks', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'تراميسو', 'slug' => 'tramysw', 'price' => null, 'image' => null, 'variants' => [['name' => 'M', 'price' => 13], ['name' => 'L', 'price' => 20]]]]]]], ['name' => 'الحلويات شتوية', 'slug' => 'alhlwyat-shtwya', 'description' => 'نجوم المنيو الشتوي', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'كنافة بولز', 'slug' => 'knafa-bwlz', 'price' => 25, 'image' => 'images/kunafa-balls.webp', 'variants' => []], ['name' => 'مولتن كيك', 'slug' => 'mwltn-kyk', 'price' => 32, 'image' => 'images/molten-cake.webp', 'variants' => []]]]]], ['name' => 'المود', 'slug' => 'almwd', 'description' => 'على مزاجك', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'لقيمات المود', 'slug' => 'lqymat-almwd', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'كوكيز المود', 'slug' => 'kwkyz-almwd', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'براونيز المود', 'slug' => 'brawnyz-almwd', 'price' => 25, 'image' => null, 'variants' => []]]]]], ['name' => 'الساندويشات', 'slug' => 'alsandwyshat', 'description' => 'فطور وغداء', 'subs' => [['name' => 'فطور (8–12 صباحًا)', 'slug' => 'ftwr-8-12-sbaha', 'items' => [['name' => 'تشيز تست', 'slug' => 'tshyz-tst', 'price' => 15, 'image' => null, 'variants' => []], ['name' => 'سلامي سوبريم', 'slug' => 'slamy-swbrym', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'صدر حبش', 'slug' => 'sdr-hbsh', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'مكس', 'slug' => 'mks', 'price' => 18, 'image' => null, 'variants' => []]]], ['name' => 'فطور صحي', 'slug' => 'ftwr-shy', 'items' => [['name' => 'جرانولا 250 غرام', 'slug' => 'jranwla-250-ghram', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'جرانولا مع رايب بيري مكس', 'slug' => 'jranwla-ma-rayb-byry-mks', 'price' => 15, 'image' => null, 'variants' => []], ['name' => 'جرانولا مع رايب بلوبيري', 'slug' => 'jranwla-ma-rayb-blwbyry', 'price' => 15, 'image' => null, 'variants' => []]]], ['name' => 'الغداء', 'slug' => 'alghda', 'items' => [['name' => 'مسخن راب عادي', 'slug' => 'mskhn-rab-aady', 'price' => 19, 'image' => 'images/musakhan-wrap.webp', 'variants' => []], ['name' => 'مسخن راب دبل', 'slug' => 'mskhn-rab-dbl', 'price' => 25, 'image' => null, 'variants' => []], ['name' => 'مسخن راب دبل دبل', 'slug' => 'mskhn-rab-dbl-dbl', 'price' => 32, 'image' => null, 'variants' => []]]]]], ['name' => 'مشروبات ساخنة', 'slug' => 'mshrwbat-sakhna', 'description' => 'دفء إضافي', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'شاي', 'slug' => 'shay', 'price' => 8, 'image' => null, 'variants' => []], ['name' => 'أعشاب', 'slug' => 'aashab', 'price' => 10, 'image' => null, 'variants' => []], ['name' => 'نسكافيه', 'slug' => 'nskafyh', 'price' => 12, 'image' => null, 'variants' => []], ['name' => 'هوت شوكليت', 'slug' => 'hwt-shwklyt', 'price' => 15, 'image' => null, 'variants' => []], ['name' => 'سحلب', 'slug' => 'shlb', 'price' => 15, 'image' => null, 'variants' => []]]]]], ['name' => 'العصائر الطبيعية', 'slug' => 'alasayr-altbyaya', 'description' => 'طازجة كل يوم', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'عصير كوكتيل طبيعي', 'slug' => 'asyr-kwktyl-tbyay', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'عصير ليمون ونعناع', 'slug' => 'asyr-lymwn-wnanaa', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'عصير فراولة ونعناع', 'slug' => 'asyr-frawla-wnanaa', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'عصير مانجا', 'slug' => 'asyr-manja', 'price' => 18, 'image' => null, 'variants' => []], ['name' => 'عصير فراولة', 'slug' => 'asyr-frawla', 'price' => 18, 'image' => null, 'variants' => []]]]]], ['name' => 'فروت فريز', 'slug' => 'frwt-fryz', 'description' => 'انتعاش الفواكه', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'فروت فريز', 'slug' => 'frwt-fryz', 'price' => 20, 'image' => 'images/fruit-freeze-mango.webp', 'variants' => [['name' => 'بطيخ', 'price' => 20], ['name' => 'مانجا', 'price' => 20], ['name' => 'خوخ', 'price' => 20], ['name' => 'فراولة', 'price' => 20]]]]]]], ['name' => 'مشروبات غازية', 'slug' => 'mshrwbat-ghazya', 'description' => '', 'subs' => [['name' => null, 'slug' => null, 'items' => [['name' => 'مشروب غازي', 'slug' => 'mshrwb-ghazy', 'price' => null, 'image' => null, 'variants' => []], ['name' => 'مشروب طاقة', 'slug' => 'mshrwb-taqa', 'price' => 12, 'image' => null, 'variants' => []], ['name' => 'آيس تي', 'slug' => 'ays-ty', 'price' => 15, 'image' => null, 'variants' => []], ['name' => 'موهيتو', 'slug' => 'mwhytw', 'price' => 19, 'image' => null, 'variants' => []], ['name' => 'مياه معدنية', 'slug' => 'myah-madnya', 'price' => 5, 'image' => null, 'variants' => []]]]]]];
        $itemIds = [];
        foreach ($catalog as $ci => $cat) {
            // إنشاء القسم الرئيسي أو تحديثه بالرابط الثابت
            $category = Category::updateOrCreate(['slug'=>$cat['slug']],[
                'name'=>$cat['name'],'description'=>$cat['description'],'sort_order'=>$ci+1,'is_active'=>true,'parent_id'=>null]);
            foreach ($cat['subs'] as $si => $sub) {
                // القسم الفرعي إن وُجد، وإلا الأصناف تحت القسم الرئيسي مباشرة
                $parent = $category;
                if ($sub['name']) {
                    $parent = Category::updateOrCreate(['slug'=>$cat['slug'].'-'.$sub['slug']],[
                        'name'=>$sub['name'],'sort_order'=>$si+1,'is_active'=>true,'parent_id'=>$category->id]);
                }
                foreach ($sub['items'] as $ii => $data) {
                    // إنشاء الصنف مع سعره وصورته التوضيحية إن وُجدت
                    $item = MenuItem::updateOrCreate(
                        ['category_id'=>$parent->id,'slug'=>$data['slug']],
                        ['name'=>$data['name'],'price'=>$data['price'],'image_path'=>$data['image'],
                         'sort_order'=>$ii+1,'is_active'=>true]);
                    $itemIds[$data['name']] = $item->id;
                    // إعادة بناء متغيرات الصنف (أحجام/نكهات) من البذرة
                    $item->variants()->delete();
                    foreach ($data['variants'] as $vi => $variant) {
                        $item->variants()->create(['name'=>$variant['name'],'price'=>$variant['price'],'sort_order'=>$vi+1]);
                    }
                }
            }
        }
        // شرائح الهيرو الست بترتيب العرض وألوان دافئة من لوحة الهوية
        $hero = [
            ['كافيه لاتيه','كافيه لاتيه',18,'images/cafe-latte.webp','#F5E7D4'],
            ['كنافة بولز','كنافة بولز',25,'images/kunafa-balls.webp','#E9D1AE'],
            ['آيس سبانش لاتيه','آيس سبانش لاتيه',20,'images/iced-spanish-latte.webp','#FFFDF8'],
            ['مولتن كيك','مولتن كيك',32,'images/molten-cake.webp','#E9D1AE'],
            ['مسخن راب عادي','مسخن راب عادي',19,'images/musakhan-wrap.webp','#F5E7D4'],
            ['فروت فريز مانجا','فروت فريز',20,'images/fruit-freeze-mango.webp','#FFFDF8'],
        ];
        HeroSlide::query()->delete();
        foreach ($hero as $i => [$title,$itemName,$price,$image,$tone]) {
            HeroSlide::create(['menu_item_id'=>$itemIds[$itemName] ?? null,'title'=>$title,
                'subtitle'=>'من المنيو الشتوي','price'=>$price,'image_path'=>$image,'tone'=>$tone,'sort_order'=>$i+1]);
        }
        // شرائح قسم المشروبات الأربع مع عناصر نكهة مؤكدة من اسم الصنف فقط
        $drinks = [
            ['آيس لاتيه بستاشيو','آيس لاتيه بستاشيو',20,'images/iced-pistachio-latte.webp','#E9D1AE','بستاشيو,قهوة,حليب'],
            ['آيس لاتيه نوتيلا','آيس لاتيه نوتيلا',20,'images/iced-nutella-latte.webp','#F5E7D4','نوتيلا,قهوة,حليب'],
            ['فروت فريز مانجا','فروت فريز',20,'images/fruit-freeze-mango-drink.webp','#FFFDF8','مانجا'],
            ['فروت فريز فراولة','فروت فريز',20,'images/fruit-freeze-strawberry.webp','#F5E7D4','فراولة'],
        ];
        DrinkSlide::query()->delete();
        foreach ($drinks as $i => [$title,$itemName,$price,$image,$tone,$elements]) {
            DrinkSlide::create(['menu_item_id'=>$itemIds[$itemName] ?? null,'title'=>$title,'price'=>$price,
                'image_path'=>$image,'tone'=>$tone,'flavour_elements'=>$elements,'sort_order'=>$i+1]);
        }
        // الأقسام المميزة أسفل الهيرو بألوان متناوبة
        FeatureBand::query()->delete();
        foreach ([
            ['حلويات شتوية','كنافة بولز ومولتن كيك — نجوم المنيو الشتوي الجديد من 08.','images/kunafa-balls.webp','beige'],
            ['قهوة بمفهوم جديد','من القهوة التركي إلى V60، ولاتيه بنكهات البندق والفانيلا والكراميل والآيرش.','images/cafe-latte.webp','white'],
            ['فروت فريز','بطيخ ومانجا وخوخ وفراولة — انتعاش الفواكه في كوب واحد.','images/fruit-freeze-mango.webp','cocoa'],
        ] as $i => [$title,$body,$image,$tone]) {
            FeatureBand::create(['title'=>$title,'body'=>$body,'image_path'=>$image,'tone'=>$tone,'sort_order'=>$i+1]);
        }
        // إعدادات الموقع الافتراضية: كل نص ولون قابل للتغيير من لوحة الإدارة
        $settings = [
            ['brand_name','08 | ZERO EIGHT COFFEE HOUSE','اسم العلامة','text','الهوية'],
            ['brand_name_ar','زيرو إيت كافي','الاسم بالعربية','text','الهوية'],
            ['tagline','قهوة بمفهوم جديد','الشعار النصي','text','الهوية'],
            ['hero_kicker','شو عبالك اليوم؟','عبارة فوق الهيرو','text','الهيرو'],
            ['hero_cta','تصفح المنيو','نص زر الهيرو','text','الهيرو'],
            ['intro_title','المنيو الشتوي الجديد من 08 صار بين إيديك','عنوان المقدمة','text','المقدمة'],
            ['intro_body','قهوة وحلويات شتوية ومشروبات باردة وعصائر طبيعية — كلها بألوان الشتاء الدافئة.','نص المقدمة','textarea','المقدمة'],
            ['drinks_title','مشروبات تنعشك','عنوان قسم المشروبات','text','المشروبات'],
            ['menu_title','المنيو الكامل','عنوان المنيو','text','المنيو'],
            ['footer_text','08 — ZERO EIGHT COFFEE HOUSE','نص التذييل','text','التذييل'],
            ['currency_symbol','','رمز العملة (اتركه فارغًا إن لم يُؤكَّد)','text','المنيو'],
            ['logo_path','','مسار الشعار (يُرفع من الإعدادات)','image','الهوية'],
            ['instagram_url','','رابط إنستغرام (اختياري)','url','روابط'],
            ['color_espresso','#2B1812','لون الإسبريسو','color','الألوان'],
            ['color_cocoa','#542D20','لون الكاكاو','color','الألوان'],
            ['color_caramel','#87442D','لون الكراميل','color','الألوان'],
            ['color_beige','#E9D1AE','البيج','color','الألوان'],
            ['color_cream','#F5E7D4','الكريمي','color','الألوان'],
            ['color_warm_white','#FFFDF8','الأبيض الدافئ','color','الألوان'],
        ];
        foreach ($settings as $i => [$key,$value,$label,$type,$group]) {
            SiteSetting::updateOrCreate(['key'=>$key],['value'=>$value,'label'=>$label,'type'=>$type,'group_name'=>$group,'sort_order'=>$i+1]);
        }
    }
}
