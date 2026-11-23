<?php
function env(string $key, ?string $default = null): ?string
{
    static $values = null;

    if ($values === null) {
        $values = parse_ini_file(__DIR__ . '/../.env') ?: [];
    }

    return $values[$key] ?? $default;
}