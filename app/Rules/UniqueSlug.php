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
    private $tables;

    public function __construct($table, $id, $idColumn, $tables = [])
    {
        $this->id       = $id;
        $this->idColumn = $idColumn;
        $this->table    = $table;
        $this->tables   = $tables;
    }

    public function passes($attribute, $value)
    {
        if (count($this->tables) == 0) {
            $this->tables = [$this->table, 'blog_pages', 'posts'];
        }
        if (in_array($value, app(SeoService::class)->reservedSlugs())) {
            return false;
        }

        foreach ($this->tables as $table) {
            $query = DB::table($table)
                ->where('slug', $value)
                ->where('agency_id', userAgency("id"));

            if ($this->id && $table == $this->table) {
                $query->where($this->idColumn, '!=', $this->id);
            }

            if ($query->exists()) {
                return false;
            }
        }

        return true;
    }

    public function message()
    {
        return 'The :attribute has already been taken.';
    }
}
