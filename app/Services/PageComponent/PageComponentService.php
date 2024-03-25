<?php

declare(strict_types = 1);

namespace App\Services\PageComponent;

use App\ComponentBuilder\ComponentBuilder;
use App\ComponentBuilder\ComponentBuilderFactory;
use App\Enums\PageType;
use App\Exceptions\ClassNotFoundException;
use App\Models\PageComponent;
use App\Repositories\PageComponentRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class PageComponentService
{
    public function __construct(
        private readonly PageComponentRepository $pageComponentRepository
    ) {
    }

    public function updateOrCreate(array $data): PageComponent
    {
        $data['user_id'] = auth()->id();
        $pageComponent = $this->pageComponentRepository->updateOrCreate($data);

        return $pageComponent;
    }

    public function delete(PageComponent $pageComponent): bool
    {
        if (Gate::denies('delete', $pageComponent)) {
            throw  new AccessDeniedHttpException();
        }
        return $pageComponent->delete();
    }

    /**
     * @throws ClassNotFoundException
     */
    public function renderPage(PageType $pageType, $userId)
    {
        $renderedHtml = '';
        $pageComponents = $this->pageComponentRepository->getPageComponents($pageType, $userId);
        foreach ($pageComponents as $pageComponent) {
            $componentBuilder = $this->getComponentBuilder($pageComponent->component_type, $userId);
            $renderedHtml .= $componentBuilder->renderPage($pageComponent);
        }

        return $renderedHtml;
    }

    public function getPageComponents(PageType $pageType): Collection
    {
        return $this->pageComponentRepository->getPageComponents($pageType, auth()->id());
    }

    /**
     * @throws ClassNotFoundException
     */
    private function getComponentBuilder(string $componentType, int $userId): ComponentBuilder
    {
        return ComponentBuilderFactory::build($componentType, $userId);
    }
}
