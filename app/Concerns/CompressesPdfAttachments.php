<?php

namespace App\Concerns;

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

trait CompressesPdfAttachments
{
    /**
     * @return string Stored path relative to the disk root.
     */
    protected function storeCompressedPdf(
        TemporaryUploadedFile $file,
        string $directory,
        string $disk = 'public',
    ): string {
        if (! $this->isPdfAttachment($file)) {
            return $file->store($directory, $disk);
        }

        $sourcePath = $file->getRealPath();

        if ($sourcePath === false || ! $this->pdfCompressorIsAvailable()) {
            return $file->store($directory, $disk);
        }

        $outputPath = tempnam(sys_get_temp_dir(), 'pdf_');

        if ($outputPath === false) {
            return $file->store($directory, $disk);
        }

        $compressedPath = $outputPath.'.pdf';

        try {
            $result = Process::timeout((int) config('pdf.timeout_seconds', 120))->run([
                config('pdf.ghostscript_binary', 'gs'),
                '-sDEVICE=pdfwrite',
                '-dCompatibilityLevel=1.4',
                '-dPDFSETTINGS='.config('pdf.settings_profile', '/prepress'),
                '-dEmbedAllFonts=true',
                '-dSubsetFonts=true',
                '-dCompressFonts=true',
                '-dNOPAUSE',
                '-dQUIET',
                '-dBATCH',
                '-sOutputFile='.$compressedPath,
                $sourcePath,
            ]);

            if (! $result->successful() || ! is_file($compressedPath) || filesize($compressedPath) === 0) {
                return $file->store($directory, $disk);
            }

            $originalContents = file_get_contents($sourcePath) ?: '';
            $compressedContents = file_get_contents($compressedPath) ?: '';

            $contents = strlen($compressedContents) < strlen($originalContents)
                ? $compressedContents
                : $originalContents;

            $path = trim($directory, '/').'/'.Str::uuid()->toString().'.pdf';

            Storage::disk($disk)->put($path, $contents);

            return $path;
        } finally {
            if (is_file($outputPath)) {
                @unlink($outputPath);
            }

            if (is_file($compressedPath)) {
                @unlink($compressedPath);
            }
        }
    }

    protected function isPdfAttachment(TemporaryUploadedFile $file): bool
    {
        return $file->getMimeType() === 'application/pdf'
            || Str::of($file->getClientOriginalExtension())->lower()->toString() === 'pdf';
    }

    protected function pdfCompressorIsAvailable(): bool
    {
        if (! config('pdf.compression_enabled', true)) {
            return false;
        }

        $result = Process::timeout(5)->run([
            config('pdf.ghostscript_binary', 'gs'),
            '--version',
        ]);

        return $result->successful();
    }
}
