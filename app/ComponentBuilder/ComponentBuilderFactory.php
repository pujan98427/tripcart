<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Exceptions\ClassNotFoundException;
use Illuminate\Support\Str;

class ComponentBuilderFactory
{
    public static function build(string $componentType, int $userId)
    {
        $componentBuilder = "App\ComponentBuilder\\" . Str::ucfirst(Str::camel($componentType));

        if (!class_exists($componentBuilder)) {
            throw new ClassNotFoundException(sprintf('Class not found for component builder %s', $componentBuilder));
        }

        return app($componentBuilder, ['userId' => $userId]);
    }
}
