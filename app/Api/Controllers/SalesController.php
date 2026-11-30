<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Application\Sale\CreateSale\CreateSaleHandler;
use App\Application\Sale\CreateSale\CreateSaleRequestDto;
use App\Application\Sale\GetSaleById\GetSaleByIdHandler;

class SalesController
{
    private GetSaleByIdHandler $getSaleByIdHandler;
    private CreateSaleHandler $createSaleHandler;

    public function __construct(CreateSaleHandler $createSaleHandler, GetSaleByIdHandler $getSaleByIdHandler)
    {
        $this->createSaleHandler = $createSaleHandler;
        $this->getSaleByIdHandler = $getSaleByIdHandler;
        
    }

    public function createSale(): void
    {
        $data = read_json_body();

        $request = CreateSaleRequestDto::fromArray($data);

        // ID temporal: reemplazar por el usuario autenticado cuando tenga login.
        $sale = $this->createSaleHandler->handle($request, 1);

        json_response($sale, 201);
    }

    public function getSaleById(int $id): void
    {
        $sale = $this->getSaleByIdHandler->handle($id);

        json_response($sale, 200);
    }
}