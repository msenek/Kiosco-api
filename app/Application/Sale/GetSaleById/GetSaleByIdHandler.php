<?php
declare(strict_types=1);

namespace App\Application\Sale\GetSaleById;

use App\Application\Exceptions\NotFoundException;
use App\Application\Interfaces\ISaleRepository;


class GetSaleByIdHandler 
{
    private ISaleRepository $saleRepository;


    public function __construct(ISaleRepository $saleRepository)
     {
        $this->saleRepository = $saleRepository;
     }

    public function handle(int $id, int $userId, string $role): GetSaleByIdResponseDto
 {
    $sale = $this->saleRepository->getSaleById($id);


    if ($sale === null) {
        throw new NotFoundException("Sale {$id} was not found.");
    }

    if ($role !== 'admin' && $sale->userId !== $userId) {
        throw new NotFoundException("Sale {$id} was not found.");
    }
    
    $response = new GetSaleByIdResponseDto();
    $response->id = (int) $sale->id;
    $response->userId = $sale->userId;
    $response->totalCents = $sale->totalCents;

    foreach ($sale->items as $item) {
        $itemResponse = new GetSaleByIdItemResponseDto();
        $itemResponse->productId = $item->productId;
        $itemResponse->quantity = $item->quantity;
        $itemResponse->unitPriceCents = $item->unitPriceCents;
        $response->items[] = $itemResponse;
    }
    return $response;
 }
    
}
