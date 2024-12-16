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
                'name' => 'Amharic',
                'flag_emoji' => '🇪🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/et.svg'
            ),
            array(
                'name' => 'Arabic',
                'flag_emoji' => '🇸🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sa.svg'
            ),
            array(
                'name' => 'Azerbaijani',
                'flag_emoji' => '🇦🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/az.svg'
            ),
            array(
                'name' => 'Bengali',
                'flag_emoji' => '🇧🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bd.svg'
            ),
            array(
                'name' => 'Burmese',
                'flag_emoji' => '🇲🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mm.svg'
            ),
            array(
                'name' => 'Chhattisgarhi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Czech',
                'flag_emoji' => '🇨🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cz.svg'
            ),
            array(
                'name' => 'English',
                'flag_emoji' => '🇬🇧',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gb.svg'
            ),
            array(
                'name' => 'Farsi (Persian)',
                'flag_emoji' => '🇮🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ir.svg'
            ),
            array(
                'name' => 'French',
                'flag_emoji' => '🇫🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fr.svg'
            ),
            array(
                'name' => 'German',
                'flag_emoji' => '🇩🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/de.svg'
            ),
            array(
                'name' => 'Greek',
                'flag_emoji' => '🇬🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gr.svg'
            ),
            array(
                'name' => 'Gujarati',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Hausa',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg'
            ),
            array(
                'name' => 'Hindi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Hungarian',
                'flag_emoji' => '🇭🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/hu.svg'
            ),
            array(
                'name' => 'Indonesian',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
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
                'name' => 'Kannada',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Kazakh',
                'flag_emoji' => '🇰🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kz.svg'
            ),
            array(
                'name' => 'Korean',
                'flag_emoji' => '🇰🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kr.svg'
            ),
            array(
                'name' => 'Malay (Bahasa Melayu)',
                'flag_emoji' => '🇲🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/my.svg'
            ),
            array(
                'name' => 'Malayalam',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Mandarin Chinese',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg'
            ),
            array(
                'name' => 'Marathi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Odia (Oriya)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Polish',
                'flag_emoji' => '🇵🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pl.svg'
            ),
            array(
                'name' => 'Portuguese',
                'flag_emoji' => '🇵🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pt.svg'
            ),
            array(
                'name' => 'Punjabi (Western)',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg'
            ),
            array(
                'name' => 'Romanian',
                'flag_emoji' => '🇷🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ro.svg'
            ),
            array(
                'name' => 'Russian',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Serbo-Croatian',
                'flag_emoji' => '🇷🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/rs.svg'
            ),
            array(
                'name' => 'Shona',
                'flag_emoji' => '🇿🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/zw.svg'
            ),
            array(
                'name' => 'Sindhi',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg'
            ),
            array(
                'name' => 'Somali',
                'flag_emoji' => '🇸🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/so.svg'
            ),
            array(
                'name' => 'Spanish',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg'
            ),
            array(
                'name' => 'Swahili',
                'flag_emoji' => '🇰🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ke.svg'
            ),
            array(
                'name' => 'Tagalog (Filipino)',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg'
            ),
            array(
                'name' => 'Tamil',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Telugu',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Thai',
                'flag_emoji' => '🇹🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/th.svg'
            ),
            array(
                'name' => 'Turkish',
                'flag_emoji' => '🇹🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tr.svg'
            ),
            array(
                'name' => 'Ukrainian',
                'flag_emoji' => '🇺🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ua.svg'
            ),
            array(
                'name' => 'Urdu',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg'
            ),
            array(
                'name' => 'Vietnamese',
                'flag_emoji' => '🇻🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/vn.svg'
            ),
            array(
                'name' => 'Xhosa',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg'
            ),
            array(
                'name' => 'Yoruba',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg'
            ),
            array(
                'name' => 'Zulu',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg'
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
