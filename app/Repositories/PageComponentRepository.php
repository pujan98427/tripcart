<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PageType;
use App\Models\PageComponent;
use Illuminate\Database\Eloquent\Collection;

class PageComponentRepository
{
    public function updateOrCreate(array $data): PageComponent
    {
        /** @var PageComponent $pageComponent */
        $pageComponent = PageComponent::query()
            ->updateOrCreate(
                [
                    'user_id' => $data['user_id'],
                    'page_type' => $data['page_type'],
                    'component_type' => $data['component_type'],
                ],
                $data
            );

        return $pageComponent;
    }

    public function getByPageTypeAndOrder(array $data): PageComponent
    {
        /** @var PageComponent $pageComponent */
        $pageComponent = PageComponent::query()
            ->where(
                [
                    'user_id' => $data['user_id'],
                    'page_type' => $data['page_type'],
                    'order' => $data['order'],
                ]
            )
            ->first();

        return $pageComponent;
    }

    public function getPageComponents(PageType $pageType, $userId): Collection
    {
        return PageComponent::query()
            ->where([
                'page_type' => $pageType,
                'user_id' => $userId
            ])
            ->orderBy('order')
            ->get();
    }
}
