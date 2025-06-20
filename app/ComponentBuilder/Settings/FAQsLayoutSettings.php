<?php

declare(strict_types = 1);

namespace App\ComponentBuilder\Settings;

class FAQsLayoutSettings
{
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?string $description = null,
        public readonly ?array $faqs = null,
    ) {}

    public static function fromArray(?array $settings): self
    {
        if (!$settings) {
            return new self();
        }

        return new self(
            title: collect($settings)->firstWhere('name', 'title')?->value ?? null,
            description: collect($settings)->firstWhere('name', 'description')?->value ?? null,
            faqs: collect($settings)->firstWhere('name', 'repeator')?->features ?? null,
        );
    }
}