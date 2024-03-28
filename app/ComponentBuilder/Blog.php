<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;

class Blog extends ComponentBuilder
{
    public function __construct(private readonly int $userId)
    {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $pageToRender = $userPageBlock->blockLayout->identifier;

        return Blade::render('builder.' . $pageToRender);
    }
}
