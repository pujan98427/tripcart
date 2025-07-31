<?php

namespace App\Services\BlogPage;

use App\Models\BlogPage;


class PageService
{
    // Get the breadcrumb slugs with their page links
    public static function getBreadcrumbFromParents(BlogPage $blogPage): array
    {
        $breadcrumbs = [];
        $slugs = [];
        $pages = [];

        // Traverse and collect all parent pages
        while ($blogPage->parent) {
            $blogPage = BlogPage::find($blogPage->parent->id);
            array_unshift($pages, $blogPage); // preserve order from top to bottom
        }

        // Now build the full breadcrumb with correct slugs and titles
        foreach ($pages as $page) {
            $slugs[] = $page->slug;
            $breadcrumbs[] = [
                'name' => $page->title,
                'slug' => implode('/', $slugs),
            ];
        }

        return $breadcrumbs;
    }

    // Get the slugs with parent for full url
    public static function getSlugFromParents(BlogPage $blogPage): array
    {
        $parentNameAndSlug = [];
        // Traverse up the hierarchy
        while ($blogPage->parent) {
            $blogPage = BlogPage::find($blogPage->parent->id);
            $parentNameAndSlug[] = [
                'name' => $blogPage->title,
                'slug' => $blogPage->slug,
            ];
        }

        return array_reverse($parentNameAndSlug);
    }
}
