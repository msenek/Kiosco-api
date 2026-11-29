<?php
declare(strict_types=1);

namespace App\Application\Products\UpdateProduct;

class UpdateProductRequestDto
{
    public int $id = 0;
    public string $name = '';
    public int $priceCents = 0;
    public int $stock = 0;

    public static function fromArray(int $id, array $data): self
    {
        $request = new self();
        $request->id = $id;
        $request->name = trim((string) ($data['name'] ?? ''));
        $request->priceCents = (int) round(((float) ($data['price'] ?? 0)) * 100);
        $request->stock = (int) ($data['stock'] ?? 0);
        return $request;
    }

}
