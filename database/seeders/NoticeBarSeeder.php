<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\NoticeBar;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NoticeBarSeeder extends Seeder
{
    public function run(): void
    {
        $agencies = Agency::all();
        foreach ($agencies as $agency) {
            if (!$agency->noticeBar) {
                NoticeBar::create([
                    'agency_id' => $agency->id,
                    'title' => '',
                    'button_label' => '',
                    'button_link' => '',
                    'open_in_new_tab' => true,
                    'background_color' => '#005DA5',
                ]);
            }
        }
    }
};