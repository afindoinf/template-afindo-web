<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

class CacheHelper
{
    public static function refreshAksesCache()
    {
        $akses = new \App\Models\AksesLevel();
        $allAksesLevel = $akses->get_server_fitur();
        Cache::forever('all_akses', $allAksesLevel);
        return $allAksesLevel;
    }

    public static function getAksesCache()
    {
        try {
            return Cache::rememberForever('all_akses', function () {
                return self::refreshAksesCache();
            });
        } catch (\Exception $e) {
            //jika belum setting database, maka return null
            if (str_contains($e->getMessage(), "Base table or view not found") ||
                str_contains($e->getMessage(), "SQLSTATE[42S02]") ||
                str_contains($e->getMessage(), "Connection refused") ||
                str_contains($e->getMessage(), 'SQLSTATE[HY000] [2002]')) {
                echo "Database belum di setting";
            }
            return null;
            throw $e;
        }
    }
}
