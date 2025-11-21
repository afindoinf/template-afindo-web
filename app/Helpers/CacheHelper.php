<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

class CacheHelper
{
    public static function getAksesCacheFromDB()
    {
        $akses = new \App\Models\AksesLevel;
        $allAksesLevel = $akses->get_server_fitur();

        return $allAksesLevel;
    }

    public static function initCache()
    {
        try {
            Cache::rememberForever('all_akses', function () {
                return self::getAksesCacheFromDB();
            });
        } catch (\Exception $e) {
            // jika belum setting database, maka return null
            if (str_contains($e->getMessage(), 'Base table or view not found') ||
                str_contains($e->getMessage(), 'SQLSTATE[42S02]') ||
                str_contains($e->getMessage(), 'Connection refused') ||
                str_contains($e->getMessage(), 'SQLSTATE[HY000] [2002]')) {
                echo 'Database belum di setting';
            }

            return null;
        }
    }

    public static function getSystemCache($cacheName = null)
    {
        if ($cacheName) {
            return Cache::get($cacheName);
        }

        return [];
    }

    public static function clearSystemCache($cacheName = null)
    {
        if ($cacheName) {
            Cache::forget($cacheName);
        } else {
            Cache::flush();
        }
    }

    public static function getAksesCache()
    {
        $cache = self::getSystemCache('all_akses') ?? null;
        if ($cache) {
            return $cache;
        } else {
            self::initCache();

            return self::getSystemCache('all_akses');
        }
    }

    public static function clearAksesCache()
    {
        self::clearSystemCache('all_akses');
    }
}
