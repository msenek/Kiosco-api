<?php
declare(strict_types=1);

namespace App\Application\Sale\GetSaleById;

use App\Application\Exceptions\NotFoundException;
use App\Application\Interfaces\ISaleRepository;
use App\Domain\Entities\Sale;

class GetSaleByIdHandler 
{
    private ISaleRepository $saleRepository;


    public function __construct(ISaleRepository $saleRepository,)
    {
        $this->saleRepository = $saleRepository;
    }

    public function handle(int $id): ?Sale
    {
        $sale = $this->saleRepository->getSaleById($id);

        if ($sale === null) {
            throw new NotFoundException(
                "Sale {$id} was not found."
            );
        }

        return $sale;   
    }
}