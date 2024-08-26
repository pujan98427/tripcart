<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = Agency::select('id','user_id')->get();
        $pages = [];
        foreach ($agencies as $key => $agency) {
            array_push($pages, [
                "title" => "Terms & conditions",
                "slug" => "terms-and-conditions",
                "status" => true,
                "published" => true,
                "description" => "",
                "agency_id" => $agency->id,
                "user_id" => $agency->user_id,
                "author_id" => $agency->user_id,
                "published_on" => now()
            ]);
            array_push($pages, [
                "title" => "Privacy Policy",
                "slug" => "privacy-policy",
                "status" => true,
                "published" => true,
                "description" => "",
                "agency_id" => $agency->id,
                "user_id" => $agency->user_id,
                "author_id" => $agency->user_id,
                "published_on" => now()
            ]);
        }
        if (count($pages) > 0) {
            array_walk($pages, fn ($page) => BlogPage::updateOrCreate(["agency_id" => $agency->id, "slug" => $page['slug']],$page));
        }
    }
}
