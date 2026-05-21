<?php

namespace App\Concerns;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;

trait CompressesAndConvertsImages
{
    /**
     * @return string Stored path relative to the disk root.
     */
    protected function storeCompressedWebpImage(
        TemporaryUploadedFile $file,
        string $directory,
        string $disk = 'public',
        ?int $maxWidth = null,
        ?int $maxHeight = null,
        ?int $quality = null,
    ): string {
        if ($this->isSvgImage($file)) {
            return $file->store($directory, $disk);
        }

        if (! $this->imageDriverSupportsWebp()) {
            throw new RuntimeException('The PHP GD extension with WebP support is required to process images.');
        }

        $quality ??= (int) config('images.webp_quality', 90);
        $maxWidth ??= (int) config('images.logo.max_width', 512);
        $maxHeight ??= (int) config('images.logo.max_height', 512);

        $sourcePath = $file->getRealPath();

        if ($sourcePath === false) {
            throw new RuntimeException('Unable to read the uploaded image.');
        }

        $image = $this->createImageResource($sourcePath, $file->getMimeType() ?? '');

        if (! $image instanceof GdImage) {
            throw new RuntimeException('Unsupported image format.');
        }

        $image = $this->resizeImageWithinBounds($image, $maxWidth, $maxHeight);

        $filename = Str::uuid()->toString().'.webp';
        $path = trim($directory, '/').'/'.$filename;
        $tempPath = tempnam(sys_get_temp_dir(), 'webp_');

        if ($tempPath === false) {
            imagedestroy($image);

            throw new RuntimeException('Unable to create a temporary file for image processing.');
        }

        $convertedPath = $tempPath.'.webp';

        try {
            if (! imagewebp($image, $convertedPath, $quality)) {
                throw new RuntimeException('Failed to convert the image to WebP.');
            }

            Storage::disk($disk)->put($path, file_get_contents($convertedPath) ?: '');
        } finally {
            imagedestroy($image);

            if (is_file($tempPath)) {
                @unlink($tempPath);
            }

            if (is_file($convertedPath)) {
                @unlink($convertedPath);
            }
        }

        return $path;
    }

    protected function isRasterImage(TemporaryUploadedFile $file): bool
    {
        return in_array($file->getMimeType(), [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
        ], true);
    }

    protected function isSvgImage(TemporaryUploadedFile $file): bool
    {
        return $file->getMimeType() === 'image/svg+xml'
            || Str::of($file->getClientOriginalExtension())->lower()->toString() === 'svg';
    }

    protected function imageDriverSupportsWebp(): bool
    {
        return extension_loaded('gd') && function_exists('imagewebp');
    }

    protected function createImageResource(string $path, string $mime): ?GdImage
    {
        return match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path) ?: null,
            'image/png' => @imagecreatefrompng($path) ?: null,
            'image/webp' => @imagecreatefromwebp($path) ?: null,
            'image/gif' => @imagecreatefromgif($path) ?: null,
            default => null,
        };
    }

    protected function resizeImageWithinBounds(GdImage $image, int $maxWidth, int $maxHeight): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width <= $maxWidth && $height <= $maxHeight) {
            return $image;
        }

        $scale = min($maxWidth / $width, $maxHeight / $height);
        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));

        $resized = imagecreatetruecolor($targetWidth, $targetHeight);

        imagealphablending($resized, false);
        imagesavealpha($resized, true);

        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefilledrectangle($resized, 0, 0, $targetWidth, $targetHeight, $transparent);

        imagecopyresampled(
            $resized,
            $image,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height,
        );

        imagedestroy($image);

        return $resized;
    }
}
