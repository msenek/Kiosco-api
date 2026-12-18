<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Application\Sale\CreateSale\CreateSaleHandler;
use App\Application\Sale\CreateSale\CreateSaleRequestDto;
use App\Application\Sale\GetSaleById\GetSaleByIdHandler;
use App\Infrastructure\Middleware\AuthMiddleware;

class SalesController
{
    private GetSaleByIdHandler $getSaleByIdHandler;
    private CreateSaleHandler $createSaleHandler;
    private AuthMiddleware $authMiddleware;

    public function __construct(CreateSaleHandler $createSaleHandler, GetSaleByIdHandler $getSaleByIdHandler, AuthMiddleware $authMiddleware)
    {
        $this->createSaleHandler = $createSaleHandler;
        $this->getSaleByIdHandler = $getSaleByIdHandler;
        $this->authMiddleware = $authMiddleware;
        
        
    }

    public function createSale(): void
    {
        $userId = $this->authMiddleware->requireLogin();

        $data = read_json_body();

        $request = CreateSaleRequestDto::fromArray($data);


        json_response($this->createSaleHandler->handle($request, $userId), 201);
    }

    public function getSaleById(int $id): void
    {
        $userId = $this->authMiddleware->requireLogin();
        $role   = $this->authMiddleware->currentRole();
        $sale = $this->getSaleByIdHandler->handle($id, $userId, $role);

        json_response($sale, 200);
    } 
}