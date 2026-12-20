<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Store Admin',
                'email' => 'admin@aandperfumes.test',
                'phone' => '03000000000',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Demo Customer',
                'email' => 'customer@aandperfumes.test',
                'phone' => '03001234567',
                'password' => Hash::make('Customer@123'),
                'role' => 'customer',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $categories = [
            ['name' => 'Men', 'slug' => 'men', 'description' => 'Bold, woody and fresh fragrances', 'sort_order' => 1],
            ['name' => 'Women', 'slug' => 'women', 'description' => 'Floral, fruity and warm gourmand scents', 'sort_order' => 2],
            ['name' => 'Unisex', 'slug' => 'unisex', 'description' => 'Fragrances made for everyone', 'sort_order' => 3],
            ['name' => 'Oud & Attar', 'slug' => 'oud-attar', 'description' => 'Rich, long-lasting oriental blends', 'sort_order' => 4],
            ['name' => 'Gift Sets', 'slug' => 'gift-sets', 'description' => 'Beautifully boxed sets for gifting', 'sort_order' => 5],
        ];
        foreach ($categories as $c) {
            DB::table('categories')->insert(array_merge($c, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]));
        }
        $catIds = DB::table('categories')->pluck('id', 'slug');

        $products = [
            ['oud-attar', 'Noir Oud', 'noir-oud', 'unisex', 'A deep, smoky oud softened by rose and warm amber.', 'A deep, smoky oud softened by rose and warm amber. Long-lasting eau de parfum concentration.', 'Saffron, Bergamot', 'Oud, Rose', 'Amber, Musk', '#3a2a1c', 1, 0],
            ['unisex', 'Amber Dusk', 'amber-dusk', 'unisex', 'Golden hour in a bottle: spiced citrus melting into resinous amber.', 'Golden hour in a bottle: spiced citrus melting into resinous amber. Long-lasting eau de parfum concentration.', 'Orange Peel, Cardamom', 'Amber, Labdanum', 'Vanilla, Tonka', '#b8692f', 1, 1],
            ['women', 'Velvet Rose', 'velvet-rose', 'women', 'A plush, romantic rose with a clean musky finish.', 'A plush, romantic rose with a clean musky finish. Long-lasting eau de parfum concentration.', 'Pink Pepper, Lychee', 'Damask Rose, Peony', 'Patchouli, White Musk', '#a63d52', 1, 0],
            ['men', 'Citrus Lagoon', 'citrus-lagoon', 'men', 'Bright, salty and crisp. Made for hot days and open windows.', 'Bright, salty and crisp. Made for hot days and open windows. Long-lasting eau de parfum concentration.', 'Lemon, Grapefruit, Mint', 'Sea Salt, Neroli', 'Cedar, Ambergris', '#2e8fa0', 1, 1],
            ['men', 'Midnight Musk', 'midnight-musk', 'men', 'Dark, smooth and magnetic with a leathery heart.', 'Dark, smooth and magnetic with a leathery heart. Long-lasting eau de parfum concentration.', 'Black Pepper, Cardamom', 'Leather, Iris', 'Dark Musk, Cedar', '#1d2433', 0, 0],
            ['oud-attar', 'Saffron Gold', 'saffron-gold', 'unisex', 'Luxurious saffron wrapped in sandalwood and warm amber.', 'Luxurious saffron wrapped in sandalwood and warm amber. Long-lasting eau de parfum concentration.', 'Saffron, Cinnamon', 'Gold Amber, Jasmine', 'Oud, Sandalwood', '#c9a24a', 1, 0],
            ['women', 'White Iris', 'white-iris', 'women', 'Powdery, elegant and quietly confident.', 'Powdery, elegant and quietly confident. Long-lasting eau de parfum concentration.', 'Aldehydes, Pear', 'Iris, Lily of the Valley', 'Cashmere Woods, Vanilla', '#c9c4d6', 0, 1],
            ['unisex', 'Desert Sandal', 'desert-sandal', 'unisex', 'Creamy sandalwood warmed by dry desert spice.', 'Creamy sandalwood warmed by dry desert spice. Long-lasting eau de parfum concentration.', 'Cumin, Cardamom', 'Sandalwood, Myrrh', 'Vetiver, Leather', '#a07b4f', 0, 0],
            ['men', 'Cedar & Smoke', 'cedar-smoke', 'men', 'Campfire woods and cool juniper for a rugged, calm profile.', 'Campfire woods and cool juniper for a rugged, calm profile. Long-lasting eau de parfum concentration.', 'Juniper, Smoked Tea', 'Cedar, Birch', 'Oakmoss, Guaiac', '#4b4036', 0, 0],
            ['women', 'Jasmine Bloom', 'jasmine-bloom', 'women', 'Sun-warmed jasmine with a fresh green sparkle.', 'Sun-warmed jasmine with a fresh green sparkle. Long-lasting eau de parfum concentration.', 'Mandarin, Green Tea', 'Jasmine Sambac, Tuberose', 'Sandalwood, Musk', '#d9a7b8', 0, 1],
            ['men', 'Royal Vetiver', 'royal-vetiver', 'men', 'A refined, earthy vetiver with an aromatic lift.', 'A refined, earthy vetiver with an aromatic lift. Long-lasting eau de parfum concentration.', 'Grapefruit, Lavender', 'Vetiver, Geranium', 'Tonka, Amber', '#3f5a3a', 0, 0],
            ['women', 'Vanilla Ember', 'vanilla-ember', 'women', 'Warm vanilla with a glowing, slightly smoky edge.', 'Warm vanilla with a glowing, slightly smoky edge. Long-lasting eau de parfum concentration.', 'Pear, Cinnamon', 'Vanilla Bean, Caramel', 'Benzoin, Sandalwood', '#8c4a2b', 1, 0],
            ['gift-sets', 'Discovery Set', 'discovery-set', 'unisex', 'Try six of our best-sellers in travel sprays, beautifully boxed.', 'Try six of our best-sellers in travel sprays, beautifully boxed. Long-lasting eau de parfum concentration.', 'Six 10ml travel sprays', 'Best-sellers collection', 'Gift boxed', '#b08d57', 0, 1],
        ];
        foreach ($products as $p) {
            $imgExt = in_array($p[2], ['amber-dusk', 'white-iris'], true) ? 'jpg' : 'webp';
            $imgFile = "p-{$p[2]}.{$imgExt}";
            DB::table('products')->insert([
                'category_id' => $catIds[$p[0]] ?? null,
                'name' => $p[1],
                'slug' => $p[2],
                'gender' => $p[3],
                'short_desc' => $p[4],
                'description' => $p[5],
                'notes_top' => $p[6],
                'notes_heart' => $p[7],
                'notes_base' => $p[8],
                'image' => file_exists(public_path("uploads/{$imgFile}")) ? $imgFile : null,
                'color' => $p[9],
                'is_featured' => (bool)$p[10],
                'is_new' => (bool)$p[11],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $prodIds = DB::table('products')->pluck('id', 'slug');

        $variants = [
            ['noir-oud', '50ml', 5200, null, 30, 5, 'NO01-50'],
            ['noir-oud', '100ml', 8900, null, 18, 5, 'NO01-100'],
            ['amber-dusk', '50ml', 4200, null, 31, 5, 'AD02-50'],
            ['amber-dusk', '100ml', 7400, null, 19, 5, 'AD02-100'],
            ['velvet-rose', '50ml', 3900, null, 32, 5, 'VR03-50'],
            ['velvet-rose', '100ml', 6900, 5865, 20, 5, 'VR03-100'],
            ['citrus-lagoon', '50ml', 3200, null, 33, 5, 'CL04-50'],
            ['citrus-lagoon', '100ml', 5600, null, 21, 5, 'CL04-100'],
            ['midnight-musk', '50ml', 3600, null, 5, 5, 'MM05-50'],
            ['midnight-musk', '100ml', 6300, null, 22, 5, 'MM05-100'],
            ['saffron-gold', '50ml', 4800, null, 35, 5, 'SG06-50'],
            ['saffron-gold', '100ml', 8400, null, 23, 5, 'SG06-100'],
            ['white-iris', '50ml', 3500, null, 36, 5, 'WI07-50'],
            ['white-iris', '100ml', 6200, null, 24, 5, 'WI07-100'],
            ['desert-sandal', '50ml', 3800, null, 37, 5, 'DS08-50'],
            ['desert-sandal', '100ml', 6600, 5610, 25, 5, 'DS08-100'],
            ['cedar-smoke', '50ml', 3400, null, 38, 5, 'CS09-50'],
            ['cedar-smoke', '100ml', 5900, null, 26, 5, 'CS09-100'],
            ['jasmine-bloom', '50ml', 3300, null, 39, 5, 'JB10-50'],
            ['jasmine-bloom', '100ml', 5800, null, 3, 5, 'JB10-100'],
            ['royal-vetiver', '50ml', 3700, null, 40, 5, 'RV11-50'],
            ['royal-vetiver', '100ml', 6500, null, 28, 5, 'RV11-100'],
            ['vanilla-ember', '50ml', 3600, null, 41, 5, 'VE12-50'],
            ['vanilla-ember', '100ml', 6400, null, 29, 5, 'VE12-100'],
            ['discovery-set', '6 x 10ml', 4500, null, 25, 5, 'DS13-SET'],
        ];
        foreach ($variants as $v) {
            $vid = DB::table('product_variants')->insertGetId([
                'product_id' => $prodIds[$v[0]],
                'size_label' => $v[1],
                'price' => $v[2],
                'sale_price' => $v[3],
                'stock' => $v[4],
                'low_stock_threshold' => $v[5],
                'sku' => $v[6],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('inventory_logs')->insert([
                'variant_id' => $vid,
                'change_qty' => $v[4],
                'balance_after' => $v[4],
                'reason' => 'Opening stock',
                'ref' => 'SEED',
                'created_at' => now(),
            ]);
        }

        DB::table('coupons')->insert([
            ['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'min_order' => 2000, 'max_uses' => 0, 'used_count' => 0, 'expires_at' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'FLAT500', 'type' => 'fixed', 'value' => 500, 'min_order' => 6000, 'max_uses' => 100, 'used_count' => 0, 'expires_at' => '2027-12-31', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('banners')->insert([
            ['title' => 'Scent that stays with you', 'subtitle' => 'Discover our new Amber Dusk and Citrus Lagoon, made to last all day.', 'button_text' => 'Shop New Arrivals', 'link' => 'shop?sort=new', 'image' => 'b-hero-1.jpg', 'bg_color' => '#1f2d27', 'sort_order' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Oud, reimagined', 'subtitle' => 'Deep, smoky and refined. Explore the Oud & Attar collection.', 'button_text' => 'Explore Oud', 'link' => 'shop?cat=oud-attar', 'image' => 'b-hero-2.jpg', 'bg_color' => '#3a2a1c', 'sort_order' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Gift the unforgettable', 'subtitle' => 'Beautifully boxed sets with free shipping over Rs. 5,000.', 'button_text' => 'Shop Gift Sets', 'link' => 'shop?cat=gift-sets', 'image' => 'b-hero-3.jpg', 'bg_color' => '#5a2536', 'sort_order' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $pages = [
            ['about-us', 'About Us', '<p>AAND PERFUMES creates long-lasting fragrances for everyday wear and special moments. Each scent is blended with quality ingredients and made to be enjoyed by everyone.</p><p>Edit this page from <strong>Admin &rarr; Pages</strong>.</p>'],
            ['contact-us', 'Contact Us', '<p>Questions about an order or a fragrance? Send us a message and we will reply within one working day.</p>'],
            ['faqs', 'Frequently Asked Questions', '<h3>How long does delivery take?</h3><p>Orders are delivered within 3-5 working days across Pakistan.</p><h3>Are your perfumes authentic?</h3><p>Yes. Every bottle is made and quality-checked by us.</p><h3>Can I pay on delivery?</h3><p>Yes, Cash on Delivery is available nationwide.</p><h3>How can I track my order?</h3><p>Use the Track Order page with your order number and email, or log in to your account.</p>'],
            ['shipping-policy', 'Shipping Policy', '<p>We ship across Pakistan. Orders are processed within 24 hours (working days) and usually arrive in 3-5 working days.</p><p>Shipping is a flat fee, and free above the minimum order value shown at checkout.</p>'],
            ['return-policy', 'Return &amp; Exchange Policy', '<p>If your item arrives damaged or incorrect, contact us within 3 days of delivery with photos and we will replace it. Opened or used products cannot be returned for hygiene reasons.</p>'],
            ['privacy-policy', 'Privacy Policy', '<p>We collect only the information needed to process your orders and improve your experience. We never sell your personal data.</p>'],
            ['terms-and-conditions', 'Terms &amp; Conditions', '<p>By placing an order you agree to provide accurate information and to our shipping and return policies. Prices and availability may change without notice.</p>'],
        ];
        foreach ($pages as $pg) {
            DB::table('pages')->insert(['slug' => $pg[0], 'title' => $pg[1], 'content' => $pg[2], 'created_at' => now(), 'updated_at' => now()]);
        }

        $settings = [
            'site_tagline' => 'Long-lasting fragrances, delivered across Pakistan',
            'announcement' => 'Free shipping on orders over Rs. 5,000  |  Cash on Delivery available',
            'contact_email' => 'hello@aandperfumes.test',
            'contact_phone' => '+92 300 0000000',
            'whatsapp' => '923000000000',
            'address' => 'Lahore, Pakistan',
            'shipping_fee' => '250',
            'free_shipping_min' => '5000',
            'bank_details' => "Bank: Your Bank Name\nAccount title: AAND PERFUMES\nAccount no: 0000-0000000000\nIBAN: PK00XXXX0000000000000000\nAfter payment, send the receipt on WhatsApp with your order number.",
            'instagram' => '#',
            'facebook' => '#',
        ];
        foreach ($settings as $k => $v) {
            DB::table('settings')->insert(['k' => $k, 'v' => $v]);
        }
    }
}
