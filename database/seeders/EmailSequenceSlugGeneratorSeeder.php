<?php

namespace Database\Seeders;

use App\Models\EmailSequenceEmail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmailSequenceSlugGeneratorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $emailTemplates = EmailSequenceEmail::whereNull('slug')->get();
        foreach ($emailTemplates as $template) {
            $template->slug = slug($template->name);
            $template->save();
        }
    }
}
