<?php

namespace Database\Seeders;

use App\Models\Attribute;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Marketplace categories and sub-categories.
 * Run with: php artisan db:seed --class=CategorySeeder
 * Safe to run again: existing rows keep their id, slug and status, and nothing is deleted.
 */
class CategorySeeder extends Seeder
{
    // category => [sub-category => Bangla name]
    private const CATEGORIES = [
        'Agricultural Produce' => [
            'Rice' => 'ধান ও চাল',
            'Potato' => 'আলু',
            'Onion' => 'পেঁয়াজ',
            'Vegetables' => 'শাকসবজি',
            'Fruits' => 'ফলমূল',
            'Spices' => 'মসলা',
            'Pulses' => 'ডাল',
            'Jute' => 'পাট',
            'Sugarcane' => 'আখ',
            'Other Farm Produce' => 'অন্যান্য কৃষিপণ্য',
        ],
        'Animals & Livestock' => [
            'Cattle' => 'গরু',
            'Goats' => 'ছাগল',
            'Sheep' => 'ভেড়া',
            'Buffalo' => 'মহিষ',
            'Poultry' => 'মুরগি',
            'Ducks' => 'হাঁস',
            'Pigeons & Birds' => 'কবুতর ও পাখি',
            'Dairy Animals' => 'দুগ্ধ উৎপাদনকারী পশু',
            'Livestock Offspring' => 'বাছুর ও বাচ্চা',
            'Eggs' => 'ডিম',
            'Other Livestock' => null,
        ],
        'Landscaping & Gardening' => [
            'Indoor Plants' => null,
            'Outdoor Plants' => null,
            'Flower Plants' => null,
            'Fruit Plants & Saplings' => null,
            'Vegetable Seedlings' => null,
            'Ornamental Plants' => null,
            'Nursery Products' => null,
            'Garden Tools' => null,
            'Gardening Accessories' => null,
            'Landscaping Materials' => null,
            'Lawn & Grass' => null,
            'Others' => null,
        ],
        'Agricultural Commodities' => [
            'Rice' => 'চাল',
            'Wheat' => 'গম',
            'Corn / Maize' => 'ভুট্টা',
            'Soybean' => 'সয়াবিন',
            'Mustard' => 'সরিষা',
            'Pulses' => 'ডাল',
            'Jute' => 'পাট',
            'Oilseeds' => 'তেলবীজ',
            'Sugar' => 'চিনি',
            'Animal Feed Raw Materials' => null,
            'Bulk Agricultural Products' => null,
        ],
        'Nutrients & Crop Protection' => [
            'Chemical Fertilizers' => null,
            'Organic Fertilizers' => null,
            'Organic Compost' => null,
            'Seeds' => null,
            'Hybrid Seeds' => null,
            'Pesticides' => null,
            'Insecticides' => null,
            'Fungicides' => null,
            'Herbicides' => null,
            'Plant Growth Regulators' => null,
            'Micronutrients' => null,
            'Biofertilizers' => null,
            'Crop Protection Products' => null,
            'Others' => null,
        ],
        'Agricultural Equipment' => [
            'Tractors' => null,
            'Power Tillers' => null,
            'Harvesters' => null,
            'Seeders & Planters' => null,
            'Irrigation Pumps' => null,
            'Sprayers' => null,
            'Threshers' => null,
            'Cultivators' => null,
            'Agricultural Tools' => null,
            'Spare Parts' => null,
            'Farm Machinery Rental' => null,
            'Others' => null,
        ],
    ];

    // Sub-categories that already existed under a shorter name: new name => old name.
    private const RENAMED = [
        'Flower Plants' => 'Flowers',
        'Nursery Products' => 'Nursery',
        'Corn / Maize' => 'Corn',
        'Irrigation Pumps' => 'Irrigation',
    ];

    public function run(): void
    {
        DB::transaction(function () {
            foreach (self::CATEGORIES as $name => $subs) {
                $parent = $this->save($name, null, null);
                foreach ($subs as $subName => $bangla) {
                    $this->save($subName, $bangla, $parent->id);
                }
            }
        });
    }

    private function save(string $name, ?string $bangla, ?int $parentId): Attribute
    {
        $find = fn (string $wanted) => Attribute::where('type', 0)->where('status', '<>', 'temp')
            ->where('parent_id', $parentId)->where('name', $wanted)->first();

        $category = $find($name);
        if (!$category && $parentId && isset(self::RENAMED[$name])) {
            $category = $find(self::RENAMED[$name]);
        }

        if (!$category) {
            $category = new Attribute();
            $category->type = 0;
            $category->parent_id = $parentId;
            $category->status = 'active';
            $category->addedby_id = 1;
        }

        $category->name = $name;
        $category->name_bn = $category->name_bn ?: $bangla;
        $category->save();

        // Same slug rule as the admin category form.
        if (!$category->slug) {
            $slug = Str::slug($name);
            $taken = Attribute::where('type', 0)->where('slug', $slug)->where('id', '<>', $category->id)->exists();
            $category->slug = $taken ? $slug.'-'.$category->id : $slug;
            $category->save();
        }

        return $category;
    }
}
