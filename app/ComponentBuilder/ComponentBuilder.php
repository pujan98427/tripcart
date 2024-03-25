<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\PageComponent;

abstract class ComponentBuilder
{
    abstract public function renderPage(PageComponent $pageComponent);
}
