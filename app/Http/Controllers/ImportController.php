<?php

namespace App\Http\Controllers;

use App\Models\BlogPage;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Galleryable;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\TripIncludeExclude;
use App\Models\TripItinerary;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DOMDocument;

class ImportController extends Controller
{
    const DEFAULT_IMAGE = '/images/imagePlaceholder.svg';

    public function importPosts(Request $request)
    {
        $request->validate([
            'posts' => 'required|array',
            'posts.*.title' => 'required|string',
        ], [
            'posts.*.title.required' => 'Format mismatch: title is required for each post.',
        ]);

        try {
            $agencyId = userAgency('id');
            $authUserId = auth()->id();
            $data = $request->posts;

            if ($data) {
                foreach ($data as $post) {
                    $title = $post['title'];
                    $slug = $post['slug'] ?? Str::slug($title);

                    if (Post::where('agency_id', $agencyId)->where('slug', $slug)->exists()) {
                        continue;
                    }
                    /**
                     * Parse cover image from post and store it in gallery
                     * Attach the image to the post
                     */
                    $mediaUrl = data_get($post, 'featured_image_url');
                    $featureMedia = $this->parseCoverImage($mediaUrl);
                    $parsedBlocks = $this->parseEditorJSBlocks($post['content']);

                    $postData = new Post();
                    $postData->title = $title;
                    $postData->slug = $slug;
                    $postData->user_id = $authUserId;
                    $postData->agency_id = $agencyId;
                    $postData->author_id = $authUserId;
                    $postData->description = json_encode($parsedBlocks);
                    $postData->save();

                    /**
                     * SEO Meta
                     */
                    $postData->seoSetting()->create([
                        'title' => $post['meta_title'] ?? $title,
                        'description' => $post['meta_description'] ?? '',
                    ]);

                    /**
                     * Attach category
                     */
                    $categories = [];
                    $categoryTitles = data_get($post, 'category_titles', []);
                    if (!blank($categoryTitles)) {
                        foreach ($categoryTitles as $title) {
                            $slug = Str::slug($title);
                            $category = PostCategory::firstOrCreate(
                                ['slug' => $slug, 'agency_id' => userAgency('id')],
                                ['title' => $title, 'user_id' => $authUserId]
                            );
                            $categories[] = $category->id;
                        }
                        if ($categories) {
                            $postData->postCategories()->sync($categories);
                        }
                    }

                    /**
                     * Attach cover image to the post
                     */
                    if ($featureMedia) {
                        $this->attachGalleryImage($postData, $featureMedia, Post::class);
                    }
                }
            }
            return ApiResponse::success([], 'Success');
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function importPages(Request $request)
    {
        $request->validate([
            'pages' => 'required|array',
            'pages.*.title' => 'required|string',
        ], [
            'pages.*.title.required' => 'Format mismatch: title is required for each post.',
        ]);

        try {
            $agencyId = userAgency('id');
            $data = $request->pages;

            if ($data) {
                foreach ($data as $page) {

                    $title = $page['title'];
                    $slug = $page['slug'] ?? Str::slug($title);
                    if (BlogPage::where('agency_id', $agencyId)->where('slug', $slug)->exists()) {
                        continue;
                    }
                    /**
                     * Parse cover image from post and store it in gallery
                     * Attach the image to the post
                     */
                    $mediaUrl = data_get($page, 'featured_image_url');
                    $featureMedia = $this->parseCoverImage($mediaUrl);
                    $parsedBlocks = $this->parseEditorJSBlocks($page['content']);

                    $pageData = new BlogPage();
                    $pageData->title = $title;
                    $pageData->slug = $slug;
                    $pageData->user_id = auth()->id();
                    $pageData->agency_id = userAgency('id');
                    $pageData->author_id = auth()->id();
                    $pageData->description = json_encode($parsedBlocks);
                    $pageData->save();

                    /**
                     * SEO Meta
                     */
                    $pageData->seoSetting()->create([
                        'title' => $post['meta_title'] ?? $title,
                        'description' => $post['meta_description'] ?? '',
                    ]);

                    /**
                     * Attach cover image to the post
                     */
                    if ($featureMedia) {
                        $this->attachGalleryImage($pageData, $featureMedia, BlogPage::class);
                    }
                }
            }
            return ApiResponse::success([], 'Success');
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function importTrips(Request $request)
    {
        $request->validate([
            'trips' => 'required|array',
            'trips.*.title' => 'required|string',
        ], [
            'trips.*.title.required' => 'Format mismatch: title is required for each post.',
        ]);

        try {
            $agencyId = userAgency('id');
            $authUserId = auth()->id();
            $data = $request->trips;

            if ($data) {
                foreach ($data as $key => $trip) {
                    $title = $trip['title'];
                    $slug = $trip['slug'] ?? Str::slug($title);

                    if (Trip::where('agency_id', $agencyId)->where('slug', $slug)->exists()) {
                        continue;
                    }

                    $mediaUrl = data_get($trip, 'featured_image_url');
                    $featureMedia = $this->parseCoverImage($mediaUrl);
                    // $content = $this->parseEditorJSBlocks($trip['content']);
                    $content = $this->parseEditorJSBlocks(data_get($trip, 'meta.tour_description', []));
                    $meta = data_get($trip, 'meta', []);

                    /**
                     * Importing general trip data
                     */
                    $tripData = new Trip();
                    $tripData->name = $title;
                    $tripData->slug = $slug;
                    $tripData->age_range = [10, 70];
                    $tripData->duration_value_day = data_get($meta, 'tour_duration.duration_value_day', 0);
                    $tripData->user_id = $authUserId;
                    $tripData->agency_id = $agencyId;
                    $tripData->is_published = 0;
                    $tripData->initial_factory = 0;
                    $tripData->excerpt = $trip['excerpt'] ?? '';
                    $tripData->description = json_encode($content);
                    $tripData->save();

                    /**
                     * Attach cover image to the tour
                     */
                    if ($featureMedia) {
                        $this->attachGalleryImage($tripData, $featureMedia, Trip::class);
                    }

                    /**
                     * Import SEO Meta
                     */
                    $tripData->seoSetting()->create([
                        'title' => $trip['meta_title'] ?? $title,
                        'description' => $trip['meta_description'] ?? '',
                    ]);

                    /**
                     * Importing tour destinations
                     */
                    $destinations = [];
                    $destinationTitles = data_get($meta, 'destination', []);
                    if (!blank($destinationTitles)) {
                        foreach ($destinationTitles as $title) {
                            $slug = Str::slug($title);
                            $destination = TripDestination::firstOrCreate(
                                ['slug' => $slug, 'agency_id' => $agencyId],
                                ['name' => $title, 'user_id' => $authUserId]
                            );
                            $destinations[] = $destination->id;
                        }
                        if ($destinations) {
                            $tripData->destinations()->sync($destinations);
                        }
                    }

                    /**
                     * Importing Activities
                     */
                    $activities = [];
                    $activityTitles = data_get($meta, 'activities', []);
                    if (!blank($activityTitles)) {
                        foreach ($activityTitles as $title) {
                            $slug = Str::slug($title);
                            $activity = TripActivity::firstOrCreate(
                                ['slug' => $slug, 'agency_id' => $agencyId],
                                ['name' => $title, 'user_id' => $authUserId]
                            );
                            $activities[] = $activity->id;
                        }
                        if ($activities) {
                            $tripData->activities()->sync($activities);
                        }
                    }

                    /**
                     * Importing Trip Info
                     */
                    $tripInfos = [];
                    $tripInfosData = data_get($meta, 'tour_info', []);
                    if (!blank($tripInfosData)) {
                        foreach ($tripInfosData as $title) {
                            $slug = Str::slug($title);
                            $activity = TripActivity::firstOrCreate(
                                ['slug' => $slug, 'agency_id' => $agencyId],
                                ['name' => $title, 'user_id' => $authUserId]
                            );
                            $activities[] = $activity->id;
                        }
                        if ($activities) {
                            $tripData->activities()->sync($activities);
                        }
                    }

                    /**
                     * Importing FAQs
                     */
                    $faq = data_get($meta, 'faq', []);
                    $faqs = data_get($faq, 'faqs', []);
                    $tripData->faq_section_title = $faq['section_title'] ?? '';
                    $tripData->save();
                    if (!blank($faqs)) {
                        foreach ($faqs as $faq) {
                            $faqData = new Faq();
                            $faqData->title = $faq['question'];
                            $faqData->description = json_encode(
                                $this->parseEditorJSBlocks($faq['answer'])
                            );
                            $faqData->type = 'faq';
                            $faqData->agency_id = $agencyId;
                            $faqData->user_id = $authUserId;
                            $faqData->save();

                            $tripData->faqs()->create([
                                'trip_id' => $tripData->id,
                                'faqable_type' => Faq::class,
                                'faqable_id' => $faqData->id,
                            ]);
                        }
                    }

                    /**
                     * Importing itinerary
                     */
                    $itinerary = data_get($meta, 'itinerary', []);
                    $tripData->itinerary_title = $itinerary['itinerary_section_title'] ?? '';
                    $tripData->save();

                    $itineraries = data_get($itinerary, 'itineraries', []);
                    if (!blank($itineraries)) {
                        foreach ($itineraries as $key => $itinerary) {
                            $title = $itinerary['itinerary_title'] ?? "";
                            $slug = Str::slug($title);
                            $originalSlug = $slug;
                            $counter = 1;

                            while (TripItinerary::where('slug', $slug)->exists()) {
                                $slug = $originalSlug . '-' . $counter;
                                $counter++;
                            }

                            $itineraryData = TripItinerary::firstOrNew(['slug' => $slug, 'trip_id' => $tripData->id]);

                            $itineraryData->day = $itinerary['day'] ?? null;
                            $itineraryData->title = $title;
                            $itineraryData->slug = $slug;
                            $itineraryData->description = json_encode(
                                $this->parseEditorJSBlocks($itinerary['itinerary_description'])
                            );
                            $itineraryData->trip_id = $tripData->id;
                            $itineraryData->accommodation = $itinerary['accommodation'] ?? '';
                            $itineraryData->save();
                        }
                    }

                    /**
                     * Importing include/exclude
                     */
                    $includeExclude = data_get($meta, 'includes_excludes', []);

                    $includeExcludeData = TripIncludeExclude::firstOrNew(['trip_id' => $tripData->id]);
                    $includeExcludeData->includes_title = $includeExclude['includes_section_title'] ?? '';
                    $includeExcludeData->excludes_title = $includeExclude['excludes_section_title'] ?? '';

                    $includes = data_get($includeExclude, 'includes', []);
                    $excludes = data_get($includeExclude, 'excludes', []);

                    if (!blank($includes)) {
                        $includesArray = array_filter(array_map('trim', explode('.', $includes)));
                        $includeExcludeData->includes_list = json_encode(
                            [
                                "time" => time() + rand(1, 1000),
                                "blocks" => [
                                    [
                                        "id" => Str::uuid()->toString(),
                                        "type" => "unorderedList",
                                        "data" => [
                                            "style" => "ordered",
                                            "items" => $includesArray
                                        ]
                                    ]
                                ],
                                "version" => "2.31.0-rc.7"
                            ]
                        );
                    }

                    if (!blank($excludes)) {
                        $excludesArray = array_filter(array_map('trim', explode('.', $excludes)));
                        $includeExcludeData->excludes_list = json_encode(
                            [
                                "time" => time() + rand(1, 1000),
                                "blocks" => [
                                    [
                                        "id" => Str::uuid()->toString(),
                                        "type" => "unorderedList",
                                        "data" => [
                                            "style" => "ordered",
                                            "items" => $excludesArray
                                        ]
                                    ]
                                ],
                                "version" => "2.31.0-rc.7"
                            ]
                        );
                    }

                    $includeExcludeData->save();
                }
            }
            return ApiResponse::success([], 'Success');
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    private function parseEditorJSBlocks($htmlContent)
    {
        $document = new DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?>' . $htmlContent);
        libxml_clear_errors();

        $body = $document->getElementsByTagName('body')->item(0);
        if (!$body) {
            return ['time' => time(), 'blocks' => [], 'version' => '2.27.0'];
        }

        $blocks = $this->parseNodes($body->childNodes);

        return ['time' => time(), 'blocks' => $blocks, 'version' => '2.27.0'];
    }

    private function parseNodes($nodes)
    {
        $blocks = [];

        foreach ($nodes as $node) {
            if ($node->nodeType === XML_ELEMENT_NODE) {
                switch ($node->nodeName) {
                    case 'h1':
                    case 'h2':
                    case 'h3':
                    case 'h4':
                    case 'h5':
                    case 'h6':
                        $blocks[] = [
                            'type' => 'header',
                            'data' => [
                                'text' => trim($node->textContent),
                                'level' => (int) substr($node->nodeName, 1),
                            ],
                        ];
                        break;
                    case 'p':
                        $paragraphContent = '';
                        foreach ($node->childNodes as $child) {
                            if ($child->nodeName === 'a') {
                                $paragraphContent .= ' <a href="' . $child->getAttribute('href') . '">' . trim($child->textContent) . '</a>';
                            } else {
                                $paragraphContent .= trim($child->textContent);
                            }
                        }
                        $blocks[] = [
                            'type' => 'paragraph',
                            'data' => ['text' => $paragraphContent],
                        ];
                        break;
                    case 'blockquote':
                        $blocks[] = [
                            'type' => 'quote',
                            'data' => ['text' => trim($node->textContent)],
                        ];
                        break;
                    case 'ul':
                    case 'ol':
                        $parsedList = $this->parseList($node);
                        $blocks[] = [
                            'type' => 'list',
                            'data' => [
                                'style' => $node->nodeName === 'ul' ? 'unordered' : 'ordered',
                                'items' => $parsedList,
                            ],
                        ];
                        break;
                    case 'pre':
                        $blocks[] = [
                            'type' => 'RawTool',
                            'data' => ['html' => trim($node->textContent)],
                        ];
                        break;
                    case 'table':
                        $rows = [];
                        foreach ($node->getElementsByTagName('tr') as $tr) {
                            $row = [];
                            foreach ($tr->childNodes as $cell) {
                                if ($cell->nodeName === 'th' || $cell->nodeName === 'td') {
                                    $row[] = trim($cell->textContent);
                                }
                            }
                            if (!empty($row)) {
                                $rows[] = $row;
                            }
                        }
                        if (!empty($rows)) {
                            $blocks[] = [
                                'type' => 'table',
                                'data' => ['content' => $rows],
                            ];
                        }
                        break;
                    case 'img':
                        $blocks[] = [
                            'type' => 'image',
                            'data' => [
                                'url' => $this->get_image_url($node->getAttribute('src')),
                                'caption' => $node->getAttribute('alt'),
                                'withBorder' => false,
                                'withBackground' => false,
                                'stretched' => false,
                                'width' => $node->getAttribute('width') ?: '100%',
                                'height' => $node->getAttribute('height') ?: 'auto',
                            ],
                        ];
                        break;
                        // case 'a':
                        //     $blocks[] = [
                        //         'type' => 'linkTool',
                        //         'data' => [
                        //             'link' => $node->getAttribute('href'),
                        //             'meta' => [
                        //                 'title' => trim($node->textContent),
                        //             ],
                        //         ],
                        //     ];
                        //     break;
                    default:
                        // Recursively process child nodes
                        $blocks = array_merge($blocks, $this->parseNodes($node->childNodes));
                }
            }
        }
        return $blocks;
    }

    private function parseList($ulElement)
    {
        $items = [];

        foreach ($ulElement->childNodes as $node) {
            if ($node->nodeName === 'li') {

                $content = '';
                $subItems = [];

                foreach ($node->childNodes as $child) {
                    if ($child->nodeName === 'ol' || $child->nodeName === 'ul') {
                        // Recursively process nested <ul>
                        $subItems = $this->parseList($child);
                    } elseif ($child->nodeType === XML_TEXT_NODE) {
                        // Extract text content (trim to remove whitespace)
                        $content .= trim($child->nodeValue);
                    }
                }

                if (!empty($content)) {
                    $items[] = [
                        'content' => $content,
                        'items' => $subItems
                    ];
                }
            }
        }
        return $items;
    }

    private function get_image_url($url)
    {
        try {
            $image = GalleryService::storeUrlImages($url);
            $url = GalleryService::getFullImagePath($image->image);
            return $url;
        } catch (\Exception $e) {
            return asset(self::DEFAULT_IMAGE);
        }
    }

    private function parseCoverImage($mediaUrl)
    {
        try {
            $galleryImage = null;
            if ($mediaUrl) {
                $galleryImage = GalleryService::storeUrlImages($mediaUrl);
                return $galleryImage;
            }
        } catch (\Exception $e) {
            return false;
        }
    }

    private function attachGalleryImage($data, $featureMedia, $type)
    {
        $gallery = new Galleryable();
        $gallery->gallery_id = $featureMedia->id;
        $gallery->galleryable_id = $data->id;
        $gallery->galleryable_type = $type;
        $gallery->save();
    }
}
