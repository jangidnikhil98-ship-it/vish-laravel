<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionHistory;
use App\Repositories\Backend\SubscriptionRepository;

class SubscriptionController extends Controller
{
    //
    public function __construct(SubscriptionRepository $subscriptionRepository)
    {
        $this->subscriptionRepository = $subscriptionRepository;
    }

    /**
     * Method index
     * @param Request null
     * Desc - Get all Order list
     *  return view
     */
    public function index()
    {
       return view('backend.subscriptions.index')
       ->withsubscriptionList($this->subscriptionRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    /**
     * Method view
     * @param Request id
     * Desc - Get details of single Order
     *  return view
     */
    public function view($id)
    {

        $subscriptions = SubscriptionHistory::with(['user'])->find($id);

        if (!$subscriptions) {
            return redirect()->route('admin.subscriptions.index')->with('error', 'Subscriptions not found.');
        }

        return view('backend.subscriptions.view', compact('subscriptions'));

    }

}
