<?php
namespace App\Providers;

final class Coordinates
{
    public static function fromRequest(array $data): ?array
    {
        $position = [];
        foreach (['lat' => 90, 'lng' => 180] as $key => $limit) {
            $raw = $data[$key] ?? null;
            if (!is_string($raw) || trim($raw) === '') {
                return null;
            }
            $value = filter_var($raw, FILTER_VALIDATE_FLOAT);
            if ($value === false || !is_finite($value) || abs($value) > $limit) {
                return null;
            }
            $position[] = $value;
        }
        return $position;
    }
}
