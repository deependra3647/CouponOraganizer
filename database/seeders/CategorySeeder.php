<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Seed MongoDB categories collection from config.
     */
    public function run(): void
    {
        foreach (config('coupon.categories', []) as $name => $meta) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'icon' => $meta['icon'],
                    'color' => $meta['color'],
                    'gradient' => $meta['gradient'],
                    'description' => "{$name} deals and discount coupons",
                ]
            );
        }
    }
}
