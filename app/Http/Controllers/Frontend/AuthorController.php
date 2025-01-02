<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Models\Translation;
use App\Models\User;
use App\Services\GalleryService;
use App\Services\Redis\Client\RedisService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class AuthorController extends Controller
{
    use AgencyHomePage;
    protected $redisService;

    public function __construct()
    {
        $this->redisService = new RedisService();
    }

    public function index(Request $request): View|RedirectResponse
    {
        $username = $request->route('username');
        $author = User::whereSlug($username)->orWhere("id", $username)->first();

        if (!$author) {
            abort(404);
        }
        $agency = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->filterByDomain()->first();
        $navigations = $agency->navigationMenuProvider();
        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage($agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $translations = $this->redisService->get('translations');
        if (empty($agencyTranslations)) {
            $agencyTranslations = [];
            if ($agency = agency()) {
                    $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
                        $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
                    }])->get();
                    $agencyTranslations = $translations->mapWithKeys(function ($translation) {
                        // Check if agencyTranslations exists and has a translated_value
                        $translatedValue = optional($translation->agencyTranslations->first())->translated_value;
                        // Use translated_value if present, otherwise fallback to the keyword
                        return [$translation->keywords => $translatedValue ?? $translation->keywords];
                    })->toArray();
            }
            //check if agencyTranslation is empty array or not
            if (empty($agencyTranslations)) {
                $agencyTranslations = Translation::pluck('english','keywords')->toArray();
            }
            $this->redisService->set('translations', $agencyTranslations);
            $translations = $this->redisService->get('translations');
        }
        $breadcrumbs = [
            [
                'url'   => $home_page_url,
                'label' => $seo->homepage_label ?: 'Home',
            ],
            [
                'url'   => route("agency.blog"),
                'label' => $translations['Blog'] ?? 'Blog',
            ],
            [
                'url'   => "#",
                'label' => $author->full_name ?? $author->slug,
            ],
        ];
        $paginated_posts = Post::with(["galleries", "postCategories:id,parent_id,title,slug"])
            ->where("author_id", $author->id)
            ->where('agency_id', $agency->id)
            ->orderBy('created_at', 'desc')
            ->paginate(config('travel-sass.search_per_page'));
        $posts = collect($paginated_posts->items())->map(function ($post) use ($agency) {
            $description = json_decode($post->description, true);
            $post->blocks = is_array($description) ? ($description["blocks"] ?? []) : [];
            //            remove html tags and get first 55 characters for short description
            $post->short_description =  strip_tags(substr(collect($post->blocks)->where("type", "paragraph")->first()["data"]["text"] ?? "", 0, 120)) ;
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullStorageImagePath($post->galleries->first()->full_path) : null;

            return $post;
        });

        return view('livewire.author_posts', compact('navigations', 'breadcrumb_settings', 'breadcrumbs', 'author', 'posts', 'paginated_posts'));
    }
}
