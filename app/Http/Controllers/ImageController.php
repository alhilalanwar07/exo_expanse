<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function show(Request $request, string $token, ?string $ext = null)
    {
        $path = ImageService::decodePath($token);

        if (! $path || ! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $audioMimes = [
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            'm4a' => 'audio/mp4',
            'aac' => 'audio/aac',
            'webm' => 'audio/webm',
        ];

        $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';

        if (isset($audioMimes[$ext])) {
            $detectedMime = strtolower((string) $mime);
            $servedMime = match (true) {
                in_array($detectedMime, ['video/mp4', 'audio/mp4', 'application/mp4'], true) => 'audio/mp4',
                in_array($detectedMime, ['video/webm', 'audio/webm'], true) => 'audio/webm',
                in_array($detectedMime, ['audio/ogg', 'video/ogg', 'application/ogg'], true) => 'audio/ogg',
                default => $audioMimes[$ext],
            };

            return $this->serveFileWithCache($request, $fullPath, $servedMime, 86400);
        }

        // Non-image files (e.g. other media) — serve directly with ETag & long cache
        if (! str_starts_with($mime, 'image/') || ImageService::isUnwatermarked($path)) {
            return $this->serveFileWithCache($request, $fullPath, $mime, 86400);
        }

        $imageService = app(ImageService::class);
        $cachedPath = $imageService->getWatermarkedCachePath($path, $fullPath);

        if ($cachedPath && is_file($cachedPath)) {
            return $this->serveFileWithCache($request, $cachedPath, 'image/webp', 31536000, true);
        }

        return $this->serveFileWithCache($request, $fullPath, $mime, 86400);
    }

    public function ogImage(Request $request, string $token)
    {
        $path = ImageService::decodePath($token);

        if (! $path || ! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);
        $imageService = app(ImageService::class);
        $cachedPath = $imageService->getOgJpegCachePath($path, $fullPath);

        if ($cachedPath && is_file($cachedPath)) {
            return $this->serveFileWithCache($request, $cachedPath, 'image/jpeg', 31536000, true);
        }

        $mime = Storage::disk('public')->mimeType($path) ?: 'image/jpeg';

        return $this->serveFileWithCache($request, $fullPath, $mime, 86400);
    }

    private function serveFileWithCache(
        Request $request,
        string $filePath,
        string $contentType,
        int $maxAge,
        bool $immutable = false
    ) {
        $mtime = @filemtime($filePath) ?: 0;
        $size = @filesize($filePath) ?: 0;
        $etag = '"'.sha1($filePath.'|'.$mtime.'|'.$size).'"';

        $cacheControl = 'public, max-age='.$maxAge.($immutable ? ', immutable' : '');
        $headers = [
            'Content-Type' => $contentType,
            'Cache-Control' => $cacheControl,
            'Content-Disposition' => 'inline',
            'ETag' => $etag,
        ];

        $ifNoneMatch = trim((string) $request->header('If-None-Match', ''));
        if ($ifNoneMatch !== '' && ($ifNoneMatch === $etag || $ifNoneMatch === '*')) {
            return response('', 304, [
                'Cache-Control' => $cacheControl,
                'ETag' => $etag,
            ]);
        }

        return response()->file($filePath, $headers);
    }
}
