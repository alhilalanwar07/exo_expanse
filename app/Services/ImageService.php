<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /** Longest side kept for stored photos (uploads and crops), so they stay sharp on HD phone screens. */
    public const PHOTO_MAX_DIMENSION = 2048;

    /** Longest side of the watermarked copy served to guests. */
    public const SERVED_MAX_DIMENSION = 1600;

    /**
     * Bump when the watermark look changes so cached copies are regenerated.
     * v2: fainter watermark (Dec 2026).
     */
    public const WATERMARK_VERSION = 2;

    /** Custom photobooth frames: transparent overlays, served without watermark. */
    public const FRAME_DIRECTORY = 'invitations/photobooth-frames';

    /** Pictures around the cover of a theme made in the Theme Builder: transparent as well. */
    public const THEME_FRAME_DIRECTORY = 'themes/frames';

    public static function isUnwatermarked(string $path): bool
    {
        return Str::startsWith($path, [self::FRAME_DIRECTORY.'/', self::THEME_FRAME_DIRECTORY.'/']);
    }

    /**
     * Read a frame image's size and whether it has see-through areas
     * (at least ~8% of a sample grid with alpha), so an opaque picture
     * can't be uploaded as a frame and hide the guest photo.
     *
     * @return array{width:int,height:int,transparent:bool}|null
     */
    public function inspectFrameImage(string $absolutePath): ?array
    {
        $image = @imagecreatefromstring((string) @file_get_contents($absolutePath));
        if (! $image) {
            return null;
        }

        $w = imagesx($image);
        $h = imagesy($image);
        $grid = 40;
        $clear = 0;
        for ($gy = 0; $gy < $grid; $gy++) {
            for ($gx = 0; $gx < $grid; $gx++) {
                $x = (int) min($w - 1, ($gx + 0.5) * $w / $grid);
                $y = (int) min($h - 1, ($gy + 0.5) * $h / $grid);
                $alpha = (imagecolorat($image, $x, $y) >> 24) & 0x7F;
                if ($alpha >= 64) {
                    $clear++;
                }
            }
        }
        imagedestroy($image);

        return ['width' => $w, 'height' => $h, 'transparent' => $clear >= $grid * $grid * 0.08];
    }

    /**
     * Encode a storage path into an opaque URL token.
     */
    public static function encodePath(string $path): string
    {
        $key = config('app.key');
        $data = base64_encode($path);
        $hmac = hash_hmac('sha256', $data, $key);

        return rtrim(strtr(base64_encode($hmac.':'.$data), '+/', '-_'), '=');
    }

    /**
     * Decode a URL token back to a storage path. Returns null if invalid.
     */
    public static function decodePath(string $token): ?string
    {
        $key = config('app.key');
        $decoded = base64_decode(strtr($token, '-_', '+/'));

        if (! $decoded || ! str_contains($decoded, ':')) {
            return null;
        }

        [$hmac, $data] = explode(':', $decoded, 2);
        $expected = hash_hmac('sha256', $data, $key);

        if (! hash_equals($expected, $hmac)) {
            return null;
        }

        $path = base64_decode($data);

        return $path ?: null;
    }

    /**
     * Generate a protected URL for a storage path.
     */
    public static function url(string $path): string
    {
        if (empty($path)) {
            return '';
        }

        $token = static::encodePath($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a', 'aac', 'webm'], true)) {
            return route('image.media', ['token' => $token, 'ext' => $ext]);
        }

        return route('image.show', ['token' => $token]);
    }

    /**
     * Generate a public JPEG Open Graph URL (WhatsApp/social preview compatible).
     */
    public static function ogUrl(string $path): string
    {
        if (empty($path)) {
            return '';
        }

        return route('image.og', ['token' => static::encodePath($path)]);
    }

    /**
     * Generate or retrieve a compact cached JPEG (<280 KB) for social/WhatsApp Open Graph previews.
     */
    public function getOgJpegCachePath(string $relativePath, string $absolutePath): ?string
    {
        $cacheDir = storage_path('framework/cache/og_images');
        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }

        $cachePath = $cacheDir.DIRECTORY_SEPARATOR.sha1($relativePath).'.jpg';
        $sourceMtime = @filemtime($absolutePath) ?: 0;

        if (is_file($cachePath) && (@filemtime($cachePath) ?: 0) >= $sourceMtime && (@filesize($cachePath) ?: 0) > 0) {
            return $cachePath;
        }

        $image = $this->decodeGdImage($absolutePath);
        if (! $image) {
            return null;
        }

        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }
        imagealphablending($image, true);
        imagesavealpha($image, true);

        $image = $this->resizeIfNeeded($image, 1200);
        $w = imagesx($image);
        $h = imagesy($image);

        // Composite onto white background so transparent PNG/WebP never turns black in JPEG
        $canvas = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, $w, $h, $white);
        imagecopy($canvas, $image, 0, 0, 0, 0, $w, $h);
        imagedestroy($image);

        imageinterlace($canvas, true);

        $tmpPath = $cachePath.'.'.bin2hex(random_bytes(6)).'.tmp';
        $maxBytes = 286720; // Keep safely below WhatsApp's 300 KB image preview cap

        foreach ([82, 72, 62, 52] as $q) {
            imagejpeg($canvas, $tmpPath, $q);
            clearstatcache(true, $tmpPath);
            if ((@filesize($tmpPath) ?: PHP_INT_MAX) <= $maxBytes) {
                break;
            }
        }

        clearstatcache(true, $tmpPath);
        if ((@filesize($tmpPath) ?: PHP_INT_MAX) > $maxBytes) {
            $canvas = $this->resizeIfNeeded($canvas, 800);
            imageinterlace($canvas, true);
            foreach ([72, 60] as $q) {
                imagejpeg($canvas, $tmpPath, $q);
                clearstatcache(true, $tmpPath);
                if ((@filesize($tmpPath) ?: PHP_INT_MAX) <= $maxBytes) {
                    break;
                }
            }
        }

        imagedestroy($canvas);

        if (is_file($tmpPath) && (@filesize($tmpPath) ?: 0) > 0) {
            if (@rename($tmpPath, $cachePath)) {
                return $cachePath;
            }
            if (@copy($tmpPath, $cachePath)) {
                @unlink($tmpPath);

                return $cachePath;
            }
            @unlink($tmpPath);
        }

        return is_file($cachePath) ? $cachePath : null;
    }

    /**
     * Resolve Open Graph image URL and dimensions with safe JPEG fallbacks.
     *
     * @return array{url: string, type: ?string, width: ?int, height: ?int}
     */
    public function resolveOgImageMetadata(?string $storagePath, ?string $fallbackPublicPath = null): array
    {
        $rawStorage = trim((string) $storagePath);
        if ($rawStorage !== '') {
            if (str_starts_with($rawStorage, 'http://') || str_starts_with($rawStorage, 'https://')) {
                if (preg_match('#^https?://[^/]+/storage/(.+)$#i', $rawStorage, $m)) {
                    $rawStorage = $m[1];
                } else {
                    return ['url' => $rawStorage, 'type' => null, 'width' => null, 'height' => null];
                }
            }

            $normalized = preg_replace('#^/?storage/#', '', ltrim($rawStorage, '/'));

            // A photo whose file is gone gives way to the picture of the theme
            if ($normalized !== '' && Storage::disk('public')->exists($normalized)) {
                return $this->ogJpegMetadata($normalized);
            }
        }

        $rawFallback = trim((string) $fallbackPublicPath);
        if ($rawFallback !== '') {
            if (str_starts_with($rawFallback, '/storage/') || str_starts_with($rawFallback, 'storage/')) {
                return $this->resolveOgImageMetadata($rawFallback, null);
            }

            if (str_starts_with($rawFallback, 'http://') || str_starts_with($rawFallback, 'https://')) {
                return ['url' => $rawFallback, 'type' => null, 'width' => null, 'height' => null];
            }

            $rel = ltrim($rawFallback, '/');
            $bugisCoverRel = 'themes/3d-adat-bugis-02/assets/COVER-BUKA-UNDANGAN.jpg';
            if (str_ends_with(strtolower($rel), '.webp')
                && str_starts_with($rel, 'themes/3d-adat-bugis-02/assets/')
                && is_file(public_path($bugisCoverRel))
            ) {
                $rel = $bugisCoverRel;
            }

            $silentHavenCoverRel = 'themes/3d-silent-haven/assets/img/og-cover.jpg';
            if (str_ends_with(strtolower($rel), '.webp')
                && str_starts_with($rel, 'themes/3d-silent-haven/assets/')
                && is_file(public_path($silentHavenCoverRel))
            ) {
                $rel = $silentHavenCoverRel;
            }

            // Not every app that shows link previews can read WebP
            if (str_ends_with(strtolower($rel), '.webp') && static::locate($rel) !== null) {
                return $this->ogJpegMetadata($rel);
            }

            if (is_file(public_path($rel))) {
                $info = @getimagesize(public_path($rel));

                return [
                    'url' => asset($rel),
                    'type' => $info['mime'] ?? null,
                    'width' => $info[0] ?? null,
                    'height' => $info[1] ?? null,
                ];
            }
        }

        $defaultRel = 'themes/3d-adat-bugis-02/assets/COVER-BUKA-UNDANGAN.jpg';
        $info = is_file(public_path($defaultRel)) ? @getimagesize(public_path($defaultRel)) : false;

        return [
            'url' => asset($defaultRel),
            'type' => is_array($info) ? ($info['mime'] ?? 'image/jpeg') : 'image/jpeg',
            'width' => is_array($info) ? ($info[0] ?? null) : null,
            'height' => is_array($info) ? ($info[1] ?? null) : null,
        ];
    }

    /**
     * File of an image on the public disk or of one that ships with a theme, or null when there is none.
     */
    public static function locate(string $path): ?string
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->path($path);
        }

        return str_starts_with($path, 'themes/') && is_file(public_path($path)) ? public_path($path) : null;
    }

    /** @return array{url:string,type:string,width:int|null,height:int|null} */
    private function ogJpegMetadata(string $path): array
    {
        $jpeg = $this->getOgJpegCachePath($path, (string) static::locate($path));
        $size = $jpeg ? @getimagesize($jpeg) : false;

        return [
            'url' => static::ogUrl($path),
            'type' => 'image/jpeg',
            'width' => $size[0] ?? null,
            'height' => $size[1] ?? null,
        ];
    }

    /**
     * Decode a raster image file into a GD resource.
     */
    protected function decodeGdImage(string $absolutePath, ?string $extension = null): \GdImage|false
    {
        $ext = strtolower($extension ?: pathinfo($absolutePath, PATHINFO_EXTENSION));

        return match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($absolutePath),
            'png' => @imagecreatefrompng($absolutePath),
            'gif' => @imagecreatefromgif($absolutePath),
            'webp' => @imagecreatefromwebp($absolutePath),
            'bmp' => @imagecreatefrombmp($absolutePath),
            default => false,
        };
    }

    /**
     * Get or generate the cached watermarked WebP file path on disk.
     */
    public function getWatermarkedCachePath(string $relativePath, string $absolutePath, string $text = 'ExoInvite'): ?string
    {
        $cacheDir = storage_path('framework/cache/watermarked_images');
        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }

        // Sources larger than the old 1280px cap get a new cache entry at the HD size
        $size = @getimagesize($absolutePath);
        $cacheKey = $relativePath.'|'.$text;
        if ($size && max($size[0], $size[1]) > 1280) {
            $cacheKey .= '|'.static::SERVED_MAX_DIMENSION;
        }
        $cacheKey .= '|wm'.static::WATERMARK_VERSION;
        $cachePath = $cacheDir.DIRECTORY_SEPARATOR.sha1($cacheKey).'.webp';
        $sourceMtime = @filemtime($absolutePath) ?: 0;

        if (is_file($cachePath) && (@filemtime($cachePath) ?: 0) >= $sourceMtime && (@filesize($cachePath) ?: 0) > 0) {
            return $cachePath;
        }

        $watermarked = $this->addWatermark($absolutePath, $text);
        if (! $watermarked) {
            return null;
        }

        $tmpPath = $cachePath.'.'.bin2hex(random_bytes(6)).'.tmp';
        if (@file_put_contents($tmpPath, $watermarked) !== false) {
            if (@rename($tmpPath, $cachePath)) {
                return $cachePath;
            }
            @unlink($tmpPath);
        }

        if (@file_put_contents($cachePath, $watermarked, LOCK_EX) !== false && is_file($cachePath)) {
            return $cachePath;
        }

        return is_file($cachePath) ? $cachePath : null;
    }

    /**
     * Add a text watermark to an image and return WebP binary.
     */
    public function addWatermark(string $absolutePath, string $text = 'ExoInvite'): ?string
    {
        $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));

        $image = match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($absolutePath),
            'png' => @imagecreatefrompng($absolutePath),
            'gif' => @imagecreatefromgif($absolutePath),
            'webp' => @imagecreatefromwebp($absolutePath),
            'bmp' => @imagecreatefrombmp($absolutePath),
            default => false,
        };

        if (! $image) {
            return null;
        }

        // Convert palette images to true color (WebP doesn't support palette)
        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }
        imagealphablending($image, true);
        imagesavealpha($image, true);

        // Downscale oversized source images before watermarking so mobile loads stay fast
        $image = $this->resizeIfNeeded($image, static::SERVED_MAX_DIMENSION);

        $width = imagesx($image);
        $height = imagesy($image);

        // Faint white watermark (GD alpha: 0 = opaque, 127 = fully transparent)
        $color = imagecolorallocatealpha($image, 255, 255, 255, 102);
        $shadow = imagecolorallocatealpha($image, 0, 0, 0, 116);

        // Use built-in GD font (size 5 = largest)
        $font = 5;
        $charWidth = imagefontwidth($font);
        $charHeight = imagefontheight($font);
        $textWidth = $charWidth * strlen($text);

        // Place watermark at bottom-right with padding
        $x = $width - $textWidth - 15;
        $y = $height - $charHeight - 15;

        // Shadow
        imagestring($image, $font, $x + 1, $y + 1, $text, $shadow);
        // Main text
        imagestring($image, $font, $x, $y, $text, $color);

        // Also add diagonal repeated watermark for extra protection
        if ($width > 300 && $height > 300) {
            $diagonalColor = imagecolorallocatealpha($image, 255, 255, 255, 117);
            $spacing = 200;

            for ($dy = -$height; $dy < $height * 2; $dy += $spacing) {
                for ($dx = -$width; $dx < $width * 2; $dx += $spacing) {
                    $rx = (int) ($dx + $dy * 0.5);
                    $ry = (int) ($dy);
                    if ($rx > -$textWidth && $rx < $width && $ry > -$charHeight && $ry < $height) {
                        imagestring($image, 3, $rx, $ry, $text, $diagonalColor);
                    }
                }
            }
        }

        ob_start();
        imagewebp($image, null, 84);
        $output = ob_get_clean();
        imagedestroy($image);

        return $output;
    }

    /**
     * Downscale an image proportionally if its longest side exceeds maxDimension.
     */
    protected function resizeIfNeeded(\GdImage $image, int $maxDimension = 1280): \GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $largest = max($width, $height);

        if ($maxDimension <= 0 || $largest <= $maxDimension) {
            return $image;
        }

        $scale = $maxDimension / $largest;
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
        imagealphablending($resized, true);

        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);

        return $resized;
    }

    /**
     * Store an uploaded image, downscaling oversized images and converting to WebP.
     *
     * @param  UploadedFile  $file  The uploaded image file
     * @param  string  $directory  Storage directory (e.g. 'articles', 'invitations/covers')
     * @param  int  $quality  WebP quality (0-100)
     * @param  int  $maxDimension  Max width/height in pixels before downscaling
     * @return string|false The stored path relative to the disk, or false on failure
     */
    /** Small crops are enlarged (high-quality resampling + light sharpening) to at least this longest side. */
    public const CROP_MIN_DIMENSION = 1200;

    /**
     * Crop a stored image to a new WebP file. x, y, w, h are fractions (0..1)
     * of the source image. Large crops are scaled down to $maxDimension; small
     * crops are enlarged to CROP_MIN_DIMENSION with Lanczos resampling and a
     * light unsharp mask, so they stay crisp in big frames instead of being
     * stretched (and blurred) by the browser. Returns the new storage path,
     * or false on failure.
     */
    public function cropToWebp(string $relativePath, float $x, float $y, float $w, float $h, string $directory, int $maxDimension = self::PHOTO_MAX_DIMENSION, int $quality = 90): string|false
    {
        $absolutePath = Storage::disk('public')->path($relativePath);
        if (! is_file($absolutePath)) {
            return false;
        }

        $blob = null;
        if (class_exists(\Imagick::class)) {
            try {
                $blob = $this->cropWithImagick($absolutePath, $x, $y, $w, $h, $maxDimension, $quality);
            } catch (\Throwable) {
                $blob = null;
            }
        }
        $blob ??= $this->cropWithGd($absolutePath, $x, $y, $w, $h, $maxDimension, $quality);

        if (! $blob) {
            return false;
        }

        $path = rtrim($directory, '/').'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($path, $blob);

        return $path;
    }

    /**
     * Pixel rectangle [x, y, w, h] of a fractional crop inside a $sw x $sh image.
     */
    protected function cropRectangle(int $sw, int $sh, float $x, float $y, float $w, float $h): array
    {
        $cx = (int) round(max(0, min(1, $x)) * $sw);
        $cy = (int) round(max(0, min(1, $y)) * $sh);
        $cw = (int) round(max(0, min(1, $w)) * $sw);
        $ch = (int) round(max(0, min(1, $h)) * $sh);

        return [$cx, $cy, max(1, min($cw, $sw - $cx)), max(1, min($ch, $sh - $cy))];
    }

    /**
     * Output scale for a crop: shrink above $maxDimension, enlarge below CROP_MIN_DIMENSION.
     */
    protected function cropScale(int $cw, int $ch, int $maxDimension): float
    {
        $longest = max($cw, $ch);
        if ($longest > $maxDimension) {
            return $maxDimension / $longest;
        }

        return $longest < static::CROP_MIN_DIMENSION ? static::CROP_MIN_DIMENSION / $longest : 1.0;
    }

    protected function cropWithImagick(string $absolutePath, float $x, float $y, float $w, float $h, int $maxDimension, int $quality): ?string
    {
        $image = new \Imagick($absolutePath);
        [$cx, $cy, $cw, $ch] = $this->cropRectangle($image->getImageWidth(), $image->getImageHeight(), $x, $y, $w, $h);
        $image->cropImage($cw, $ch, $cx, $cy);
        $image->setImagePage(0, 0, 0, 0);

        $scale = $this->cropScale($cw, $ch, $maxDimension);
        if ($scale !== 1.0) {
            $image->resizeImage(max(1, (int) round($cw * $scale)), max(1, (int) round($ch * $scale)), \Imagick::FILTER_LANCZOS, 1);
            // Enlarged crops get a stronger (but still subtle) sharpening than reduced ones
            $scale > 1
                ? $image->unsharpMaskImage(0, 1.2, 0.9, 0.02)
                : $image->unsharpMaskImage(0, 0.6, 0.5, 0.01);
        }

        $image->setImageFormat('webp');
        $image->setImageCompressionQuality($quality);
        $image->setOption('webp:method', '6');
        $blob = $image->getImagesBlob();
        $image->clear();

        return $blob !== '' ? $blob : null;
    }

    protected function cropWithGd(string $absolutePath, float $x, float $y, float $w, float $h, int $maxDimension, int $quality): ?string
    {
        $image = $this->decodeGdImage($absolutePath);
        if (! $image) {
            return null;
        }

        [$cx, $cy, $cw, $ch] = $this->cropRectangle(imagesx($image), imagesy($image), $x, $y, $w, $h);
        $scale = $this->cropScale($cw, $ch, $maxDimension);
        $ow = max(1, (int) round($cw * $scale));
        $oh = max(1, (int) round($ch * $scale));

        $output = imagecreatetruecolor($ow, $oh);
        imagealphablending($output, false);
        imagesavealpha($output, true);
        imagecopyresampled($output, $image, 0, 0, $cx, $cy, $ow, $oh, $cw, $ch);
        imagedestroy($image);

        if ($scale > 1) {
            // Light sharpen after enlarging (kernel sums to 1, so brightness is unchanged)
            imageconvolution($output, [[-1, -1, -1], [-1, 24, -1], [-1, -1, -1]], 16, 0);
        }

        ob_start();
        $ok = imagewebp($output, null, $quality);
        $blob = ob_get_clean();
        imagedestroy($output);

        return ($ok && $blob !== '') ? $blob : null;
    }

    public function storeAsWebp(UploadedFile $file, string $directory, int $quality = 85, int $maxDimension = self::PHOTO_MAX_DIMENSION): string|false
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $realPath = $file->getRealPath();

        // Decode using GD (including WebP so oversized WebP uploads are also downscaled)
        $image = match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($realPath),
            'png' => @imagecreatefrompng($realPath),
            'gif' => @imagecreatefromgif($realPath),
            'webp' => @imagecreatefromwebp($realPath),
            'bmp' => @imagecreatefrombmp($realPath),
            default => false,
        };

        if (! $image) {
            // Unsupported or unreadable format — store as-is
            return $file->store($directory, 'public');
        }

        $origWidth = imagesx($image);
        $origHeight = imagesy($image);
        $fileSize = (int) ($file->getSize() ?: @filesize($realPath) ?: 0);

        // Skip re-encoding only when already WebP, within dimensions, and reasonably compact
        if ($extension === 'webp' && max($origWidth, $origHeight) <= $maxDimension && $fileSize > 0 && $fileSize <= 614400) {
            imagedestroy($image);

            return $file->store($directory, 'public');
        }

        // Convert palette images to true color (WebP doesn't support palette)
        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }
        imagealphablending($image, true);
        imagesavealpha($image, true);

        $image = $this->resizeIfNeeded($image, $maxDimension);

        $filename = Str::random(40).'.webp';
        $path = rtrim($directory, '/').'/'.$filename;

        // Write to temp, then move to storage
        $tempPath = tempnam(sys_get_temp_dir(), 'webp');
        imagewebp($image, $tempPath, $quality);
        imagedestroy($image);

        Storage::disk('public')->put($path, file_get_contents($tempPath));
        @unlink($tempPath);

        return $path;
    }
}
