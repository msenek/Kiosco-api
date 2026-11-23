<?php
declare(strict_types=1);

namespace App\Application\Products\CreateProduct;

class CreateProductRequestDto
{
    public string $name = '';
    public int $priceCents = 0;
    public int $stock = 0;

    public static function fromArray(array $data): self
    {
        $request = new self();
        $request->name = trim((string) ($data['name'] ?? ''));
        $request->priceCents = (int) round(((float) ($data['price'] ?? 0)) * 100);
        $request->stock = (int) ($data['stock'] ?? 0);
        return $request;
    }
}