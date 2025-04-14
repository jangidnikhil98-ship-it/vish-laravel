<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransactionHistory;
use App\Repositories\Backend\TransactionRepository;

class TransactionController extends Controller
{
    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->transactionRepository = $transactionRepository;
    }


    /**
     * Method index
     * @param Request null
     * Desc - Get all Order list
     *  return view
     */
    public function index()
    {
       return view('backend.transactions.index')
       ->withtransactionsList($this->transactionRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    /**
     * Method view
     * @param Request id
     * Desc - Get details of single Order
     *  return view
     */
    public function view($id)
    {

        $transactions = TransactionHistory::with(['user'])->find($id);

        if (!$transactions) {
            return redirect()->route('admin.transactions.index')->with('error', 'Transactions not found.');
        }

        return view('backend.transactions.view', compact('transactions'));

    }

}



