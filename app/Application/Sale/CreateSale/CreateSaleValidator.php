<?php
declare(strict_types=1);

namespace App\Application\Sale\CreateSale;

use App\Application\Exceptions\ValidationException;

class CreateSaleValidator
{
    public function validate(CreateSaleRequestDto $request): void
    {
        $errors = [];

        if ($request->items === []) {
            $errors[] = 'The sale must include at least one product.';
        }

        $seen = [];

        foreach ($request->items as $index => $item) {
            $position = $index + 1;

            if ($item->productId <= 0) {
                $errors[] = "Product #{$position}: the productId must be greater than 0.";
            }

            if ($item->quantity <= 0) {
                $errors[] = "Product #{$position}: the quantity must be greater than 0.";
            }

            if ($item->productId > 0 && isset($seen[$item->productId])) {
                $errors[] = "Product #{$position}: the product {$item->productId} is repeated.";
            }

            $seen[$item->productId] = true;
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }
    }
}