<?php

namespace Database\Seeders;

use App\Models\Seo;
use Illuminate\Database\Seeder;

class SeoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if ($seo = Seo::first()) {
            $seo->update([
                "post_category" => "post-category",
                "post"          => "blog",
                "blog_page"     => "page",
            ]);
        }

    }
}
