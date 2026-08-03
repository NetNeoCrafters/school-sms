<?php

namespace App\Services;

use App\Models\CertificateTemplate;
use Illuminate\Support\Facades\Storage;

/**
 * Draws dynamic text (student name, class, date, etc.) on top of a school's
 * uploaded certificate image, using the (x, y) positions saved for that
 * template. Uses PHP's built-in GD extension --- no ML, no external API.
 *
 * Field position format stored on certificate_templates.fields:
 * [
 *   ['key' => 'student_name', 'label' => 'Student Name', 'x' => 420, 'y' => 310,
 *    'font_size' => 36, 'color' => '2B2320', 'align' => 'center', 'bold' => true],
 *   ...
 * ]
 * x/y are pixel coordinates measured against the ORIGINAL uploaded image size
 * (image_width x image_height on the template), so positions stay correct
 * no matter what size the image is displayed at in the browser.
 */
class CertificateGenerator
{
    // Bundle these two font files under public/fonts/ (see note at bottom of file).
    protected string $fontRegular = 'fonts/OpenSans-Regular.ttf';
    protected string $fontBold = 'fonts/OpenSans-Bold.ttf';

    public function generate(CertificateTemplate $template, array $data): string
    {
        $sourcePath = Storage::disk('public')->path($template->image_path);
        $ext = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));

        $image = match ($ext) {
            'png' => imagecreatefrompng($sourcePath),
            'webp' => imagecreatefromwebp($sourcePath),
            default => imagecreatefromjpeg($sourcePath),
        };

        if (! $image) {
            throw new \RuntimeException('Could not open certificate template image.');
        }

        foreach ($template->fields ?? [] as $field) {
            $key = $field['key'] ?? null;
            if (! $key) {
                continue;
            }
            $text = (string) ($data[$key] ?? $field['default'] ?? '');
            if ($text === '') {
                continue;
            }
            $this->drawText($image, $field, $text);
        }

        $outDir = 'certificates/generated';
        Storage::disk('public')->makeDirectory($outDir);
        $filename = $outDir.'/'.uniqid('cert_').'.png';
        $outPath = Storage::disk('public')->path($filename);

        imagepng($image, $outPath, 6);
        imagedestroy($image);

        return $filename;
    }

    protected function drawText($image, array $field, string $text): void
    {
        $fontSize = $field['font_size'] ?? 28;
        $colorHex = ltrim($field['color'] ?? '2B2320', '#');
        [$r, $g, $b] = sscanf($colorHex, '%02x%02x%02x');
        $color = imagecolorallocate($image, $r, $g, $b);

        $fontFile = public_path(($field['bold'] ?? false) ? $this->fontBold : $this->fontRegular);
        $x = (int) ($field['x'] ?? 0);
        $y = (int) ($field['y'] ?? 0);
        $align = $field['align'] ?? 'left';

        // Measure text width to support center/right alignment.
        $box = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth = abs($box[2] - $box[0]);

        if ($align === 'center') {
            $x -= (int) ($textWidth / 2);
        } elseif ($align === 'right') {
            $x -= $textWidth;
        }

        imagettftext($image, $fontSize, 0, $x, $y, $color, $fontFile, $text);
    }
}

/*
 * IMPORTANT --- one-time setup step (not code, just files):
 * GD's imagettftext() needs real .ttf font files on disk; PHP has none built in.
 * 1. Download the free "Open Sans" font family (fonts.google.com/specimen/Open+Sans).
 * 2. Copy OpenSans-Regular.ttf and OpenSans-Bold.ttf into: public/fonts/
 * 3. That's it --- no composer package, no API key, no ML model needed.
 */
