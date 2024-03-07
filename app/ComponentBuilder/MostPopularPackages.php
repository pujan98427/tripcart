<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use Illuminate\Support\Facades\Blade;

class MostPopularPackages extends ComponentBuilder
{
    public function renderPage(): string
    {
        return Blade::render('builder.most_popular_packages');
    }
}
