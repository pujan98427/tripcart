<?php

namespace App\Enums;

use App\Models\BlogPage;
use App\Models\Client\ClientUser;
use App\Models\Home;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;

enum PageSeoSettingType: string
{
    case TRIP = Trip::class;
    case DESTINATION = TripDestination::class;
    case ACTIVITY = TripActivity::class;
    case POST_CATEGORY = PostCategory::class;
    case POST = Post::class;
    case PAGE = BlogPage::class;
    case HOME = Home::class;
    case ACCOUNT = ClientUser::class;
}
