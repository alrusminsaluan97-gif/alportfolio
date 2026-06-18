<?php

declare(strict_types=1);

namespace App\Helpers;

final class Upload
{
    public static function validateImage(array $file): bool
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return false;
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];

        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return false;
        }

        $mime = mime_content_type((string) ($file['tmp_name'] ?? ''));
        return in_array($mime, $allowedMime, true);
    }
}
