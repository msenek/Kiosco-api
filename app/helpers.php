<?php

declare(strict_types=1);

use App\Application\Exceptions\BadRequestException;


function env(string $key, ?string $default = null): ?string
{
    static $values = null;

    if ($values === null) {
        $values = parse_ini_file(__DIR__ . '/../.env') ?: [];
    }

    return $values[$key] ?? $default;
}

function json_response($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input');

    if ($raw === false || trim($raw) === '') {
        return [];
    }

    $data = json_decode($raw, true);

    if (!is_array($data)) {
        throw new BadRequestException('El cuerpo de la petición no es un JSON válido.');
    }

    return $data;
}
