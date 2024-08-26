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
        $seos = Seo::all();
        foreach ($seos as $seo) {
            $seo->update([
                "trip"          => "tours",
                "destination"   => "destinations",
                "activity"      => "activities",
                "post_category" => "category",
                "post"          => "blog",
                "blog_page"     => "page",
            ]);
        }
    }
}
