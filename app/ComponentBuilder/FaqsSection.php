<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;
use App\ComponentBuilder\Settings\FAQsLayoutSettings;
use App\ComponentBuilder\Settings\FAQsStyleSettings;

class FaqsSection extends ComponentBuilder
{
    private FAQsLayoutSettings $layoutSettings;
    private FAQsStyleSettings $styleSettings;

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $settings = $userPageBlock->settings;
        $settings = json_decode((data_get($userPageBlock, 'settings', null)));
        $this->layoutSettings = FAQsLayoutSettings::fromArray($settings[0]?->layout_settings ?? null);
        $this->styleSettings = FAQsStyleSettings::fromArray($settings[1]?->style_settings ?? null);
        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        return Blade::render(
            'builder.' . $pageToRender,
            [
                'styleSettings' => $this->styleSettings,
                'layoutSettings' => $this->layoutSettings,
                'componentIndex' => $componentIndex,
            ]
        );
    }

    /**
     * Generate FAQ schemas in JSON-LD format for SEO
     * 
     * @return array
     */
    public function generateFaqSchemas(): array
    {
        $faqSchemas = [];
        
        if (!$this->layoutSettings || !$this->layoutSettings->faqs) {
            return $faqSchemas;
        }

        foreach ($this->layoutSettings->faqs as $faq) {
            $question = collect($faq)->firstWhere('name', 'question')?->value ?? null;
            $answerField = collect($faq)->firstWhere('type', 'editor_js');
            
            if ($question && $answerField && $answerField->value) {
                // Extract text from editor.js blocks
                $answer = $this->extractTextFromEditorJs($answerField->value);
                
                if ($answer) {
                    $faqSchemas[] = [
                        '@type' => 'Question',
                        'name' => $question,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $answer
                        ],
                    ];
                }
            }
        }

        return $faqSchemas;
    }

    /**
     * Extract plain text from editor.js data structure
     * 
     * @param mixed $editorData
     * @return string|null
     */
    private function extractTextFromEditorJs($editorData): ?string
    {
        if (!is_object($editorData) || !isset($editorData->blocks)) {
            return null;
        }

        $text = '';
        foreach ($editorData->blocks as $block) {
            if (isset($block->data->text)) {
                // Strip HTML tags and get plain text
                $text .= strip_tags($block->data->text) . ' ';
            }
        }

        return trim($text) ?: null;
    }
}