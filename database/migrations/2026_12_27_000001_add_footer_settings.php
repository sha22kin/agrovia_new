<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The footer is edited in the admin panel: logo, about text and copyright in General Setting,
 * the link columns in Menus. This adds the two new settings and the starting menus.
 */
return new class extends Migration
{
    // location => [column heading, [label => page slug or link]]
    private const MENUS = [
        'Footer Quick Links' => ['Quick Links', [
            'Home' => '/',
            'Marketplace' => 'marketplace',
            'Community' => 'community',
            'Market Prices' => '/',
            'Farming Tips' => 'learn',
        ]],
        'Footer Company' => ['Company', [
            'About Us' => 'about-us',
            'Our Mission' => 'about-us',
            'Careers' => 'career',
            'Blog' => 'official-blogs',
            'Contact Us' => 'contact-us',
        ]],
        'Footer Support' => ['Support', [
            'Help Center' => 'contact-us',
            'FAQs' => 'faq',
            'Terms & Conditions' => 'terms-and-conditions',
            'Privacy Policy' => 'privacy-policy',
        ]],
        'Footer Bottom' => ['Footer Bottom', [
            'Privacy Policy' => 'privacy-policy',
            'Terms & Conditions' => 'terms-and-conditions',
        ]],
    ];

    public function up(): void
    {
        Schema::table('generals', function (Blueprint $table) {
            if (!Schema::hasColumn('generals', 'footer_logo')) {
                $table->string('footer_logo', 100)->nullable()->after('logo');
            }
            if (!Schema::hasColumn('generals', 'footer_about')) {
                $table->text('footer_about')->nullable()->after('copyright_text');
            }
        });

        DB::table('generals')->whereNull('footer_about')->update([
            'footer_about' => 'Agroviea is a digital platform dedicated to empowering farmers, connecting communities and creating better opportunities across the agricultural sector.',
        ]);

        // The old value was never shown on the site; only an empty or sample text is replaced.
        DB::table('generals')
            ->where(fn ($q) => $q->whereNull('copyright_text')->orWhere('copyright_text', '')->orWhere('copyright_text', 'like', 'Lorem ipsum%'))
            ->update(['copyright_text' => 'Agroviea. All rights reserved.']);

        foreach (self::MENUS as $location => [$heading, $links]) {
            if (DB::table('attributes')->where('type', 8)->where('location', $location)->exists()) {
                continue;
            }
            $row = ['type' => 8, 'status' => 'active', 'addedby_id' => 1, 'created_at' => now(), 'updated_at' => now()];
            $menuId = DB::table('attributes')->insertGetId($row + ['name' => $heading, 'location' => $location]);
            $position = 0;
            foreach ($links as $label => $link) {
                DB::table('attributes')->insert($row + [
                    'name' => $label,
                    'slug' => $link,
                    'menu_type' => 0,
                    'parent_id' => $menuId,
                    'category_id' => $menuId,
                    'view' => $position++,
                ]);
            }
        }
    }

    // The menus stay: the admin may have changed them.
    public function down(): void
    {
        Schema::table('generals', function (Blueprint $table) {
            $table->dropColumn(['footer_logo', 'footer_about']);
        });
    }
};
