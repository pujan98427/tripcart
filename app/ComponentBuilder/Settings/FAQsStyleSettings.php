<?php

declare(strict_types = 1);

namespace App\ComponentBuilder\Settings;

class FAQsStyleSettings
{
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?string $description = null,
        public readonly ?array $faqs = null,
    ) {}

    public static function fromArray(?array $settings): self
    {
        return new self(
            title: $settings[0]->title ?? null,
            description: $settings[1]->description ?? null,
            faqs: $settings[2]->faqs ?? null,
        );
    }
}