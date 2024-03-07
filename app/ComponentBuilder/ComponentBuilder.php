<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

abstract class ComponentBuilder
{
    public function __construct(protected int $userId)
    {
    }

    abstract public function renderPage();
}
