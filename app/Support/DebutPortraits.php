<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

final class DebutPortraits
{
    public static function variantPath(string $path): string
    {
        return $path.'.album.webp';
    }

    /**
     * Generate a small immutable album image from a stored original.
     * No image processing is performed during guest requests.
     */
    public static function optimize(string $path, bool $largePortrait = false): bool
    {
        $disk = Storage::disk('local');
        $variant = self::variantPath($path);
        if ($disk->exists($variant)) return true;
        if (!function_exists('imagewebp') || !$disk->exists($path)) return false;

        $source = $disk->path($path);
        $info = @getimagesize($source);
        if (!$info || $info[0] < 1 || $info[1] < 1) return false;
        [$width,$height] = $info;
        // Bound decoded memory on shared hosting. The original remains usable.
        $pixels = $width * $height;
        // Only the one-at-a-time console optimizer may decode large originals.
        $largePortrait = $largePortrait && PHP_SAPI === 'cli';
        if (max($width,$height) <= 900 || $pixels > ($largePortrait ? 25000000 : 8000000)) return false;
        if ($pixels > 8000000) {
            $limit = ini_parse_quantity(ini_get('memory_limit'));
            if ($limit > 0 && memory_get_usage(true) + 7 * $pixels + 32000000 > $limit) return false;
        }
        $edge = $largePortrait ? 1440 : 900;
        $loader = match ($info['mime'] ?? '') {
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
            default => null,
        };
        if (!$loader || !function_exists($loader)) return false;
        $original = null;
        $scaled = null;
        $temp = null;
        try {
            $original = @$loader($source);
            if (!$original) return false;
            $scale = min(1, $edge / $width, $edge / $height);
            $scaled = imagecreatetruecolor(max(1,(int)round($width*$scale)),max(1,(int)round($height*$scale)));
            if (!$scaled) return false;
            imagealphablending($scaled,false);
            imagesavealpha($scaled,true);
            if (!imagecopyresampled($scaled,$original,0,0,0,0,imagesx($scaled),imagesy($scaled),$width,$height)) return false;
            $target = $disk->path($variant);
            $temp = tempnam(dirname($target),'.album-');
            if (!$temp) return false;
            if (!imagewebp($scaled,$temp,$largePortrait ? 84 : 77) || filesize($temp) < 1) return false;
            if (!rename($temp,$target)) return false;
            $temp = null;
            return true;
        } catch (\Throwable $error) {
            report($error);
            return false;
        } finally {
            if ($temp && is_file($temp)) @unlink($temp);
            unset($original,$scaled);
        }
    }
}
