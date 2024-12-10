<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = array(
            array(
                'name' => 'Arabic',
                'flag_emoji' => '🇸🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sa.svg'
            ),
            array(
                'name' => 'English (UK)',
                'flag_emoji' => '🇬🇧',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gb.svg'
            ),
            array(
                'name' => 'English (US)',
                'flag_emoji' => '🇺🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/us.svg'
            ),
            array(
                'name' => 'French',
                'flag_emoji' => '🇫🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fr.svg'
            ),
            array(
                'name' => 'Spanish',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg'
            ),
            array(
                'name' => 'Portuguese',
                'flag_emoji' => '🇵🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pt.svg'
            ),
            array(
                'name' => 'Mandarin Chinese',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg'
            ),
            array(
                'name' => 'Russian',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Hindi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Bengali',
                'flag_emoji' => '🇧🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bd.svg'
            ),
            array(
                'name' => 'German',
                'flag_emoji' => '🇩🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/de.svg'
            ),
            array(
                'name' => 'Italian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg'
            ),
            array(
                'name' => 'Japanese',
                'flag_emoji' => '🇯🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/jp.svg'
            ),
            array(
                'name' => 'Korean',
                'flag_emoji' => '🇰🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kr.svg'
            ),
            array(
                'name' => 'Dutch',
                'flag_emoji' => '🇳🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/nl.svg'
            ),
            array(
                'name' => 'Swedish',
                'flag_emoji' => '🇸🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/se.svg'
            ),
            array(
                'name' => 'Danish',
                'flag_emoji' => '🇩🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/dk.svg'
            ),
            array(
                'name' => 'Norwegian',
                'flag_emoji' => '🇳🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/no.svg'
            ),
            array(
                'name' => 'Finnish',
                'flag_emoji' => '🇫🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fi.svg'
            ),
            array(
                'name' => 'Greek',
                'flag_emoji' => '🇬🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gr.svg'
            ),
            array(
                'name' => 'Turkish',
                'flag_emoji' => '🇹🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tr.svg'
            ),
            array(
                'name' => 'Swahili',
                'flag_emoji' => '🇰🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ke.svg'
            ),
            array(
                'name' => 'Malay',
                'flag_emoji' => '🇲🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/my.svg'
            ),
            array(
                'name' => 'Nepali',
                'flag_emoji' => '🇳🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/np.svg'
            )
        );

        foreach ($languages as $language){
            $create_language = Language::updateOrCreate([
                'name' => $language['name'],
            ],
            [
                'name' => $language['name'],
                'flag_emoji' => $language['flag_emoji'],
                'flag_image' => $language['flag_image']
            ]);
        }
    }
}
