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
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gb.svg',
                'country_code' => 'en-GB'
            ),
            array(
                'name' => 'Mandarin Chinese',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg',
                'country_code' => 'zh-CN'
            ),
            array(
                'name' => 'Hindi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'hi-IN'
            ),
            array(
                'name' => 'Spanish',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg',
                'country_code' => 'es-ES'
            ),
            array(
                'name' => 'French',
                'flag_emoji' => '🇫🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fr.svg',
                'country_code' => 'fr-FR'
            ),
            array(
                'name' => 'Modern Standard Arabic',
                'flag_emoji' => '🇸🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sa.svg',
                'country_code' => 'ar-SA'
            ),
            array(
                'name' => 'Bengali',
                'flag_emoji' => '🇧🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bd.svg',
                'country_code' => 'bn-BD'
            ),
            array(
                'name' => 'Russian',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru-RU'
            ),
            array(
                'name' => 'Urdu',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg',
                'country_code' => 'ur-PK'
            ),
            array(
                'name' => 'German',
                'flag_emoji' => '🇩🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/de.svg',
                'country_code' => 'de-DE'
            ),
            array(
                'name' => 'Japanese',
                'flag_emoji' => '🇯🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/jp.svg',
                'country_code' => 'ja-JP'
            ),
            array(
                'name' => 'Abkhaz',
                'flag_emoji' => '🇦🇧',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ab.svg',
                'country_code' => 'ab'
            ),
            array(
                'name' => 'Acehnese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Acholi',
                'flag_emoji' => '🇺🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ug.svg',
                'country_code' => 'ug'
            ),
            array(
                'name' => 'Afar',
                'flag_emoji' => '🇩🇯',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/dj.svg',
                'country_code' => 'dj'
            ),
            array(
                'name' => 'Afrikaans',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg',
                'country_code' => 'za'
            ),
            array(
                'name' => 'Albanian',
                'flag_emoji' => '🇦🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/al.svg',
                'country_code' => 'al'
            ),
            array(
                'name' => 'Alur',
                'flag_emoji' => '🇺🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ug.svg',
                'country_code' => 'ug'
            ),
            array(
                'name' => 'Amharic',
                'flag_emoji' => '🇪🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/et.svg',
                'country_code' => 'et'
            ),
            array(
                'name' => 'Arabic',
                'flag_emoji' => '🇸🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sa.svg',
                'country_code' => 'ar'
            ),
            array(
                'name' => 'Armenian',
                'flag_emoji' => '🇦🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/am.svg',
                'country_code' => 'am'
            ),
            array(
                'name' => 'Assamese',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Avar',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'av'
            ),
            array(
                'name' => 'Awadhi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Aymara',
                'flag_emoji' => '🇧🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bo.svg',
                'country_code' => 'bo'
            ),
            array(
                'name' => 'Azerbaijani',
                'flag_emoji' => '🇦🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/az.svg',
                'country_code' => 'az'
            ),
            array(
                'name' => 'Balinese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Baluchi',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg',
                'country_code' => 'pk'
            ),
            array(
                'name' => 'Bambara',
                'flag_emoji' => '🇲🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ml.svg',
                'country_code' => 'ml'
            ),
            array(
                'name' => 'Baoulé',
                'flag_emoji' => '🇨🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ci.svg',
                'country_code' => 'ci'
            ),
            array(
                'name' => 'Bashkir',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Basque',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg',
                'country_code' => 'es'
            ),
            array(
                'name' => 'Batak Karo',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Batak Simalungun',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Batak Toba',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Belarusian',
                'flag_emoji' => '🇧🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/by.svg',
                'country_code' => 'by'
            ),
            array(
                'name' => 'Bemba',
                'flag_emoji' => '🇿🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/zm.svg',
                'country_code' => 'zm'
            ),
            array(
                'name' => 'Betawi',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Bhojpuri',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Bikol',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg',
                'country_code' => 'ph'
            ),
            array(
                'name' => 'Bosnian',
                'flag_emoji' => '🇧🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ba.svg',
                'country_code' => 'ba'
            ),
            array(
                'name' => 'Breton',
                'flag_emoji' => '🌐',
                'flag_image' => '',
                'country_code' => 'br'
            ),
            array(
                'name' => 'Bulgarian',
                'flag_emoji' => '🇧🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bg.svg',
                'country_code' => 'bg'
            ),
            array(
                'name' => 'Buryat',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Cantonese',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg',
                'country_code' => 'cn'
            ),
            array(
                'name' => 'Catalan',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg',
                'country_code' => 'es'
            ),
            array(
                'name' => 'Cebuano',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg',
                'country_code' => 'ph'
            ),
            array(
                'name' => 'Chamorro',
                'flag_emoji' => '🇬🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gu.svg',
                'country_code' => 'gu'
            ),
            array(
                'name' => 'Chechen',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Chichewa',
                'flag_emoji' => '🇲🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mw.svg',
                'country_code' => 'mw'
            ),
            array(
                'name' => 'Chinese (Simplified)',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg',
                'country_code' => 'zh-CN'
            ),
            array(
                'name' => 'Chinese (Traditional)',
                'flag_emoji' => '🇹🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tw.svg',
                'country_code' => 'zh-TW'
            ),
            array(
                'name' => 'Chuukese',
                'flag_emoji' => '🇫🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fm.svg',
                'country_code' => 'fm'
            ),
            array(
                'name' => 'Chuvash',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Corsican',
                'flag_emoji' => '🇫🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fr.svg',
                'country_code' => 'fr'
            ),
            array(
                'name' => 'Crimean Tatar (Cyrillic)',
                'flag_emoji' => '🇺🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ua.svg',
                'country_code' => 'ua'
            ),
            array(
                'name' => 'Crimean Tatar (Latin)',
                'flag_emoji' => '🇺🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ua.svg',
                'country_code' => 'ua'
            ),
            array(
                'name' => 'Croatian',
                'flag_emoji' => '🇭🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/hr.svg',
                'country_code' => 'hr'
            ),
            array(
                'name' => 'Czech',
                'flag_emoji' => '🇨🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cz.svg',
                'country_code' => 'cz'
            ),
            array(
                'name' => 'Danish',
                'flag_emoji' => '🇩🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/dk.svg',
                'country_code' => 'dk'
            ),
            array(
                'name' => 'Dari',
                'flag_emoji' => '🇦🇫',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/af.svg',
                'country_code' => 'af'
            ),
            array(
                'name' => 'Dhivehi',
                'flag_emoji' => '🇲🇻',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mv.svg',
                'country_code' => 'mv'
            ),
            array(
                'name' => 'Dinka',
                'flag_emoji' => '🇸🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ss.svg',
                'country_code' => 'ss'
            ),
            array(
                'name' => 'Dogri',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Dombe',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'do'
            ),
            array(
                'name' => 'Dutch',
                'flag_emoji' => '🇳🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/nl.svg',
                'country_code' => 'nl'
            ),
            array(
                'name' => 'Dyula',
                'flag_emoji' => '🇨🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ci.svg',
                'country_code' => 'ci'
            ),
            array(
                'name' => 'Dzongkha',
                'flag_emoji' => '🇧🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bt.svg',
                'country_code' => 'bt'
            ),
            array(
                'name' => 'Esperanto',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'eo'
            ),
            array(
                'name' => 'Estonian',
                'flag_emoji' => '🇪🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ee.svg',
                'country_code' => 'ee'
            ),
            array(
                'name' => 'Ewe',
                'flag_emoji' => '🇹🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tg.svg',
                'country_code' => 'tg'
            ),
            array(
                'name' => 'Faroese',
                'flag_emoji' => '🇫🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fo.svg',
                'country_code' => 'fo'
            ),
            array(
                'name' => 'Fijian',
                'flag_emoji' => '🇫🇯',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fj.svg',
                'country_code' => 'fj'
            ),
            array(
                'name' => 'Filipino',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg',
                'country_code' => 'ph'
            ),
            array(
                'name' => 'Finnish',
                'flag_emoji' => '🇫🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fi.svg',
                'country_code' => 'fi'
            ),
            array(
                'name' => 'Fon',
                'flag_emoji' => '🇧🇯',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bj.svg',
                'country_code' => 'bj'
            ),
            array(
                'name' => 'French (Canada)',
                'flag_emoji' => '🇨🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ca.svg',
                'country_code' => 'ca'
            ),
            array(
                'name' => 'Frisian',
                'flag_emoji' => '🇳🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/nl.svg',
                'country_code' => 'nl'
            ),
            array(
                'name' => 'Friulian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg',
                'country_code' => 'it'
            ),
            array(
                'name' => 'Fulani',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg',
                'country_code' => 'ng'
            ),
            array(
                'name' => 'Ga',
                'flag_emoji' => '🇬🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gh.svg',
                'country_code' => 'gh'
            ),
            array(
                'name' => 'Galician',
                'flag_emoji' => '🇪🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/es.svg',
                'country_code' => 'es'
            ),
            array(
                'name' => 'Georgian',
                'flag_emoji' => '🇬🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ge.svg',
                'country_code' => 'ge'
            ),
            array(
                'name' => 'Greek',
                'flag_emoji' => '🇬🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gr.svg',
                'country_code' => 'gr'
            ),
            array(
                'name' => 'Guarani',
                'flag_emoji' => '🇵🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/py.svg',
                'country_code' => 'py'
            ),
            array(
                'name' => 'Gujarati',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Haitian Creole',
                'flag_emoji' => '🇭🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ht.svg',
                'country_code' => 'ht'
            ),
            array(
                'name' => 'Hakha Chin',
                'flag_emoji' => '🇲🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mm.svg',
                'country_code' => 'mm'
            ),
            array(
                'name' => 'Hausa',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg',
                'country_code' => 'ng'
            ),
            array(
                'name' => 'Hawaiian',
                'flag_emoji' => '🇺🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/us.svg',
                'country_code' => 'us'
            ),
            array(
                'name' => 'Hebrew',
                'flag_emoji' => '🇮🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/il.svg',
                'country_code' => 'il'
            ),
            array(
                'name' => 'Hiligaynon',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg',
                'country_code' => 'ph'
            ),
            array(
                'name' => 'Hmong',
                'flag_emoji' => '🇱🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/la.svg',
                'country_code' => 'la'
            ),
            array(
                'name' => 'Hungarian',
                'flag_emoji' => '🇭🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/hu.svg',
                'country_code' => 'hu'
            ),
            array(
                'name' => 'Hunsrik',
                'flag_emoji' => '🇧🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/br.svg',
                'country_code' => 'br'
            ),
            array(
                'name' => 'Iban',
                'flag_emoji' => '🇲🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/my.svg',
                'country_code' => 'my'
            ),
            array(
                'name' => 'Icelandic',
                'flag_emoji' => '🇮🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/is.svg',
                'country_code' => 'is'
            ),
            array(
                'name' => 'Igbo',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg',
                'country_code' => 'ng'
            ),
            array(
                'name' => 'Ilocano',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg',
                'country_code' => 'ph'
            ),
            array(
                'name' => 'Indonesian',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Inuktut (Latin)',
                'flag_emoji' => '🇨🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ca.svg',
                'country_code' => 'ca'
            ),
            array(
                'name' => 'Inuktut (Syllabics)',
                'flag_emoji' => '🇨🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ca.svg',
                'country_code' => 'ca'
            ),
            array(
                'name' => 'Irish',
                'flag_emoji' => '🇮🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ie.svg',
                'country_code' => 'ie'
            ),
            array(
                'name' => 'Italian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg',
                'country_code' => 'it'
            ),
            array(
                'name' => 'Jamaican Patois',
                'flag_emoji' => '🇯🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/jm.svg',
                'country_code' => 'jm'
            ),
            array(
                'name' => 'Javanese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Jingpo',
                'flag_emoji' => '🇲🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mm.svg',
                'country_code' => 'mm'
            ),
            array(
                'name' => 'Kalaallisut',
                'flag_emoji' => '🇬🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gl.svg',
                'country_code' => 'gl'
            ),
            array(
                'name' => 'Kannada',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Kanuri',
                'flag_emoji' => '🇳🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ne.svg',
                'country_code' => 'ne'
            ),
            array(
                'name' => 'Kapampangan',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg',
                'country_code' => 'ph'
            ),
            array(
                'name' => 'Kazakh',
                'flag_emoji' => '🇰🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kz.svg',
                'country_code' => 'kz'
            ),
            array(
                'name' => 'Khasi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Khmer',
                'flag_emoji' => '🇰🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kh.svg',
                'country_code' => 'kh'
            ),
            array(
                'name' => 'Kiga',
                'flag_emoji' => '🇺🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ug.svg',
                'country_code' => 'ug'
            ),
            array(
                'name' => 'Kikongo',
                'flag_emoji' => '🇨🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cd.svg',
                'country_code' => 'cd'
            ),
            array(
                'name' => 'Kinyarwanda',
                'flag_emoji' => '🇷🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/rw.svg',
                'country_code' => 'rw'
            ),
            array(
                'name' => 'Kituba',
                'flag_emoji' => '🇨🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cg.svg',
                'country_code' => 'cg'
            ),
            array(
                'name' => 'Kokborok',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Komi',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Konkani',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Korean',
                'flag_emoji' => '🇰🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kr.svg',
                'country_code' => 'kr'
            ),
            array(
                'name' => 'Krio',
                'flag_emoji' => '🇸🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sl.svg',
                'country_code' => 'sl'
            ),
            array(
                'name' => 'Kurdish (Kurmanji)',
                'flag_emoji' => '🇹🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tr.svg',
                'country_code' => 'tr'
            ),
            array(
                'name' => 'Kurdish (Sorani)',
                'flag_emoji' => '🇮🇶',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/iq.svg',
                'country_code' => 'iq'
            ),
            array(
                'name' => 'Kyrgyz',
                'flag_emoji' => '🇰🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/kg.svg',
                'country_code' => 'kg'
            ),
            array(
                'name' => 'Lao',
                'flag_emoji' => '🇱🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/la.svg',
                'country_code' => 'la'
            ),
            array(
                'name' => 'Latgalian',
                'flag_emoji' => '🇱🇻',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lv.svg',
                'country_code' => 'lv'
            ),
            array(
                'name' => 'Latin',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'la'
            ),
            array(
                'name' => 'Latvian',
                'flag_emoji' => '🇱🇻',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lv.svg',
                'country_code' => 'lv'
            ),
            array(
                'name' => 'Ligurian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg',
                'country_code' => 'it'
            ),
            array(
                'name' => 'Limburgish',
                'flag_emoji' => '🇳🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/nl.svg',
                'country_code' => 'nl'
            ),
            array(
                'name' => 'Lingala',
                'flag_emoji' => '🇨🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cd.svg',
                'country_code' => 'cd'
            ),
            array(
                'name' => 'Lithuanian',
                'flag_emoji' => '🇱🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lt.svg',
                'country_code' => 'lt'
            ),
            array(
                'name' => 'Lombard',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg',
                'country_code' => 'it'
            ),
            array(
                'name' => 'Luganda',
                'flag_emoji' => '🇺🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ug.svg',
                'country_code' => 'ug'
            ),
            array(
                'name' => 'Luo',
                'flag_emoji' => '🇰🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ke.svg',
                'country_code' => 'ke'
            ),
            array(
                'name' => 'Luxembourgish',
                'flag_emoji' => '🇱🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lu.svg',
                'country_code' => 'lu'
            ),
            array(
                'name' => 'Macedonian',
                'flag_emoji' => '🇲🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mk.svg',
                'country_code' => 'mk'
            ),
            array(
                'name' => 'Madurese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Maithili',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Makassar',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Malagasy',
                'flag_emoji' => '🇲🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mg.svg',
                'country_code' => 'mg'
            ),
            array(
                'name' => 'Malay',
                'flag_emoji' => '🇲🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/my.svg',
                'country_code' => 'my'
            ),
            array(
                'name' => 'Malay (Jawi)',
                'flag_emoji' => '🇲🇾',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/my.svg',
                'country_code' => 'my'
            ),
            array(
                'name' => 'Malayalam',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Maltese',
                'flag_emoji' => '🇲🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mt.svg',
                'country_code' => 'mt'
            ),
            array(
                'name' => 'Mam',
                'flag_emoji' => '🇬🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gt.svg',
                'country_code' => 'gt'
            ),
            array(
                'name' => 'Manx',
                'flag_emoji' => '🇮🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/im.svg',
                'country_code' => 'im'
            ),
            array(
                'name' => 'Maori',
                'flag_emoji' => '🇳🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/nz.svg',
                'country_code' => 'nz'
            ),
            array(
                'name' => 'Marathi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Marshallese',
                'flag_emoji' => '🇲🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mh.svg',
                'country_code' => 'mh'
            ),
            array(
                'name' => 'Marwadi',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Mauritian Creole',
                'flag_emoji' => '🇲🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mu.svg',
                'country_code' => 'mu'
            ),
            array(
                'name' => 'Meadow Mari',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'mrj'
            ),
            array(
                'name' => 'Meiteilon (Manipuri)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Minang',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Mizo',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Mongolian',
                'flag_emoji' => '🇲🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mn.svg',
                'country_code' => 'mn'
            ),
            array(
                'name' => 'Myanmar (Burmese)',
                'flag_emoji' => '🇲🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mm.svg',
                'country_code' => 'mm'
            ),
            array(
                'name' => 'Nahuatl (Eastern Huasteca)',
                'flag_emoji' => '🇲🇽',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mx.svg',
                'country_code' => 'mx'
            ),
            array(
                'name' => 'Ndau',
                'flag_emoji' => '🇿🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/zw.svg',
                'country_code' => 'zw'
            ),
            array(
                'name' => 'Ndebele (South)',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg',
                'country_code' => 'za'
            ),
            array(
                'name' => 'Nepalbhasa (Newari)',
                'flag_emoji' => '🇳🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/np.svg',
                'country_code' => 'np'
            ),
            array(
                'name' => 'Nepali',
                'flag_emoji' => '🇳🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/np.svg',
                'country_code' => 'np'
            ),
            array(
                'name' => 'NKo',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'nqo'
            ),
            array(
                'name' => 'Norwegian',
                'flag_emoji' => '🇳🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/no.svg',
                'country_code' => 'no'
            ),
            array(
                'name' => 'Nuer',
                'flag_emoji' => '🇸🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ss.svg',
                'country_code' => 'ss'
            ),
            array(
                'name' => 'Occitan',
                'flag_emoji' => '🇫🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/fr.svg',
                'country_code' => 'fr'
            ),
            array(
                'name' => 'Odia (Oriya)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Oromo',
                'flag_emoji' => '🇪🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/et.svg',
                'country_code' => 'et'
            ),
            array(
                'name' => 'Ossetian',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Pangasinan',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg',
                'country_code' => 'ph'
            ),
            array(
                'name' => 'Papiamento',
                'flag_emoji' => '🇦🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/aw.svg',
                'country_code' => 'aw'
            ),
            array(
                'name' => 'Pashto',
                'flag_emoji' => '🇦🇫',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/af.svg',
                'country_code' => 'af'
            ),
            array(
                'name' => 'Persian',
                'flag_emoji' => '🇮🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ir.svg',
                'country_code' => 'ir'
            ),
            array(
                'name' => 'Polish',
                'flag_emoji' => '🇵🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pl.svg',
                'country_code' => 'pl'
            ),
            array(
                'name' => 'Portuguese (Brazil)',
                'flag_emoji' => '🇧🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/br.svg',
                'country_code' => 'br'
            ),
            array(
                'name' => 'Portuguese (Portugal)',
                'flag_emoji' => '🇵🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pt.svg',
                'country_code' => 'pt'
            ),
            array(
                'name' => 'Punjabi (Gurmukhi)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Punjabi (Shahmukhi)',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg',
                'country_code' => 'pk'
            ),
            array(
                'name' => 'Quechua',
                'flag_emoji' => '🇵🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pe.svg',
                'country_code' => 'pe'
            ),
            array(
                'name' => 'Qʼeqchiʼ',
                'flag_emoji' => '🇬🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gt.svg',
                'country_code' => 'gt'
            ),
            array(
                'name' => 'Romani',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'rom'
            ),
            array(
                'name' => 'Romanian',
                'flag_emoji' => '🇷🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ro.svg',
                'country_code' => 'ro'
            ),
            array(
                'name' => 'Rundi',
                'flag_emoji' => '🇧🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bi.svg',
                'country_code' => 'bi'
            ),
            array(
                'name' => 'Sami (North)',
                'flag_emoji' => '🇳🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/no.svg',
                'country_code' => 'no'
            ),
            array(
                'name' => 'Samoan',
                'flag_emoji' => '🇼🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ws.svg',
                'country_code' => 'ws'
            ),
            array(
                'name' => 'Sango',
                'flag_emoji' => '🇨🇫',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cf.svg',
                'country_code' => 'cf'
            ),
            array(
                'name' => 'Sanskrit',
                'flag_emoji' => '🇳🇵',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Santali (Latin)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Santali (Ol Chiki)',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Scots Gaelic',
                'flag_emoji' => '🏴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gb-sct.svg',
                'country_code' => 'gb-sct'
            ),
            array(
                'name' => 'Sepedi',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg',
                'country_code' => 'za'
            ),
            array(
                'name' => 'Serbian',
                'flag_emoji' => '🇷🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/rs.svg',
                'country_code' => 'rs'
            ),
            array(
                'name' => 'Sesotho',
                'flag_emoji' => '🇱🇸',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ls.svg',
                'country_code' => 'ls'
            ),
            array(
                'name' => 'Seychellois Creole',
                'flag_emoji' => '🇸🇨',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sc.svg',
                'country_code' => 'sc'
            ),
            array(
                'name' => 'Shan',
                'flag_emoji' => '🇲🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mm.svg',
                'country_code' => 'mm'
            ),
            array(
                'name' => 'Shona',
                'flag_emoji' => '🇿🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/zw.svg',
                'country_code' => 'zw'
            ),
            array(
                'name' => 'Sicilian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg',
                'country_code' => 'it'
            ),
            array(
                'name' => 'Silesian',
                'flag_emoji' => '🇵🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pl.svg',
                'country_code' => 'pl'
            ),
            array(
                'name' => 'Sindhi',
                'flag_emoji' => '🇵🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pk.svg',
                'country_code' => 'pk'
            ),
            array(
                'name' => 'Sinhala',
                'flag_emoji' => '🇱🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/lk.svg',
                'country_code' => 'lk'
            ),
            array(
                'name' => 'Slovak',
                'flag_emoji' => '🇸🇰',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sk.svg',
                'country_code' => 'sk'
            ),
            array(
                'name' => 'Slovenian',
                'flag_emoji' => '🇸🇮',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/si.svg',
                'country_code' => 'si'
            ),
            array(
                'name' => 'Somali',
                'flag_emoji' => '🇸🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/so.svg',
                'country_code' => 'so'
            ),
            array(
                'name' => 'Sundanese',
                'flag_emoji' => '🇮🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/id.svg',
                'country_code' => 'id'
            ),
            array(
                'name' => 'Susu',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'sus'
            ),
            array(
                'name' => 'Swahili',
                'flag_emoji' => '🇰🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ke.svg',
                'country_code' => 'ke'
            ),
            array(
                'name' => 'Swati',
                'flag_emoji' => '🇸🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sz.svg',
                'country_code' => 'sz'
            ),
            array(
                'name' => 'Swedish',
                'flag_emoji' => '🇸🇪',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/se.svg',
                'country_code' => 'se'
            ),
            array(
                'name' => 'Tahitian',
                'flag_emoji' => '🇵🇫',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pf.svg',
                'country_code' => 'pf'
            ),
            array(
                'name' => 'Tajik',
                'flag_emoji' => '🇹🇯',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tj.svg',
                'country_code' => 'tj'
            ),
            array(
                'name' => 'Tamazight',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'tzm'
            ),
            array(
                'name' => 'Tamazight (Tifinagh)',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'tzm'
            ),
            array(
                'name' => 'Tamil',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Tatar',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Telugu',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Tetum',
                'flag_emoji' => '🇹🇱',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tl.svg',
                'country_code' => 'tl'
            ),
            array(
                'name' => 'Thai',
                'flag_emoji' => '🇹🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/th.svg',
                'country_code' => 'th'
            ),
            array(
                'name' => 'Tibetan',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg',
                'country_code' => 'cn'
            ),
            array(
                'name' => 'Tigrinya',
                'flag_emoji' => '🇪🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/er.svg',
                'country_code' => 'er'
            ),
            array(
                'name' => 'Tiv',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg',
                'country_code' => 'ng'
            ),
            array(
                'name' => 'Tok Pisin',
                'flag_emoji' => '🇵🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/pg.svg',
                'country_code' => 'pg'
            ),
            array(
                'name' => 'Tongan',
                'flag_emoji' => '🇹🇴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/to.svg',
                'country_code' => 'to'
            ),
            array(
                'name' => 'Tshiluba',
                'flag_emoji' => '🇨🇩',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cd.svg',
                'country_code' => 'cd'
            ),
            array(
                'name' => 'Tsonga',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg',
                'country_code' => 'za'
            ),
            array(
                'name' => 'Tswana',
                'flag_emoji' => '🇧🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/bw.svg',
                'country_code' => 'bw'
            ),
            array(
                'name' => 'Tulu',
                'flag_emoji' => '🇮🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/in.svg',
                'country_code' => 'in'
            ),
            array(
                'name' => 'Tumbuka',
                'flag_emoji' => '🇲🇼',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mw.svg',
                'country_code' => 'mw'
            ),
            array(
                'name' => 'Turkish',
                'flag_emoji' => '🇹🇷',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tr.svg',
                'country_code' => 'tr'
            ),
            array(
                'name' => 'Turkmen',
                'flag_emoji' => '🇹🇲',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/tm.svg',
                'country_code' => 'tm'
            ),
            array(
                'name' => 'Tuvan',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Twi',
                'flag_emoji' => '🇬🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gh.svg',
                'country_code' => 'gh'
            ),
            array(
                'name' => 'Udmurt',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Ukrainian',
                'flag_emoji' => '🇺🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ua.svg',
                'country_code' => 'ua'
            ),
            array(
                'name' => 'Uyghur',
                'flag_emoji' => '🇨🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/cn.svg',
                'country_code' => 'cn'
            ),
            array(
                'name' => 'Uzbek',
                'flag_emoji' => '🇺🇿',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/uz.svg',
                'country_code' => 'uz'
            ),
            array(
                'name' => 'Venda',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg',
                'country_code' => 'za'
            ),
            array(
                'name' => 'Venetian',
                'flag_emoji' => '🇮🇹',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/it.svg',
                'country_code' => 'it'
            ),
            array(
                'name' => 'Vietnamese',
                'flag_emoji' => '🇻🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/vn.svg',
                'country_code' => 'vn'
            ),
            array(
                'name' => 'Waray',
                'flag_emoji' => '🇵🇭',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ph.svg',
                'country_code' => 'ph'
            ),
            array(
                'name' => 'Welsh',
                'flag_emoji' => '🏴',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/gb-wls.svg',
                'country_code' => 'gb-wls'
            ),
            array(
                'name' => 'Wolof',
                'flag_emoji' => '🇸🇳',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/sn.svg',
                'country_code' => 'sn'
            ),
            array(
                'name' => 'Xhosa',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg',
                'country_code' => 'za'
            ),
            array(
                'name' => 'Yakut',
                'flag_emoji' => '🇷🇺',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ru.svg',
                'country_code' => 'ru'
            ),
            array(
                'name' => 'Yiddish',
                'flag_emoji' => '🌍',
                'flag_image' => '',
                'country_code' => 'yi'
            ),
            array(
                'name' => 'Yoruba',
                'flag_emoji' => '🇳🇬',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/ng.svg',
                'country_code' => 'ng'
            ),
            array(
                'name' => 'Yucatec Maya',
                'flag_emoji' => '🇲🇽',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mx.svg',
                'country_code' => 'mx'
            ),
            array(
                'name' => 'Zapotec',
                'flag_emoji' => '🇲🇽',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/mx.svg',
                'country_code' => 'mx'
            ),
            array(
                'name' => 'Zulu',
                'flag_emoji' => '🇿🇦',
                'flag_image' => 'https://cdn.jsdelivr.net/npm/world-flags-sprite/images/za.svg',
                'country_code' => 'za'
            ),
        );

        foreach ($languages as $language){
            $create_language = Language::updateOrCreate([
                'name' => $language['name'],
            ],
            [
                'name' => $language['name'],
                'flag_emoji' => $language['flag_emoji'],
                'flag_image' => $language['flag_image'],
                'country_code' => $language['country_code']
            ]);
        }
    }
}
