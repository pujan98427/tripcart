<?php

namespace App\Services\Navigations;

use App\Models\Agency;
use Illuminate\Support\Collection;

class InjectNavigation
{
    /**
     * Provides the navigation menu.
     * @see 404.blade.php
     *
     * @return void
     */
    public function menus(): array | Collection
    {
        $domain = request()->route('account');

        $subdomain = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->where('domain', $domain)->first();

        if (!$subdomain) {
            return [];
        }

        return $subdomain->navigationMenuProvider();
    }
}
