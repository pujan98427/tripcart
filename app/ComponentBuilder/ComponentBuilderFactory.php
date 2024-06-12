<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ComponentBuilderFactory
{
    public static function build(string $componentType, int $userId)
    {
        $componentBuilder = "App\ComponentBuilder\\" . Str::ucfirst(Str::camel($componentType));

        if (!class_exists($componentBuilder)) {
//            throw new ClassNotFoundException(sprintf('Class not found for component builder %s', $componentBuilder));
            // Log::error(sprintf('Class not found for component builder %s', $componentBuilder));
            return null;
        }

        return app($componentBuilder, ['userId' => $userId]);
    }
}
