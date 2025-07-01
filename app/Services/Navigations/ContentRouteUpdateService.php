<?php

namespace App\Services\Navigations;

use App\Models\AgencyNavigation;
use App\Models\AgencyNavigationMenu;
use App\Services\Feature\BulkImportRedirectionService;
use Illuminate\Database\Eloquent\Model;

class ContentRouteUpdateService
{
    public static function handle(Model $model, array $validatedData, string|null $initialSlug = null, string|null $seoType = null): void
    {
        if (
            !$model->initial_factory &&
            (
                $model->slug !== $validatedData['slug'] ||
                $model->name !== $validatedData['name']
            )
        ) {
            self::handleSlugRedirection($model, $validatedData['slug'], $seoType);
            self::updateNavigationMenus($model, $validatedData['slug'], $validatedData['name'], $initialSlug);
        }
    }

    protected static function handleSlugRedirection(Model $model, string $newSlug, string|null $seoType): void
    {
        if ($model->slug !== $newSlug) {
            $seo = userAgency()->seo;
            BulkImportRedirectionService::addNewRediretcion($model->slug, $newSlug, $seo->$seoType);
        }
    }

    protected static function updateNavigationMenus(Model $model, string $newSlug, string $newName, string|null $initialSlug = null): void
    {
        $menuIds = AgencyNavigation::whereAgencyId(userAgency('id'))->pluck('id');

        $menus = AgencyNavigationMenu::whereIn('agency_navigation_id', $menuIds)
            ->where('initial_slug', 'like', "%{$model->slug}%")
            ->get();

        $menuInitialSlug = $initialSlug ? ("/{$initialSlug}/" . $newSlug) : "/{$newSlug}";

        foreach ($menus as $menu) {
            $menu->update([
                'initial_slug' => $menuInitialSlug,
                'name' => $newName,
            ]);
        }
    }
}
