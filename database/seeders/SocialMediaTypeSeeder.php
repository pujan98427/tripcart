<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialMediaTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        if there is no data on social media types table
        if (DB::table("social_media_types")->count() ==0){
            DB::table("social_media_types")->insert([
                [
                    "title"      => "Facebook",
                    "identifier" => "facebook",
                    "icon"       => "fab fa-facebook",
                    'created_at' => now(),
                ],
                [
                    "title"      => "Twitter",
                    "identifier" => "twitter",
                    "icon"       => "fab fa-twitter",
                    'created_at' => now(),
                ]
            ]);
        }
    }
}
