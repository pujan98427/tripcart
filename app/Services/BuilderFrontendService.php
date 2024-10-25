<?php

namespace App\Services;

use Illuminate\Support\Facades\App;
use Jenssegers\Agent\Facades\Agent;

class BuilderFrontendService
{
    public static function getThumbnail($layout_settings):string
    {
        $agent = Agent::isMobile();
        $thumbnail = null;
        if($layout_settings && $layout_settings[0] && $layout_settings[0]->value == "image"){
            if($agent){
                if($layout_settings && $layout_settings[0] && $layout_settings[0]->options && $layout_settings[0]->options->image && $layout_settings[0]->options->image->value && array_key_exists('mobile_thumbnail', $layout_settings[0]->options->image->value) && $layout_settings[0]->options->image->value->mobile_thumbnail){
                    $thumbnail = $layout_settings[0]->options->image->value->mobile_thumbnail;
                } else if($layout_settings && $layout_settings[0] && $layout_settings[0]->options && $layout_settings[0]->options->image && $layout_settings[0]->options->image->value && $layout_settings[0]->options->image->value->path){
                    $thumbnail = $layout_settings[0]->options->image->value->path;
                } else{
                    $thumbnail = "/images/static/hero_bg_mobile.jpg";
                }
            }else{
                $thumbnail = $layout_settings[0]->options->image->value->path ?? "/images/static/hero_bg.jpg";
            }
        }else if($layout_settings && $layout_settings[0] && $layout_settings[0]->value == "video"){
            if(!$layout_settings[0]->options->video->value){
                if($agent){
                    $thumbnail = "/images/static/hero_bg_mobile.jpg";
                }else{
                    $thumbnail = "/images/static/hero_bg.jpg";
                }
            }
        }
        $thumbnail = App::environment('local') ? asset($thumbnail) : secure_asset($thumbnail);

        return $thumbnail;
    }

    /*
     * Returns the image based on the environment
     */
    public static function getImageSrcBasedOnEnv($src): string
    {
        return App::environment('local') ? asset($src) : secure_asset($src);
    }

    /*
     * The gallery collection's first data is sent in $gallery
     * $userId is the agency's user id
     * It returns the featured image of post and page in blog listing, single post and single page
     */
    public static function getFeaturedImage($gallery, $userId): ?string
    {
        $featuredImage = null;
        if($gallery && $gallery->image){
            if($gallery->mobile_thumbnail && Agent::isMobile()){
                $featuredImage = self::getImageSrcBasedOnEnv($gallery->mobile_thumbnail);
            }else{
                $featuredImage = GalleryService::getFullImagePathWithUser($gallery->image, $userId);
            }
        }
        return $featuredImage;
    }
}
