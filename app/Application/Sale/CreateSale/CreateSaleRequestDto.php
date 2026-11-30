<?php
declare(strict_types=1);

namespace App\Application\Sale\CreateSale;

class CreateSaleRequestDto
{
    /** @var CreateSaleItemRequestDto[] */
    public array $items = [];

    public static function fromArray(array $data): self
    {
        $request = new self();

        $rawItems = $data['items'] ?? [];
        if (!is_array($rawItems)) {
            $rawItems = [];
        }

        foreach ($rawItems as $row) {
            $row = is_array($row) ? $row : [];

            $item = new CreateSaleItemRequestDto();
            $item->productId = (int) ($row['productId'] ?? 0);
            $item->quantity = (int) ($row['quantity'] ?? 0);

            $request->items[] = $item;
        }

        return $request;
    }
}