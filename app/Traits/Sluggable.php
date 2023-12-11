<?php

namespace App\Traits;

use Illuminate\Support\{Str, Arr};

trait Sluggable
{
    /**
     * Create a unique slug
     *
     * @param string ...$args
     * @return string
     */
    public function getSlug(...$args): string
    {
        $table = $this->$table ?? $this->getTable();
        $column = $this->$slugColumn ?? 'slug';

        $slugString = Arr::join(Arr::map($args, fn ($a) => Str::lower(Str::replace(' ', '-', $a))), '-');

        $count = $this->where($column, $slugString)->count();
        if ($count) {
            $slugString .= Str::lower(Str::random(4));
        }

        return $slugString;
    }
}
