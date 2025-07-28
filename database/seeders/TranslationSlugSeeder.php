<?php

namespace Database\Seeders;

use App\Models\Translation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TranslationSlugSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $translations = Translation::all();

        // Slugify function (lowercase, hyphen-separated)
        function generateSlug($string)
        {
            $slug = strtolower(trim($string));
            $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug); // Replace non-alphanumerics with hyphen
            $slug = preg_replace('/-+/', '-', $slug);           // Remove duplicate hyphens
            return trim($slug, '-');
        }

        $usedSlugs = [];
        $count = 0;

        foreach ($translations as $translation) {
            if (!isset($translation->keywords)) {
                if ($translation->slug !== null) {
                    $translation->slug = null;
                    $translation->save();
                    $count++;
                }
                continue;
            }

            $baseSlug = generateSlug($translation->keywords);
            $slug = $baseSlug;
            $counter = 1;

            // Ensure uniqueness
            while (in_array($slug, $usedSlugs)) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $usedSlugs[] = $slug;

            if ($translation->slug !== $slug) {
                $translation->slug = $slug;
                $translation->save();
                $count++;
            }
        }

        $this->command->info("Slugified translations using lowercase, hyphen-separated, unique slugs. $count translations updated.");
    }
}
