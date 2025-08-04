<?php

namespace App\Services\BlogPage;

use App\Models\BlogPage;

class PageService
{
    /**
     * Generate breadcrumb items with full path slugs.
     *
     * @param  BlogPage  $blogPage
     * @return array
     */
    public static function getBreadcrumbFromParents(BlogPage $blogPage): array
    {
        $breadcrumbs = [];
        $ancestorPages = self::getAncestors($blogPage);
        $slugs = [];

        foreach ($ancestorPages as $ancestor) {
            $slugs[] = $ancestor->slug;
            $breadcrumbs[] = [
                'name' => $ancestor->title,
                'slug' => implode('/', $slugs),
            ];
        }

        return $breadcrumbs;
    }

    /**
     * Get full parent slug path (e.g., "parent/grandparent").
     *
     * @param  BlogPage  $blogPage
     * @return string
     */
    public static function getSlugFromParents(BlogPage $blogPage): string
    {
        $slugs = self::getAncestors($blogPage)->pluck('slug')->implode('/');
        \Log::info("Slugs: $slugs");
        return $slugs;
    }

    /**
     * Return all ancestors of a BlogPage ordered from root to immediate parent.
     *
     * @param  BlogPage  $blogPage
     * @return \Illuminate\Support\Collection
     */
    public static function getAncestors(BlogPage $blogPage)
    {
        $ancestors = collect();
        $current = $blogPage;

        while ($current->parent_id) {
            $current = BlogPage::find($current->parent_id);
            if ($current) {
                $ancestors->prepend($current); // root to leaf order
            } else {
                break;
            }
        }

        return $ancestors;
    }

    /**
     * Recursively fetch all descendants (children, grandchildren, etc.)
     *
     * @param BlogPage $page
     * @return \Illuminate\Support\Collection
     */
    public static function getAllDescendants(BlogPage $page)
    {
        $descendants = collect();

        $children = BlogPage::where('parent_id', $page->id)->get();
        foreach ($children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge(self::getAllDescendants($child));
        }

        return $descendants;
    }
}
