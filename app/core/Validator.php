<?php
/**
 * D21 (Benchinech) : Validation centralisée côté serveur.
 * Utilisée par tous les formulaires (authentification, réservation, commande, admin).
 */

class Validator
{
    public static function required(mixed $value): bool
    {
        return trim((string) ($value ?? '')) !== '';
    }

    public static function email(string $email): bool
    {
        return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function phone(string $phone): bool
    {
        $clean = preg_replace('/[\s\.\-\(\)]+/', '', trim($phone)) ?? '';
        return (bool) preg_match('/^\+?[0-9]{8,15}$/', $clean);
    }

    public static function date(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }

    public static function futureOrToday(string $date): bool
    {
        if (!self::date($date)) {
            return false;
        }
        return $date >= date('Y-m-d');
    }

    public static function time(string $time): bool
    {
        return (bool) preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', trim($time));
    }

    public static function positiveInt(mixed $value, int $min = 1, int $max = 999): bool
    {
        if (filter_var($value, FILTER_VALIDATE_INT) === false) {
            return false;
        }
        $n = (int) $value;
        return $n >= $min && $n <= $max;
    }

    public static function price(mixed $value): bool
    {
        $normalized = str_replace(',', '.', trim((string) $value));
        if (!is_numeric($normalized)) {
            return false;
        }
        $p = (float) $normalized;
        return $p >= 0 && $p <= 9999.99;
    }

    public static function normalizePrice(mixed $value): float
    {
        return round((float) str_replace(',', '.', trim((string) $value)), 2);
    }

    public static function minLength(string $value, int $min): bool
    {
        return mb_strlen(trim($value), 'UTF-8') >= $min;
    }

    public static function maxLength(string $value, int $max): bool
    {
        return mb_strlen(trim($value), 'UTF-8') <= $max;
    }

    /**
     * @param array<int, string> $allowed
     */
    public static function inList(string $value, array $allowed): bool
    {
        return in_array($value, $allowed, true);
    }

    /**
     * Vérifie si un fichier téléversé est bien une image valide et sûre (JPG, PNG, WEBP).
     *
     * @param array<string, mixed> $file
     * @return array{ok: bool, error?: string, ext?: string}
     */
    public static function imageUpload(array $file, int $maxBytes = 3145728): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Erreur lors du téléversement de l\'image.'];
        }
        if (($file['size'] ?? 0) > $maxBytes) {
            return ['ok' => false, 'error' => 'L\'image ne doit pas dépasser 3 Mo.'];
        }

        $tmp = $file['tmp_name'] ?? '';
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            return ['ok' => false, 'error' => 'Fichier téléversé invalide.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($allowed[$mime])) {
            return ['ok' => false, 'error' => 'Formats acceptés : JPG, PNG ou WEBP uniquement.'];
        }

        if (@getimagesize($tmp) === false) {
            return ['ok' => false, 'error' => 'Le fichier sélectionné n\'est pas une image valide.'];
        }

        return ['ok' => true, 'ext' => $allowed[$mime]];
    }
}
