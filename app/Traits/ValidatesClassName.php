<?php

namespace App\Traits;

use Exception;

trait ValidatesClassName
{
    /**
     * @throws Exception
     */
    public function validateClassName(): void
    {
        $modelName = class_basename($this->model);
        $className = $modelName . 'CacheService';
        if (get_class($this) !== "App\\CacheService\\$className") {
            throw new Exception("Class name must be $className");
        }
    }
}
