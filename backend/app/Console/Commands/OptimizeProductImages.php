<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class OptimizeProductImages extends Command
{
    protected $signature = 'images:optimize {--max-dim=1920 : Maximum width or height in pixels} {--quality=84 : JPEG quality (1-100)}';
    protected $description = 'Optimize and resize product images in storage to improve web loading speeds';

    public function handle(): int
    {
        $dir = storage_path('app/public/products');

        if (!File::isDirectory($dir)) {
            $this->error("Directory not found: {$dir}");
            return Command::FAILURE;
        }

        $files = File::files($dir);
        $maxDim = (int) $this->option('max-dim');
        $quality = (int) $this->option('quality');

        $this->info("Found " . count($files) . " files in products storage.");
        $this->info("Target max dimension: {$maxDim}px | Target quality: {$quality}%");

        $totalOriginal = 0;
        $totalNew = 0;
        $optimizedCount = 0;

        foreach ($files as $file) {
            $path = $file->getRealPath();
            $ext = strtolower($file->getExtension());

            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                continue;
            }

            $origSize = $file->getSize();
            $totalOriginal += $origSize;

            $imageInfo = @getimagesize($path);
            if (!$imageInfo) {
                $totalNew += $origSize;
                continue;
            }

            [$width, $height, $type] = $imageInfo;

            // Only optimize if image exceeds max dimension or is larger than 300KB
            if (max($width, $height) <= $maxDim && $origSize <= 300 * 1024) {
                $totalNew += $origSize;
                continue;
            }

            $sourceImage = null;
            switch ($type) {
                case IMAGETYPE_JPEG:
                    $sourceImage = @imagecreatefromjpeg($path);
                    break;
                case IMAGETYPE_PNG:
                    $sourceImage = @imagecreatefrompng($path);
                    break;
                case IMAGETYPE_WEBP:
                    $sourceImage = @imagecreatefromwebp($path);
                    break;
            }

            if (!$sourceImage) {
                $totalNew += $origSize;
                continue;
            }

            // Calculate new dimensions
            if (max($width, $height) > $maxDim) {
                $ratio = $maxDim / max($width, $height);
                $newWidth = (int) round($width * $ratio);
                $newHeight = (int) round($height * $ratio);
            } else {
                $newWidth = $width;
                $newHeight = $height;
            }

            $targetImage = imagecreatetruecolor($newWidth, $newHeight);

            // Handle transparency for PNG
            if ($type === IMAGETYPE_PNG) {
                imagealphablending($targetImage, false);
                imagesavealpha($targetImage, true);
            } else {
                // Fill with white for non-transparent
                $white = imagecolorallocate($targetImage, 255, 255, 255);
                imagefilledrectangle($targetImage, 0, 0, $newWidth, $newHeight, $white);
            }

            imagecopyresampled($targetImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            $tempPath = $path . '.tmp';
            $saved = false;

            if ($ext === 'png') {
                $saved = imagepng($targetImage, $tempPath, 8);
            } else {
                imageinterlace($targetImage, true); // Progressive JPEG
                $saved = imagejpeg($targetImage, $tempPath, $quality);
            }

            imagedestroy($sourceImage);
            imagedestroy($targetImage);

            if ($saved && file_exists($tempPath)) {
                $newSize = filesize($tempPath);
                if ($newSize < $origSize) {
                    rename($tempPath, $path);
                    $totalNew += $newSize;
                    $optimizedCount++;
                    $savedPct = round((1 - ($newSize / $origSize)) * 100);
                    $this->line("✔ " . $file->getFilename() . ": " . round($origSize / 1024) . "KB -> " . round($newSize / 1024) . "KB (-{$savedPct}%)");
                } else {
                    @unlink($tempPath);
                    $totalNew += $origSize;
                }
            } else {
                if (file_exists($tempPath)) @unlink($tempPath);
                $totalNew += $origSize;
            }
        }

        $savedMB = round(($totalOriginal - $totalNew) / 1024 / 1024, 2);
        $pct = $totalOriginal > 0 ? round((1 - ($totalNew / $totalOriginal)) * 100, 1) : 0;

        $this->info("Optimization completed!");
        $this->info("Images optimized: {$optimizedCount}");
        $this->info("Storage before: " . round($totalOriginal / 1024 / 1024, 2) . " MB");
        $this->info("Storage after: " . round($totalNew / 1024 / 1024, 2) . " MB");
        $this->info("Total bandwidth saved: {$savedMB} MB ({$pct}%)");

        return Command::SUCCESS;
    }
}
