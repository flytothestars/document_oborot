<?php

namespace App\Http\Controllers\Document\Mok;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\ContractRepositoryInterface;
use App\Actions\Contracts\ContractGetAction;

class ContractsController extends Controller
{
    public function all()
    {
    
    }

    public function get(string $uuid, Request $request, ContractGetAction $action, ContractRepositoryInterface $repository)
    {
        return view('document.mok.contract.contract', compact($action($repository, $uuid)));
    }
}
