<?php
declare(strict_types=1);
class Cleaner
{
    public static function int($data): int { return (int)$data; }
    public static function uint($data): int { return max(0, self::int($data)); }
    public static function str($data): string {
        return is_scalar($data) ? trim(strip_tags((string)$data)) : '';
    }
    public static function email($data): string {
        return filter_var(trim((string)$data), FILTER_SANITIZE_EMAIL) ?: '';
    }
}
