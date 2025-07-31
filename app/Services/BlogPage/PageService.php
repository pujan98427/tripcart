<?php

namespace App\Services\BlogPage;

use App\Models\BlogPage;

class PageService
{
    /**
     * Generate an array of breadcrumb items for the given BlogPage,
     * including each ancestor's title and the cumulative slug path.
     *
     * @param  BlogPage  $blogPage
     * @return array  Each breadcrumb contains 'name' (title) and 'slug' (full path)
     */
    public static function getBreadcrumbFromParents(BlogPage $blogPage): array
    {
        $breadcrumbs = [];
        $slugs = [];
        $pages = [];

        // Traverse up the parent chain and collect all ancestor pages
        while ($blogPage->parent) {
            $blogPage = BlogPage::find($blogPage->parent->id);
            array_unshift($pages, $blogPage); // Maintain order from root to leaf
        }

        // Build the breadcrumb trail with cumulative slugs and titles
        foreach ($pages as $page) {
            $slugs[] = $page->slug;
            $breadcrumbs[] = [
                'name' => $page->title,
                'slug' => implode('/', $slugs),
            ];
        }

        return $breadcrumbs;
    }

    /**
     * Retrieve an array of parent pages for the given BlogPage,
     * each with its title and slug, ordered from root to immediate parent.
     *
     * @param  BlogPage  $blogPage
     * @return array  Each item contains 'name' (title) and 'slug'
     */
    public static function getSlugFromParents(BlogPage $blogPage): array
    {
        $parentNameAndSlug = [];
        // Traverse up the parent hierarchy and collect each ancestor's title and slug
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
