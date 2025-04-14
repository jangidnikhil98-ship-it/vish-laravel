<?php

namespace App\Repositories\Backend;

use App\Models\TransactionHistory;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class ResourcesRepository.
 */
class TransactionRepository extends BaseRepository
{
    public function __construct(TransactionHistory $model)
    {
        $this->model = $model;
    }

    /**
     * @param int $paged
     * @param string $orderBy
     * @param string $sort
     *
     * @return mixed
     */

    public function getActivePaginated($paged, $sort = 'DESC', $keyword = null): LengthAwarePaginator
    {

        return $this->model
            ->with('user') // Eager load the user details
            ->where(function ($q) use ($keyword) {
                $q->where('order_id', 'LIKE', '%' . $keyword . '%')
                ->orWhere('payment_id', 'LIKE', '%' . $keyword . '%')
                ->orWhere('card_id', 'LIKE', '%' . $keyword . '%')
                ->orWhere('payment_status', 'LIKE', '%' . $keyword . '%');
            })
            ->orWhereHas('user',function($q) use ($keyword){
                $nameParts = explode(' ', $keyword);

                if (count($nameParts) > 1) {
                    $q->where('first_name', 'LIKE', '%' . $nameParts[0] . '%')
                        ->where('last_name', 'LIKE', '%' . $nameParts[1] . '%');
                } else {
                    $q->where('first_name', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $keyword . '%');
                }
            })
            ->orderBy('id', $sort)
            ->paginate($paged);
    }
}
