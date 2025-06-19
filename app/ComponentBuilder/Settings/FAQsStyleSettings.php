<?php

declare(strict_types = 1);

namespace App\ComponentBuilder\Settings;

class FAQsStyleSettings
{
    public function __construct(
        public readonly string|int $questionFontSize = '20',
        public readonly string|int $answerFontSize = '18',
        public readonly string $animation = 'none',
        public readonly string $animationSpeed = 'slow',
        public readonly string $animationDelay = '0',
        public readonly string $cardAnimation = 'none',
        public readonly ?string $customCss = null
    ) {}

    public static function fromArray(?array $settings): self
    {
        if (!$settings) {
            return new self();
        }

        return new self(
            questionFontSize: collect($settings)->firstWhere('name', 'font_size')?->options?->title?->value ?? '20',
            answerFontSize: collect($settings)->firstWhere('name', 'font_size')?->options?->description?->value ?? '18',
            animation: collect($settings)->firstWhere('name', 'animation')?->value ?? 'none',
            animationSpeed: collect($settings)->firstWhere('name', 'animation_speed')?->value ?? 'slow',
            animationDelay: (string) floatval(collect($settings)->firstWhere('name', 'animation_delay')?->value ?? 0),
            cardAnimation: collect($settings)->firstWhere('name', 'card_animation')?->value ?? 'none',
            customCss: collect($settings)->firstWhere('name', 'custom_css')?->value ?? null,
        );
    }
}