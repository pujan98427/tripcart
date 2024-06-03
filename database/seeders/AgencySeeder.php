<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Page;
use App\Models\TravelCategory;
use App\Models\User;
use App\Models\UserPageBlock;
use App\Models\UserPageLayout;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AgencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::beginTransaction();
        try {
            $this->call([
                PageInitialSeeder::class
            ]);
            if ($category = TravelCategory::first()) {
                if ($page = Page::with(['layouts.blockLayouts.block'])->first()) {
                    $user = User::create([
                        'first_name' => 'Travel',
                        'last_name' => 'Engine',
                        'slug' => 'travel-engine',
                        'email' => 'codewing@gmail.com',
                        'password' => Hash::make('password'),
                        'email_verified_at' => now(),
                        'user_type' => 'travel_admin',
                        'is_active' => true
                    ]);
                    Agency::create([
                        'user_id' => $user->id,
                        'has_custom_domain' => true,
                        'title' => "Travel Engine",
                        'travel_category_id' => $category->id,
                        'domain' => 'travel-engine',
                        'custom_domain' => env('HOSTING_DOMAIN','http://tripcart.prod'),
                        'currency' => '$'
                    ]);
                    Artisan::call('app:initial-resource-command', ['email' => $user->email]);
                    foreach ($page->layouts as $layout) {
                        // UserPageLayout::create(['user_id' => $user->id, 'page_layout_id' => $layout->id]);
                        foreach ($layout->blockLayouts as $index => $blockLayout) {
                            $settings = [
                                ['layout_settings' => json_decode($blockLayout->block->layout_settings, true)],
                                ['style_settings' => json_decode($bloagencyckLayout->block->style_settings, true)]
                            ];
                            UserPageBlock::create(['user_id' => $user->id, 'page_id' => $page->id, 'block_layout_id' => $blockLayout->id, 'order' => ++$index, 'settings' => json_encode($settings)]);
                        }
                    }
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
    }
}
