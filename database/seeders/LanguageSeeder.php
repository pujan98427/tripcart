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
                'name' => 'English',
                'flag_emoji' => '🇬🇧',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gb.svg'
            ),
            array(
                'name' => 'Mandarin Chinese',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg'
            ),
            array(
                'name' => 'Hindi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Spanish',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg'
            ),
            array(
                'name' => 'French',
                'flag_emoji' => '🇫🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fr.svg'
            ),
            array(
                'name' => 'Modern Standard Arabic',
                'flag_emoji' => '🇸🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sa.svg'
            ),
            array(
                'name' => 'Bengali',
                'flag_emoji' => '🇧🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bd.svg'
            ),
            array(
                'name' => 'Russian',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Urdu',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg'
            ),
            array(
                'name' => 'German',
                'flag_emoji' => '🇩🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/de.svg'
            ),
            array(
                'name' => 'Japanese',
                'flag_emoji' => '🇯🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/jp.svg'
            ),
            array(
                'name' => 'Abkhaz',
                'flag_emoji' => '🇦🇧',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ab.svg'
            ),
            array(
                'name' => 'Acehnese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Acholi',
                'flag_emoji' => '🇺🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ug.svg'
            ),
            array(
                'name' => 'Afar',
                'flag_emoji' => '🇩🇯',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/dj.svg'
            ),
            array(
                'name' => 'Afrikaans',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg'
            ),
            array(
                'name' => 'Albanian',
                'flag_emoji' => '🇦🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/al.svg'
            ),
            array(
                'name' => 'Alur',
                'flag_emoji' => '🇺🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ug.svg'
            ),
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
                'name' => 'Armenian',
                'flag_emoji' => '🇦🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/am.svg'
            ),
            array(
                'name' => 'Assamese',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Avar',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Awadhi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Aymara',
                'flag_emoji' => '🇧🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bo.svg'
            ),
            array(
                'name' => 'Azerbaijani',
                'flag_emoji' => '🇦🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/az.svg'
            ),
            array(
                'name' => 'Balinese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Baluchi',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg'
            ),
            array(
                'name' => 'Bambara',
                'flag_emoji' => '🇲🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ml.svg'
            ),
            array(
                'name' => 'Baoulé',
                'flag_emoji' => '🇨🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ci.svg'
            ),
            array(
                'name' => 'Bashkir',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Basque',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg'
            ),
            array(
                'name' => 'Batak Karo',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Batak Simalungun',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Batak Toba',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Belarusian',
                'flag_emoji' => '🇧🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/by.svg'
            ),
            array(
                'name' => 'Bemba',
                'flag_emoji' => '🇿🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/zm.svg'
            ),
            array(
                'name' => 'Betawi',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Bhojpuri',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Bikol',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg'
            ),
            array(
                'name' => 'Bosnian',
                'flag_emoji' => '🇧🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ba.svg'
            ),
            array(
                'name' => 'Breton',
                'flag_emoji' => '🌐',
                'flag_image' => ''
            ),
            array(
                'name' => 'Bulgarian',
                'flag_emoji' => '🇧🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bg.svg'
            ),
            array(
                'name' => 'Buryat',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Cantonese',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg'
            ),
            array(
                'name' => 'Catalan',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg'
            ),
            array(
                'name' => 'Cebuano',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg'
            ),
            array(
                'name' => 'Chamorro',
                'flag_emoji' => '🇬🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gu.svg'
            ),
            array(
                'name' => 'Chechen',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Chichewa',
                'flag_emoji' => '🇲🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mw.svg'
            ),
            array(
                'name' => 'Chinese (Simplified)',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg'
            ),
            array(
                'name' => 'Chinese (Traditional)',
                'flag_emoji' => '🇹🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tw.svg'
            ),
            array(
                'name' => 'Chuukese',
                'flag_emoji' => '🇫🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fm.svg'
            ),
            array(
                'name' => 'Chuvash',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Corsican',
                'flag_emoji' => '🇫🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fr.svg'
            ),
            array(
                'name' => 'Crimean Tatar (Cyrillic)',
                'flag_emoji' => '🇺🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ua.svg'
            ),
            array(
                'name' => 'Crimean Tatar (Latin)',
                'flag_emoji' => '🇺🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ua.svg'
            ),
            array(
                'name' => 'Croatian',
                'flag_emoji' => '🇭🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/hr.svg'
            ),
            array(
                'name' => 'Czech',
                'flag_emoji' => '🇨🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cz.svg'
            ),
            array(
                'name' => 'Danish',
                'flag_emoji' => '🇩🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/dk.svg'
            ),
            array(
                'name' => 'Dari',
                'flag_emoji' => '🇦🇫',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/af.svg'
            ),
            array(
                'name' => 'Dhivehi',
                'flag_emoji' => '🇲🇻',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mv.svg'
            ),
            array(
                'name' => 'Dinka',
                'flag_emoji' => '🇸🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ss.svg'
            ),
            array(
                'name' => 'Dogri',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Dombe',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Dutch',
                'flag_emoji' => '🇳🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/nl.svg'
            ),
            array(
                'name' => 'Dyula',
                'flag_emoji' => '🇨🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ci.svg'
            ),
            array(
                'name' => 'Dzongkha',
                'flag_emoji' => '🇧🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bt.svg'
            ),
            array(
                'name' => 'Esperanto',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Estonian',
                'flag_emoji' => '🇪🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ee.svg'
            ),
            array(
                'name' => 'Ewe',
                'flag_emoji' => '🇹🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tg.svg'
            ),
            array(
                'name' => 'Faroese',
                'flag_emoji' => '🇫🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fo.svg'
            ),
            array(
                'name' => 'Fijian',
                'flag_emoji' => '🇫🇯',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fj.svg'
            ),
            array(
                'name' => 'Filipino',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg'
            ),
            array(
                'name' => 'Finnish',
                'flag_emoji' => '🇫🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fi.svg'
            ),
            array(
                'name' => 'Fon',
                'flag_emoji' => '🇧🇯',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bj.svg'
            ),
            array(
                'name' => 'French (Canada)',
                'flag_emoji' => '🇨🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ca.svg'
            ),
            array(
                'name' => 'Frisian',
                'flag_emoji' => '🇳🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/nl.svg'
            ),
            array(
                'name' => 'Friulian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg'
            ),
            array(
                'name' => 'Fulani',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg'
            ),
            array(
                'name' => 'Ga',
                'flag_emoji' => '🇬🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gh.svg'
            ),
            array(
                'name' => 'Galician',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg'
            ),
            array(
                'name' => 'Georgian',
                'flag_emoji' => '🇬🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ge.svg'
            ),
            array(
                'name' => 'Greek',
                'flag_emoji' => '🇬🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gr.svg'
            ),
            array(
                'name' => 'Guarani',
                'flag_emoji' => '🇵🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/py.svg'
            ),
            array(
                'name' => 'Gujarati',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Haitian Creole',
                'flag_emoji' => '🇭🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ht.svg'
            ),
            array(
                'name' => 'Hakha Chin',
                'flag_emoji' => '🇲🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mm.svg'
            ),
            array(
                'name' => 'Hausa',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg'
            ),
            array(
                'name' => 'Hawaiian',
                'flag_emoji' => '🇺🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/us.svg'
            ),
            array(
                'name' => 'Hebrew',
                'flag_emoji' => '🇮🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/il.svg'
            ),
            array(
                'name' => 'Hiligaynon',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg'
            ),
            array(
                'name' => 'Hmong',
                'flag_emoji' => '🇱🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/la.svg'
            ),
            array(
                'name' => 'Hungarian',
                'flag_emoji' => '🇭🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/hu.svg'
            ),
            array(
                'name' => 'Hunsrik',
                'flag_emoji' => '🇧🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/br.svg'
            ),
            array(
                'name' => 'Iban',
                'flag_emoji' => '🇲🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/my.svg'
            ),
            array(
                'name' => 'Icelandic',
                'flag_emoji' => '🇮🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/is.svg'
            ),
            array(
                'name' => 'Igbo',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg'
            ),
            array(
                'name' => 'Ilocano',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg'
            ),
            array(
                'name' => 'Indonesian',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Inuktut (Latin)',
                'flag_emoji' => '🇨🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ca.svg'
            ),
            array(
                'name' => 'Inuktut (Syllabics)',
                'flag_emoji' => '🇨🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ca.svg'
            ),
            array(
                'name' => 'Irish',
                'flag_emoji' => '🇮🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ie.svg'
            ),
            array(
                'name' => 'Italian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg'
            ),
            array(
                'name' => 'Jamaican Patois',
                'flag_emoji' => '🇯🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/jm.svg'
            ),
            array(
                'name' => 'Javanese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Jingpo',
                'flag_emoji' => '🇲🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mm.svg'
            ),
            array(
                'name' => 'Kalaallisut',
                'flag_emoji' => '🇬🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gl.svg'
            ),
            array(
                'name' => 'Kannada',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Kanuri',
                'flag_emoji' => '🇳🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ne.svg'
            ),
            array(
                'name' => 'Kapampangan',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg'
            ),
            array(
                'name' => 'Kazakh',
                'flag_emoji' => '🇰🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kz.svg'
            ),
            array(
                'name' => 'Khasi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Khmer',
                'flag_emoji' => '🇰🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kh.svg'
            ),
            array(
                'name' => 'Kiga',
                'flag_emoji' => '🇺🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ug.svg'
            ),
            array(
                'name' => 'Kikongo',
                'flag_emoji' => '🇨🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cd.svg'
            ),
            array(
                'name' => 'Kinyarwanda',
                'flag_emoji' => '🇷🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/rw.svg'
            ),
            array(
                'name' => 'Kituba',
                'flag_emoji' => '🇨🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cg.svg'
            ),
            array(
                'name' => 'Kokborok',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Komi',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Konkani',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Korean',
                'flag_emoji' => '🇰🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kr.svg'
            ),
            array(
                'name' => 'Krio',
                'flag_emoji' => '🇸🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sl.svg'
            ),
            array(
                'name' => 'Kurdish (Kurmanji)',
                'flag_emoji' => '🇹🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tr.svg'
            ),
            array(
                'name' => 'Kurdish (Sorani)',
                'flag_emoji' => '🇮🇶',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/iq.svg'
            ),
            array(
                'name' => 'Kyrgyz',
                'flag_emoji' => '🇰🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kg.svg'
            ),
            array(
                'name' => 'Lao',
                'flag_emoji' => '🇱🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/la.svg'
            ),
            array(
                'name' => 'Latgalian',
                'flag_emoji' => '🇱🇻',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lv.svg'
            ),
            array(
                'name' => 'Latin',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Latvian',
                'flag_emoji' => '🇱🇻',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lv.svg'
            ),
            array(
                'name' => 'Ligurian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg'
            ),
            array(
                'name' => 'Limburgish',
                'flag_emoji' => '🇳🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/nl.svg'
            ),
            array(
                'name' => 'Lingala',
                'flag_emoji' => '🇨🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cd.svg'
            ),
            array(
                'name' => 'Lithuanian',
                'flag_emoji' => '🇱🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lt.svg'
            ),
            array(
                'name' => 'Lombard',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg'
            ),
            array(
                'name' => 'Luganda',
                'flag_emoji' => '🇺🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ug.svg'
            ),
            array(
                'name' => 'Luo',
                'flag_emoji' => '🇰🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ke.svg'
            ),
            array(
                'name' => 'Luxembourgish',
                'flag_emoji' => '🇱🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lu.svg'
            ),
            array(
                'name' => 'Macedonian',
                'flag_emoji' => '🇲🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mk.svg'
            ),
            array(
                'name' => 'Madurese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Maithili',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Makassar',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Malagasy',
                'flag_emoji' => '🇲🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mg.svg'
            ),
            array(
                'name' => 'Malay',
                'flag_emoji' => '🇲🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/my.svg'
            ),
            array(
                'name' => 'Malay (Jawi)',
                'flag_emoji' => '🇲🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/my.svg'
            ),
            array(
                'name' => 'Malayalam',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Maltese',
                'flag_emoji' => '🇲🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mt.svg'
            ),
            array(
                'name' => 'Mam',
                'flag_emoji' => '🇬🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gt.svg'
            ),
            array(
                'name' => 'Manx',
                'flag_emoji' => '🇮🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/im.svg'
            ),
            array(
                'name' => 'Maori',
                'flag_emoji' => '🇳🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/nz.svg'
            ),
            array(
                'name' => 'Marathi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Marshallese',
                'flag_emoji' => '🇲🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mh.svg'
            ),
            array(
                'name' => 'Marwadi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Mauritian Creole',
                'flag_emoji' => '🇲🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mu.svg'
            ),
            array(
                'name' => 'Meadow Mari',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Meiteilon (Manipuri)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Minang',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Mizo',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Mongolian',
                'flag_emoji' => '🇲🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mn.svg'
            ),
            array(
                'name' => 'Myanmar (Burmese)',
                'flag_emoji' => '🇲🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mm.svg'
            ),
            array(
                'name' => 'Nahuatl (Eastern Huasteca)',
                'flag_emoji' => '🇲🇽',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mx.svg'
            ),
            array(
                'name' => 'Ndau',
                'flag_emoji' => '🇿🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/zw.svg'
            ),
            array(
                'name' => 'Ndebele (South)',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg'
            ),
            array(
                'name' => 'Nepalbhasa (Newari)',
                'flag_emoji' => '🇳🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/np.svg'
            ),
            array(
                'name' => 'Nepali',
                'flag_emoji' => '🇳🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/np.svg'
            ),
            array(
                'name' => 'NKo',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Norwegian',
                'flag_emoji' => '🇳🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/no.svg'
            ),
            array(
                'name' => 'Nuer',
                'flag_emoji' => '🇸🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ss.svg'
            ),
            array(
                'name' => 'Occitan',
                'flag_emoji' => '🇫🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fr.svg'
            ),
            array(
                'name' => 'Odia (Oriya)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Oromo',
                'flag_emoji' => '🇪🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/et.svg'
            ),
            array(
                'name' => 'Ossetian',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Pangasinan',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg'
            ),
            array(
                'name' => 'Papiamento',
                'flag_emoji' => '🇦🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/aw.svg'
            ),
            array(
                'name' => 'Pashto',
                'flag_emoji' => '🇦🇫',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/af.svg'
            ),
            array(
                'name' => 'Persian',
                'flag_emoji' => '🇮🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ir.svg'
            ),
            array(
                'name' => 'Polish',
                'flag_emoji' => '🇵🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pl.svg'
            ),
            array(
                'name' => 'Portuguese (Brazil)',
                'flag_emoji' => '🇧🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/br.svg'
            ),
            array(
                'name' => 'Portuguese (Portugal)',
                'flag_emoji' => '🇵🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pt.svg'
            ),
            array(
                'name' => 'Punjabi (Gurmukhi)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Punjabi (Shahmukhi)',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg'
            ),
            array(
                'name' => 'Quechua',
                'flag_emoji' => '🇵🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pe.svg'
            ),
            array(
                'name' => 'Qʼeqchiʼ',
                'flag_emoji' => '🇬🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gt.svg'
            ),
            array(
                'name' => 'Romani',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Romanian',
                'flag_emoji' => '🇷🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ro.svg'
            ),
            array(
                'name' => 'Rundi',
                'flag_emoji' => '🇧🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bi.svg'
            ),
            array(
                'name' => 'Sami (North)',
                'flag_emoji' => '🇳🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/no.svg'
            ),
            array(
                'name' => 'Samoan',
                'flag_emoji' => '🇼🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ws.svg'
            ),
            array(
                'name' => 'Sango',
                'flag_emoji' => '🇨🇫',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cf.svg'
            ),
            array(
                'name' => 'Sanskrit',
                'flag_emoji' => '🇳🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Santali (Latin)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Santali (Ol Chiki)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Scots Gaelic',
                'flag_emoji' => '🏴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gb-sct.svg'
            ),
            array(
                'name' => 'Sepedi',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg'
            ),
            array(
                'name' => 'Serbian',
                'flag_emoji' => '🇷🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/rs.svg'
            ),
            array(
                'name' => 'Sesotho',
                'flag_emoji' => '🇱🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ls.svg'
            ),
            array(
                'name' => 'Seychellois Creole',
                'flag_emoji' => '🇸🇨',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sc.svg'
            ),
            array(
                'name' => 'Shan',
                'flag_emoji' => '🇲🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mm.svg'
            ),
            array(
                'name' => 'Shona',
                'flag_emoji' => '🇿🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/zw.svg'
            ),
            array(
                'name' => 'Sicilian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg'
            ),
            array(
                'name' => 'Silesian',
                'flag_emoji' => '🇵🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pl.svg'
            ),
            array(
                'name' => 'Sindhi',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg'
            ),
            array(
                'name' => 'Sinhala',
                'flag_emoji' => '🇱🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lk.svg'
            ),
            array(
                'name' => 'Slovak',
                'flag_emoji' => '🇸🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sk.svg'
            ),
            array(
                'name' => 'Slovenian',
                'flag_emoji' => '🇸🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/si.svg'
            ),
            array(
                'name' => 'Somali',
                'flag_emoji' => '🇸🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/so.svg'
            ),
            array(
                'name' => 'Sundanese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg'
            ),
            array(
                'name' => 'Susu',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Swahili',
                'flag_emoji' => '🇰🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ke.svg'
            ),
            array(
                'name' => 'Swati',
                'flag_emoji' => '🇸🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sz.svg'
            ),
            array(
                'name' => 'Swedish',
                'flag_emoji' => '🇸🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/se.svg'
            ),
            array(
                'name' => 'Tahitian',
                'flag_emoji' => '🇵🇫',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pf.svg'
            ),
            array(
                'name' => 'Tajik',
                'flag_emoji' => '🇹🇯',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tj.svg'
            ),
            array(
                'name' => 'Tamazight',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Tamazight (Tifinagh)',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Tamil',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Tatar',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Telugu',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Tetum',
                'flag_emoji' => '🇹🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tl.svg'
            ),
            array(
                'name' => 'Thai',
                'flag_emoji' => '🇹🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/th.svg'
            ),
            array(
                'name' => 'Tibetan',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg'
            ),
            array(
                'name' => 'Tigrinya',
                'flag_emoji' => '🇪🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/er.svg'
            ),
            array(
                'name' => 'Tiv',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg'
            ),
            array(
                'name' => 'Tok Pisin',
                'flag_emoji' => '🇵🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pg.svg'
            ),
            array(
                'name' => 'Tongan',
                'flag_emoji' => '🇹🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/to.svg'
            ),
            array(
                'name' => 'Tshiluba',
                'flag_emoji' => '🇨🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cd.svg'
            ),
            array(
                'name' => 'Tsonga',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg'
            ),
            array(
                'name' => 'Tswana',
                'flag_emoji' => '🇧🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bw.svg'
            ),
            array(
                'name' => 'Tulu',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg'
            ),
            array(
                'name' => 'Tumbuka',
                'flag_emoji' => '🇲🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mw.svg'
            ),
            array(
                'name' => 'Turkish',
                'flag_emoji' => '🇹🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tr.svg'
            ),
            array(
                'name' => 'Turkmen',
                'flag_emoji' => '🇹🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tm.svg'
            ),
            array(
                'name' => 'Tuvan',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Twi',
                'flag_emoji' => '🇬🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gh.svg'
            ),
            array(
                'name' => 'Udmurt',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Ukrainian',
                'flag_emoji' => '🇺🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ua.svg'
            ),
            array(
                'name' => 'Uyghur',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg'
            ),
            array(
                'name' => 'Uzbek',
                'flag_emoji' => '🇺🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/uz.svg'
            ),
            array(
                'name' => 'Venda',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg'
            ),
            array(
                'name' => 'Venetian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg'
            ),
            array(
                'name' => 'Vietnamese',
                'flag_emoji' => '🇻🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/vn.svg'
            ),
            array(
                'name' => 'Waray',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg'
            ),
            array(
                'name' => 'Welsh',
                'flag_emoji' => '🏴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gb-wls.svg'
            ),
            array(
                'name' => 'Wolof',
                'flag_emoji' => '🇸🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sn.svg'
            ),
            array(
                'name' => 'Xhosa',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg'
            ),
            array(
                'name' => 'Yakut',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg'
            ),
            array(
                'name' => 'Yiddish',
                'flag_emoji' => '🌍',
                'flag_image' => ''
            ),
            array(
                'name' => 'Yoruba',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg'
            ),
            array(
                'name' => 'Yucatec Maya',
                'flag_emoji' => '🇲🇽',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mx.svg'
            ),
            array(
                'name' => 'Zapotec',
                'flag_emoji' => '🇲🇽',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mx.svg'
            ),
            array(
                'name' => 'Zulu',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg'
            ),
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
