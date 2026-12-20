<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Site
{
    public static function setting(string $key): string
    {
        static $all = null;
        $all ??= DB::table('settings')->pluck('v', 'k')->all();
        return (string) ($all[$key] ?? '');
    }

    public static function pic($file, string $class = 'ph', string $alt = ''): string
    {
        static $n = 0;
        $fallback = array_fill_keys(['desi','chicken','mutton','arabia','karahi','kebab','handi','fish','pasta','hero','soup'], true);
        $dir = public_path('uploads').'/';
        if ($file && preg_match('/\.svg$/i', $file)) {
            $jpg = preg_replace('/\.svg$/i', '.jpg', $file);
            if (is_file($dir.$jpg)) $file = $jpg;
        }
        $key = strtolower(pathinfo((string) $file, PATHINFO_FILENAME));
        if (!isset($fallback[$key])) {
            $keys = array_keys($fallback);
            $key = $keys[$n++ % count($keys)];
        }
        $src = asset('assets/img/food/'.$key.'.jpg');
        if (is_file($dir.$key.'.jpg')) $src = asset('uploads/'.$key.'.jpg');
        if ($file && is_file($dir.$file)) $src = asset('uploads/'.$file);
        $label = $alt ?: ucwords(str_replace(['-', '_'], ' ', $key));
        return '<img class="'.e($class).'" src="'.e($src).'" alt="'.e($label).'" loading="lazy">';
    }
}
