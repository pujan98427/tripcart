<?php

namespace App\Services\Cache;

use Illuminate\Support\Facades\Cache;

class PageBlockCacheService
{
    public static function clearCacheByPageBlock($pageBlock)
    {
        $user_block_mid_footer_cache_name = "user_block_mid_footer_".userAgency('id');
        $user_block_header_cache_name = "user_block_header_".userAgency('id');
        $user_block_footer_cache_name = "user_block_footer_".userAgency('id');
        $user_block_top_footer_cache_name = "user_block_top_footer_".userAgency('id');
        $user_block_live_header_cache_name = "user_block_live_header_".userAgency('id');
        $user_page_blocks_cache_name = "user_page_blocks_".userAgency('id');
        self::clearCacheByKey($user_block_mid_footer_cache_name);
        self::clearCacheByKey($user_block_header_cache_name);
        self::clearCacheByKey($user_block_footer_cache_name);
        self::clearCacheByKey($user_block_top_footer_cache_name);
        self::clearCacheByKey($user_block_live_header_cache_name);
        self::clearCacheByKey($user_page_blocks_cache_name);
    }

    public static function clearCacheByKey($key)
    {
        if (Cache::has($key)) {
            Cache::forget($key);
        }
    }
}
