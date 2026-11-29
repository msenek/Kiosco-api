<?php
declare(strict_types=1);

namespace App\Application\Products\UpdateProduct;

use App\Application\Exceptions\ValidationException;

class UpdateProductValidator
{
    public function validate(UpdateProductRequestDto $request): void
    {
        $errors = [];

        if ($request->name === '') {
            $errors[] = 'El nombre es obligatorio.';
        } elseif (mb_strlen($request->name) < 3) {
            $errors[] = 'El nombre debe tener al menos 3 caracteres.';
        }

        if ($request->priceCents <= 0) {
            $errors[] = 'El precio debe ser mayor a 0.';
        }

        if ($request->stock < 0) {
            $errors[] = 'El stock no puede ser negativo.';
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }
    }
}