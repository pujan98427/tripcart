<?php

namespace App\Http\Controllers;

use App\Models\BlogPage;
use App\Models\CustomTripInfo;
use App\Models\Faq;
use App\Models\Galleryable;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\TripIncludeExclude;
use App\Models\TripItinerary;
use App\Models\TripMap;
use App\Models\TripMeal;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DOMDocument;
use Exception;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportController extends Controller
{
    const DEFAULT_IMAGE = '/images/imagePlaceholder.svg';

    public function fetchTourData(Request $request)
    {
        ini_set('max_execution_time', 300);
        try {
            $allPosts = [];
            $url = $request->websiteUrl;
            if (empty($url)) {
                return ApiResponse::error([], 'URL is required.');
            }
            $response = Http::get($url);
            $allPosts = $response->json();
            return ApiResponse::success($allPosts);
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function fetchPostPageData(Request $request)
    {
        ini_set('max_execution_time', 300);
        try {
            $url = $request->websiteUrl;
            if (empty($url)) {
                return ApiResponse::error([], 'URL is required.');
            }
            $response = Http::get($url);

            $data = $response->json();
            return ApiResponse::success($data);
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function importPosts(Request $request)
    {
        ini_set('max_execution_time', 300);

        $request->validate([
            'posts' => 'required|array',
            'posts.*.title' => 'required|string',
        ], [
            'posts.*.title.required' => 'Format mismatch: title is required for each post.',
        ]);

        DB::beginTransaction();
        try {
            $agencyId = userAgency('id');
            $authUserId = auth()->id();
            $posts = $request->posts;

            if (empty($posts)) {
                return ApiResponse::error([], 'No posts to import.');
            }

            // Fetch existing slugs in bulk to minimize queries
            $existingSlugs = Post::where('agency_id', $agencyId)
                ->whereIn('slug', array_map(fn($post) => $post['slug'] ?? Str::slug($post['title']), $posts))
                ->pluck('slug')
                ->toArray();

            $postData = [];
            $seoData = [];
            $postCategories = [];
            $coverImages = [];

            foreach ($posts as $post) {
                $title = $post['title'];
                $slug = $post['slug'] ?? Str::slug($title);

                if (in_array($slug, $existingSlugs)) {
                    continue; // Skip if post already exists
                }

                $description = json_encode($this->parseEditorJSBlocks($post['content'], 'list'));
                $excerpt = data_get($post, 'excerpt', '');
                $seoTitle = data_get($post, 'meta_title', $title);
                $seoDescription = data_get($post, 'meta_description', $excerpt);

                // Prepare post data for batch insert
                $postData[] = [
                    'title' => $title,
                    'slug' => $slug,
                    'user_id' => $authUserId,
                    'agency_id' => $agencyId,
                    'author_id' => $authUserId,
                    'description' => $description,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Prepare SEO meta data
                $seoData[$slug] = [
                    'title' => $seoTitle,
                    'description' => $seoDescription,
                ];

                // Process categories
                $postCategories[$slug] = $this->processCategories(data_get($post, 'category_titles', []), $agencyId, $authUserId);

                // Process cover image
                if ($mediaUrl = data_get($post, 'featured_image_url')) {
                    $coverImages[$slug] = $this->parseCoverImage($mediaUrl);
                }
            }

            // Insert posts in bulk and retrieve inserted IDs
            if (!empty($postData)) {
                Post::insert($postData);
                $insertedPosts = Post::where('agency_id', $agencyId)
                    ->whereIn('slug', array_column($postData, 'slug'))
                    ->get()
                    ->keyBy('slug');

                // Attach SEO meta & categories
                foreach ($insertedPosts as $slug => $post) {
                    $post->seoSetting()->create($seoData[$slug]);

                    if (!empty($postCategories[$slug])) {
                        $post->postCategories()->sync($postCategories[$slug]);
                    }

                    if (isset($coverImages[$slug])) {
                        $this->attachGalleryImage($post, $coverImages[$slug], Post::class);
                    }
                }
            }
            DB::commit();
            return ApiResponse::success([], 'Posts imported successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], 'Import failed' . 'On Line: ' . $e->getLine() . ' ' . $e->getMessage());
        }
    }

    /**
     * Process categories and return their IDs.
     */
    private function processCategories(array $categoryTitles, $agencyId, $authUserId)
    {
        if (empty($categoryTitles)) {
            return [];
        }

        $slugs = array_map(fn($title) => Str::slug($title), $categoryTitles);
        $existingCategories = PostCategory::where('agency_id', $agencyId)
            ->whereIn('slug', $slugs)
            ->pluck('id', 'slug')
            ->toArray();

        $categories = [];
        foreach ($categoryTitles as $title) {
            $slug = Str::slug($title);
            if (isset($existingCategories[$slug])) {
                $categories[] = $existingCategories[$slug];
            } else {
                $category = PostCategory::create([
                    'slug' => $slug,
                    'title' => $title,
                    'agency_id' => $agencyId,
                    'user_id' => $authUserId,
                ]);
                $categories[] = $category->id;
            }
        }

        return $categories;
    }

    public function importPages(Request $request)
    {
        ini_set('max_execution_time', 300);
        $request->validate([
            'pages' => 'required|array',
            'pages.*.title' => 'required|string',
        ], [
            'pages.*.title.required' => 'Format mismatch: title is required for each post.',
        ]);

        DB::beginTransaction();
        try {
            $agencyId = userAgency('id');
            $data = $request->pages;

            if ($data) {
                foreach ($data as $key => $page) {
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
                    $description = $this->parseEditorJSBlocks(data_get($page, 'content'), 'list');

                    $pageData = new BlogPage();
                    $pageData->title = $title;
                    $pageData->slug = $slug;
                    $pageData->user_id = auth()->id();
                    $pageData->agency_id = userAgency('id');
                    $pageData->author_id = auth()->id();
                    $pageData->description = json_encode($description);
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
            DB::commit();
            return ApiResponse::success([], 'Success');
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function importTrips(Request $request)
    {
        ini_set('max_execution_time', 300);
        $request->validate([
            'trips' => 'required|array',
            'trips.*.title' => 'required|string',
        ], [
            'trips.*.title.required' => 'Format mismatch: title is required for each post.',
        ]);

        DB::beginTransaction();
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

                    $meta = data_get($trip, 'meta', []);
                    $descriptionData = data_get($meta, 'overview.overview_content', null);
                    $tripHighlightTitle = data_get($meta, 'highlights.highlights_title', null);

                    /**
                     * Adding trip highlights to the description
                     */
                    !blank($tripHighlightTitle) ? $descriptionData .= '<h2>' . $tripHighlightTitle . '</h2>' : "";
                    $tripHighlight = data_get($meta, 'highlights.highlights_content', null);
                    $highlights = [];
                    if (!blank($tripHighlight)) {
                        foreach ($tripHighlight as $highlight) {
                            $highlights[] = [
                                "content" => $highlight,
                                "items" => []
                            ];
                        }
                        $highlightData = [
                            "id" => Str::uuid()->toString(),
                            "type" => "nestedList",
                            "data" => [
                                "style" => "unordered",
                                "items" => $highlights
                            ]
                        ];
                    }
                    $description = $this->parseEditorJSBlocks($descriptionData);
                    if (!blank($highlights)) {
                        $description['blocks'] = array_merge(
                            $description['blocks'],
                            [$highlightData]
                        );
                    }

                    $ageRange = data_get($meta, 'age_range', [10, 70]);
                    $excerpt = data_get($trip, 'excerpt', '');

                    /**
                     * Importing general trip data
                     */
                    $tripData = new Trip();
                    $tripData->name = $title;
                    $tripData->slug = $slug;
                    $tripData->age_range = $ageRange;
                    $tripData->duration_value_day = data_get($meta, 'tour_duration.duration_value', 0);
                    $tripData->user_id = $authUserId;
                    $tripData->agency_id = $agencyId;
                    $tripData->is_published = 0;
                    $tripData->initial_factory = 0;
                    $tripData->excerpt = $excerpt;
                    $tripData->description = json_encode($description);
                    $tripData->save();

                    /**
                     * Attach cover image to the tour
                     */
                    $mediaUrls = data_get($trip, 'meta.gallery', []);
                    if (!blank($mediaUrls)) {
                        foreach ($mediaUrls as $mediaUrl) {
                            $galleryImage = $this->parseCoverImage($mediaUrl);
                            if ($galleryImage) {
                                $this->attachGalleryImage($tripData, $galleryImage, Trip::class);
                            }
                        }
                    }

                    /**
                     * Importing Pricing
                     */
                    $pricing = data_get($meta, 'prices', []);
                    if (!blank($pricing)) {
                        foreach ($pricing as $priceData) {
                            if (empty($priceData['label'] || $priceData['price'] == 0)) {
                                continue;
                            }
                            $price = null;
                            $crossedPrice = null;
                            $label = data_get($priceData, 'label', '');
                            $minPax = data_get($priceData, 'min_pax', 1);
                            $maxPax = data_get($priceData, 'max_pax', null);
                            if ($priceData['enable_sale_price']) {
                                $price = $priceData['sale_price'] ? $priceData['sale_price'] : null;
                                $crossedPrice = $priceData['price'] ? $priceData['price'] : null;
                            } else {
                                $price = $priceData['price'] ?? null;
                                $crossedPrice = null;
                            }
                            $priceCategory = TripPriceCategory::firstOrCreate(
                                ['label' => $label, 'agency_id' => $agencyId],
                                ['user_id' => $authUserId, 'slug' => Str::slug($label)]
                            );
                            $tripData->prices()->create([
                                'trip_id' => $tripData->id,
                                'selling_type' => 'per_person',
                                'selling_price' => $price,
                                'crossed_price' => $crossedPrice,
                                'trip_price_category_id' => $priceCategory->id,
                                'min_pax' => $minPax,
                                'max_pax' => $maxPax,
                            ]);
                        }
                    }

                    /**
                     * Import SEO Meta
                     */
                    $seoTitle = data_get($trip, 'meta_title', $title);
                    $seoDescription = data_get($trip, 'meta_description', $excerpt);
                    $tripData->seoSetting()->create([
                        'title' => $seoTitle,
                        'description' => $seoDescription,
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
                                ['name' => $title, 'user_id' => $authUserId],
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
                    $tripInfosData = data_get($meta, 'infos.infos', []);
                    if (!blank($tripInfosData)) {
                        foreach ($tripInfosData as $infoKey => $infoVal) {
                            $name = data_get($infoVal, 'title');
                            $slug = Str::slug($name);
                            $infoValue = data_get($infoVal, 'content');
                            $infoData = CustomTripInfo::firstOrCreate(
                                ['slug' => $slug, 'agency_id' => $agencyId],
                                ['name' => $name, 'user_id' => $authUserId]
                            );
                            $result = $infoData->tripinfo()->updateOrCreate([
                                'infoable_id' => $infoData->id,
                                'infoable_type' => CustomTripInfo::class,
                                'trip_id' => $tripData->id
                            ], [
                                'order' => $infoKey,
                                'value' => $infoValue
                            ]);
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
                            if (empty($faq['question']) || empty($faq['answer'])) {
                                continue;
                            }
                            $faqData = new Faq();
                            $faqData->title = $faq['question'];
                            $faqData->description = json_encode(
                                $this->parseEditorJSBlocks($faq['answer'], 'nestedList')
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
                        foreach ($itineraries as $key => $value) {
                            $title = data_get($value, 'title', "");
                            $slug = Str::slug(Str::limit($title, 200));
                            $description = data_get($value, 'description', [], "");
                            $originalSlug = $slug;
                            $accommodation = data_get($value, 'sleep_modes', "");
                            $meals = data_get($value, 'meals', "");
                            $counter = 1;

                            while (TripItinerary::where('slug', $slug)->exists()) {
                                $slug = $originalSlug . '-' . $counter;
                                $counter++;
                            }

                            $itineraryData = TripItinerary::firstOrNew(['slug' => $slug, 'trip_id' => $tripData->id]);

                            $itineraryData->day = $key + 1;
                            $itineraryData->title = $title;
                            $itineraryData->slug = $slug;
                            $itineraryData->description = json_encode(
                                $this->parseEditorJSBlocks($description, 'itineraryList')
                            );
                            $itineraryData->trip_id = $tripData->id;
                            $itineraryData->accommodation = $accommodation;
                            $itineraryData->save();

                            /**
                             * Importing itinerary images
                             */

                            $itineraryImages = data_get($value, 'image', []);
                            $selectedImageIds = [];
                            if (!blank($itineraryImages)) {
                                foreach ($itineraryImages as $image) {
                                    $galleryImage = $this->parseCoverImage($image);
                                    if ($galleryImage) {
                                        $selectedImageIds[] = $galleryImage->id;
                                    }
                                }
                            }
                            if (!empty($selectedImageIds && $itineraryData->id)) {
                                foreach ($selectedImageIds as $imageId) {
                                    GalleryService::updateOrCreateGalleryAssociations([
                                        'gallery_id' => $imageId,
                                        'galleryable_id' => $itineraryData->id,
                                        'galleryable_type' => TripItinerary::class
                                    ]);
                                }
                            }


                            /**
                             * Importing trip itinerary meals
                             */
                            $tripMeals = [];
                            if (!blank($meals)) {
                                foreach ($meals as $mealTitle) {
                                    $meal = TripMeal::where('name', ucfirst($mealTitle))->first();
                                    if ($meal) {
                                        $tripMeals[] = $meal->id;
                                    }
                                }
                                if ($tripMeals) {
                                    $itineraryData->meals()->attach($tripMeals);
                                }
                            }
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
                        $includeExcludeData->includes_list = json_encode(
                            [
                                "time" => time() + rand(1, 1000),
                                "blocks" => [
                                    [
                                        "id" => Str::uuid()->toString(),
                                        "type" => "unorderedList",
                                        "data" => [
                                            "style" => "ordered",
                                            "items" => $includes
                                        ]
                                    ]
                                ],
                                "version" => "2.31.0-rc.7"
                            ]
                        );
                    }
                    if (!blank($excludes)) {
                        $includeExcludeData->excludes_list = json_encode(
                            [
                                "time" => time() + rand(1, 1000),
                                "blocks" => [
                                    [
                                        "id" => Str::uuid()->toString(),
                                        "type" => "unorderedList",
                                        "data" => [
                                            "style" => "ordered",
                                            "items" => $excludes
                                        ]
                                    ]
                                ],
                                "version" => "2.31.0-rc.7"
                            ]
                        );
                    }

                    $includeExcludeData->save();

                    /**
                     * Importing trip maps
                     */
                    $map = data_get($meta, 'map', []);
                    $sectionTitle = data_get($map, 'section_title', '');
                    $mapImage = data_get($map, 'map_image', '');
                    $iframe = data_get($map, 'iframe', '');
                    $mapType = (!blank($iframe)) ? 'iframe' : 'image';

                    $map = $tripData->map()->updateOrCreate(['trip_id' => $tripData->id], [
                        'title' => $sectionTitle,
                        'iframe' => $iframe,
                        'map_type' => $mapType,
                    ]);

                    if ($mapImage) {
                        $image = $this->parseCoverImage($mapImage);
                        GalleryService::removeAllGalleryAssociations($map->id, TripMap::class);
                        if ($image) {
                            GalleryService::updateOrCreateGalleryAssociations([
                                'gallery_id' => $image->id,
                                'galleryable_id' => $map->id,
                                'galleryable_type' => TripMap::class
                            ]);
                        }
                    }
                    // $mapData = TripMap::firstOrNew(['trip_id' => $tripData->id]);
                    // $mapData->title = $sectionTitle;
                    // $mapData->iframe = $iframe;
                    // $mapData->map_type = $mapType;
                    // $mapData->save();
                }
            }
            DB::commit();
            return ApiResponse::success([], 'Success');
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile());
        }
    }

    private function parseEditorJSBlocksOld($htmlContent)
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
    private function parseEditorJSBlocks($htmlContent, $listType = 'nestedList')
    {
        // dd($htmlContent);
        if (empty($htmlContent)) {
            return ['time' => time(), 'blocks' => [], 'version' => '2.27.0'];
        }

        $document = new DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?>' . $htmlContent);
        libxml_clear_errors();

        // Extract body content
        $body = $document->getElementsByTagName('body')->item(0);
        if (!$body || !$body->hasChildNodes()) {
            return ['time' => time(), 'blocks' => [], "version" => "2.31.0-rc.7"];
        }

        return [
            "time" => time() + rand(1, 1000),
            'blocks' => $this->parseNodes($body->childNodes, $listType),
            "version" => "2.31.0-rc.7"
        ];
    }


    private function parseContentWithLinks($node)
    {
        $content = '';

        foreach ($node->childNodes as $child) {
            switch ($child->nodeName) {
                case 'a':
                    $nextSibling = $child->nextSibling;
                    $trailingSpace = ($nextSibling && $nextSibling->textContent && substr(trim($nextSibling->textContent), 0, 1) === '.') ? '' : ' ';
                    $content .= ' <a href="' . $child->getAttribute('href') . '">' . trim($child->textContent) . '</a>' . $trailingSpace;
                    break;
                case 'b':
                case 'strong':
                    $nextSibling = $child->nextSibling;
                    $trailingSpace = ($nextSibling && $nextSibling->textContent && substr(trim($nextSibling->textContent), 0, 1) === '.') ? '' : ' ';
                    $content .= ' <strong>' . $this->parseContentWithLinks($child) . '</strong>' . $trailingSpace;
                    break;
                case 'i':
                case 'em':
                    $nextSibling = $child->nextSibling;
                    $trailingSpace = ($nextSibling && $nextSibling->textContent && substr(trim($nextSibling->textContent), 0, 1) === '.') ? '' : ' ';
                    $content .= ' <em>' . $this->parseContentWithLinks($child) . '</em>' . $trailingSpace;
                    break;
                case 'u':
                    $nextSibling = $child->nextSibling;
                    $trailingSpace = ($nextSibling && $nextSibling->textContent && substr(trim($nextSibling->textContent), 0, 1) === '.') ? '' : ' ';
                    $content .= ' <u>' . $this->parseContentWithLinks($child) . '</u>' . $trailingSpace;
                    break;
                case '#text':
                    $content .= trim($child->textContent);
                    break;
                default:
                    if ($child->hasChildNodes()) {
                        $content .= $this->parseContentWithLinks($child);
                    } else {
                        $content .= trim($child->textContent);
                    }
                    break;
            }
        }

        return $content;
    }

    private function parseNodes($nodes, $listType = 'nestedList')
    {
        try {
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
                                'id' => Str::random(10),
                                'type' => 'header',
                                'data' => [
                                    'text' => trim($this->parseContentWithLinks($node)),
                                    'level' => (int) substr($node->nodeName, 1),
                                ],
                            ];
                            break;
                        case 'p':
                            $paragraphContent = '';
                            $paragraphContent = $this->parseContentWithLinks($node);
                            Log::alert('Paragraph Content: ' . $paragraphContent);
                            $blocks[] = [
                                'id' => Str::random(10),
                                'type' => 'paragraph',
                                'data' => ['text' => trim($paragraphContent)],
                            ];
                            break;
                        case 'blockquote':
                            $blocks[] = [
                                'id' => Str::random(10),
                                'type' => 'quote',
                                'data' => [
                                    'text' => trim($this->parseContentWithLinks($node)),
                                    'caption' => '',
                                    'alignment' => 'left'
                                ],
                            ];
                            break;
                        case 'ul':
                        case 'ol':
                            if ($listType == 'nestedList' || $listType == 'list') {
                                $parsedList = $this->parseList($node);
                                $blocks[] = [
                                    'id' => Str::random(10),
                                    'type' => $listType,
                                    'data' => [
                                        'style' => $node->nodeName === 'ul' ? 'unordered' : 'ordered',
                                        'items' => $parsedList,
                                    ],
                                ];
                            } else {
                                $listItems = [];
                                foreach ($node->childNodes as $li) {
                                    if ($li->nodeName === 'li') {
                                        $listItems[] = trim($this->parseContentWithLinks($li));
                                    }
                                }
                                $blocks[] = [
                                    'id' => Str::random(10),
                                    'type' => 'list',
                                    'data' => [
                                        'style' => $node->nodeName === 'ul' ? 'unordered' : 'ordered',
                                        'items' => $listItems,
                                    ],
                                ];
                            }
                            break;
                        case 'pre':
                            $blocks[] = [
                                'id' => Str::random(10),
                                'type' => 'RawTool',
                                'data' => ['html' => $node->textContent],
                            ];
                            break;
                        case 'table':
                            $rows = [];
                            foreach ($node->getElementsByTagName('tr') as $tr) {
                                $row = [];
                                foreach ($tr->childNodes as $cell) {
                                    if ($cell->nodeName === 'th' || $cell->nodeName === 'td') {
                                        $row[] = trim($this->parseContentWithLinks($cell));
                                    }
                                }
                                if (!empty($row)) {
                                    $rows[] = $row;
                                }
                            }
                            if (!empty($rows)) {
                                $blocks[] = [
                                    'id' => Str::random(10),
                                    'type' => 'table',
                                    'data' => ['content' => $rows],
                                ];
                            }
                            break;
                        case 'img':
                            $blocks[] = [
                                'id' => Str::random(10),
                                'type' => 'image',
                                'data' => [
                                    'url' => $this->get_image_url($node->getAttribute('src')),
                                    'caption' => $node->getAttribute('alt'),
                                    'withBorder' => false,
                                    'withBackground' => false,
                                    'stretched' => false,
                                ],
                            ];
                            break;
                        default:
                            // Recursively process child nodes
                            $blocks = array_merge($blocks, $this->parseNodes($node->childNodes));
                            break;
                    }
                } elseif ($node->nodeType === XML_TEXT_NODE) {
                    $text = trim($node->textContent);
                    if (!empty($text) && !preg_match('/\[.*?\]/', $text)) {
                        try {
                            // Log::alert('Text: ' . $text);
                            $document = new DOMDocument();
                            $p = $document->createElement('p');
                            $fragment = $document->createDocumentFragment();
                            if (@$fragment->appendXML($text)) {
                                $p->appendChild($fragment);
                                $blocks = array_merge($blocks, $this->parseNodes([$p]));
                            }
                            // Clean and validate the text
                            // $text = str_replace(["\r", '"'], '', $text);

                            // Check if text contains HTML
                            // if (strip_tags($text) !== $text) {
                            //     // If it contains HTML, use appendXML
                            // if (@$fragment->appendXML($text)) {
                            //     $p->appendChild($fragment);
                            //     $blocks = array_merge($blocks, $this->parseNodes([$p]));
                            // }
                            // } else {
                            //     // If it's plain text, create a text node
                            //     $textNode = $document->createTextNode($text);
                            //     $p->appendChild($textNode);
                            //     $pContent = $this->parseNodes([$p]);
                            //     if ($pContent) {
                            //         $blocks = array_merge($blocks, $pContent);
                            //     }
                            // }
                        } catch (\Exception $e) {
                            // Fallback: create a simple paragraph block with plain text
                            $blocks[] = [
                                'id' => Str::random(10),
                                'type' => 'paragraph',
                                'data' => ['text' => $text]
                            ];
                        }
                    }
                }
            }
            return $blocks;
        } catch (\Exception $e) {
            Log::alert('Error Message Apple: ' . $e->getMessage());
        }
    }

    private function parseList($ulElement)
    {
        $items = [];

        foreach ($ulElement->childNodes as $node) {
            if ($node->nodeName === 'li') {
                $content = trim($this->parseContentWithLinks($node));
                $subItems = [];

                foreach ($node->childNodes as $child) {
                    if ($child->nodeName === 'ol' || $child->nodeName === 'ul') {
                        $subItems = $this->parseList($child);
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
        try {
            $gallery = new Galleryable();
            $gallery->gallery_id = $featureMedia->id;
            $gallery->galleryable_id = $data->id;
            $gallery->galleryable_type = $type;
            $gallery->save();
        } catch (\Exception $e) {
            Log::alert('Error Message: ' . $e->getMessage() . ' ' . $e->getLine());
        }
    }
}
