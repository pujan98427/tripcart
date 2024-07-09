<?php

namespace App\Rules;

use App\Services\SeoService;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UniqueSlug implements Rule
{
    private $id;
    private $idColumn;
    private $table;

    public function __construct($table, $id, $idColumn)
    {
        $this->id       = $id;
        $this->idColumn = $idColumn;
        $this->table    = $table;
    }

    public function passes($attribute, $value)
    {
        if (in_array($value, app(SeoService::class)->reservedSlugs())) {
            return false;
        }

        $query = DB::table($this->table)
            ->where('slug', $value)
            ->where('agency_id', agency("id"));

        if ($this->id) {
            $query->where($this->idColumn, '!=', $this->id);
        }

        if ($query->exists()) {
            return false;
        }

        return true;
    }

    public function message()
    {
        return 'The :attribute has already been taken.';
    }
}