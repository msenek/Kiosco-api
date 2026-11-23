<?php
declare(strict_types=1);

namespace App\application\Interfaces;

use App\Domain\Entities\Product;


interface IProductRepository
{
    public function CreateProduct(Product $peoduct): Product;
}
