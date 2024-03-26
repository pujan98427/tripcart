<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;

abstract class ComponentBuilder
{
    abstract public function renderPage(UserPageBlock $pageComponent);
}
