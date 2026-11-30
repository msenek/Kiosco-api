<?php
declare(strict_types=1);

namespace App\Application\Sale\CreateSale;

use App\Application\Exceptions\BusinessRuleException;
use App\Application\Exceptions\NotFoundException;
use App\Application\Interfaces\ISaleRepository;
use App\Application\Interfaces\IProductRepository;
use App\Application\Interfaces\ITransactionManager;
use App\Domain\Entities\Sale;
use App\Domain\Entities\SaleItem;

class CreateSaleHandler
{
    private ISaleRepository $saleRepository;
    private IProductRepository $productRepository;
    private CreateSaleValidator $validator;
    private ITransactionManager $transactionManager;

    public function __construct(
        ISaleRepository $saleRepository,
        IProductRepository $productRepository,
        ITransactionManager $transactionManager,
        CreateSaleValidator $validator
    ) {
        $this->saleRepository = $saleRepository;
        $this->productRepository = $productRepository;
        $this->transactionManager = $transactionManager;
        $this->validator = $validator;
    }

    public function handle(CreateSaleRequestDto $request, int $userId): CreateSaleResponseDto
    {
        $this->validator->validate($request);

        $sale = $this->transactionManager->run(
            function () use ($request, $userId): Sale {
                $sale = new Sale();
                $sale->userId = $userId;

                foreach ($request->items as $itemRequest) {
                    $product = $this->productRepository->getProductById(
                        $itemRequest->productId
                    );

                    if ($product === null) {
                        throw new NotFoundException(
                            "The product {$itemRequest->productId} was not found."
                        );
                    }

                    if (!$this->productRepository->decreaseStock(
                        $product->id,
                        $itemRequest->quantity
                    )) {
                        throw new BusinessRuleException(
                            "Insufficient stock for {$product->name}."
                        );
                    }

                    $item = new SaleItem();
                    $item->productId = $product->id;
                    $item->quantity = $itemRequest->quantity;
                    $item->unitPriceCents = $product->priceCents;

                    $sale->items[] = $item;

                    $sale->totalCents +=
                        $item->quantity * $item->unitPriceCents;
                }

                return $this->saleRepository->createSale($sale);
            }
        );
        
        $response = new CreateSaleResponseDto();
        $response->id = (int) $sale->id;
        $response->totalCents = $sale->totalCents;

        foreach ($sale->items as $item) {
        $itemResponse = new CreateSaleItemResponseDto();
        $itemResponse->productId = $item->productId;
        $itemResponse->quantity = $item->quantity;
        $itemResponse->unitPriceCents = $item->unitPriceCents;
        $response->items[] = $itemResponse;
    }

        return $response;
    }
}
