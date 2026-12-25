<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Stores uploaded images safely. The real content type is checked, then the picture is
 * decoded and re-saved as WebP, which drops metadata (GPS included) and anything hidden in the file.
 */
final class ImageUploader
{
    public const MAX_BYTES = 8 * 1024 * 1024;
    private const MAX_PIXELS = 26_000_000;
    private const TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * Normalise a file input (single or multiple) into a list, skipping empty slots.
     * @return list<array{name:string,tmp_name:string,error:int,size:int}>
     */
    public static function files(string $field): array
    {
        $input = $_FILES[$field] ?? null;
        if (!$input) {
            return [];
        }
        $files = [];
        foreach ((array) $input['name'] as $i => $name) {
            $error = ((array) $input['error'])[$i];
            if (is_string($name) && $error !== UPLOAD_ERR_NO_FILE) {
                $files[] = ['name' => $name, 'tmp_name' => ((array) $input['tmp_name'])[$i], 'error' => $error, 'size' => ((array) $input['size'])[$i]];
            }
        }
        return $files;
    }

    /**
     * Save every file, or none of them.
     * @param list<array{name:string,tmp_name:string,error:int,size:int}> $files
     * @return list<string> paths relative to /public
     * @throws UploadException with a message for the admin
     */
    public static function storeAll(array $files, int $max = 1600): array
    {
        $paths = [];
        try {
            foreach ($files as $file) {
                $paths[] = self::store($file, $max);
            }
        } catch (\Throwable $e) {
            array_map(self::delete(...), $paths);
            throw $e;
        }
        return $paths;
    }

    private static function store(array $file, int $max): string
    {
        $name = mb_substr(basename($file['name']), 0, 60);
        if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $file['size'] > self::MAX_BYTES) {
            throw new UploadException(t(':file is over 8 MB. Export a smaller version and try again.', ['file' => $name]));
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new UploadException(t(':file did not finish uploading. Try again.', ['file' => $name]));
        }
        $type = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $size = @getimagesize($file['tmp_name']);
        if (!in_array($type, self::TYPES, true) || !$size) {
            throw new UploadException(t(':file is not a JPG, PNG or WebP image.', ['file' => $name]));
        }
        if ($size[0] * $size[1] > self::MAX_PIXELS) {
            throw new UploadException(t(':file is over 26 megapixels. Export a smaller version and try again.', ['file' => $name]));
        }
        $image = match ($type) {
            'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
            'image/png' => @imagecreatefrompng($file['tmp_name']),
            'image/webp' => @imagecreatefromwebp($file['tmp_name']),
        };
        if (!$image) {
            throw new UploadException(t(':file is damaged and cannot be read.', ['file' => $name]));
        }
        $image = self::shrink($image, $max);     // before rotating, to save memory
        $image = self::upright($image, $type === 'image/jpeg' ? $file['tmp_name'] : null);

        $folder = 'uploads/' . date('Y/m');
        $directory = BASE_PATH . '/public/' . $folder;
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new \RuntimeException("Cannot create $directory");
        }
        $path = $folder . '/' . bin2hex(random_bytes(12));
        if (!imagewebp($image, BASE_PATH . "/public/$path.webp", 82)
            || !imagewebp(self::shrink($image, 640), BASE_PATH . "/public/$path-thumb.webp", 78)) {
            throw new \RuntimeException("Cannot write to $directory");
        }
        return "$path.webp";
    }

    private static function shrink(\GdImage $image, int $max): \GdImage
    {
        if (!imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }
        [$w, $h] = [imagesx($image), imagesy($image)];
        $scale = $max / max($w, $h);
        if ($scale < 1) {
            $image = imagescale($image, max(1, (int) round($w * $scale)), max(1, (int) round($h * $scale)), IMG_BICUBIC);
        }
        imagealphablending($image, false);
        imagesavealpha($image, true);
        return $image;
    }

    /** Phone photos are often stored sideways with a rotation flag. */
    private static function upright(\GdImage $image, ?string $jpeg): \GdImage
    {
        $orientation = $jpeg && function_exists('exif_read_data') ? (int) ((@exif_read_data($jpeg) ?: [])['Orientation'] ?? 1) : 1;
        $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
        return $angle ? imagerotate($image, $angle, 0) : $image;
    }

    /** Remove an uploaded image. Bundled artwork in /assets is never touched. */
    public static function delete(?string $path): void
    {
        if (!$path || !preg_match('#^uploads/\d{4}/\d{2}/[a-f0-9]{24}\.webp$#D', $path)) {
            return;
        }
        foreach ([$path, str_replace('.webp', '-thumb.webp', $path)] as $file) {
            if (is_file(BASE_PATH . "/public/$file")) {
                unlink(BASE_PATH . "/public/$file");
            }
        }
    }
}
