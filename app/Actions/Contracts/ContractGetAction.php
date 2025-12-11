<?php

namespace App\Actions\Contracts;

use App\Repositories\ContractRepositoryInterface;

class ContractGetAction
{
    public function __invoke(ContractRepositoryInterface $contractRepository)
    {
        return $contractRepository->get();
    }
}
