<?php

namespace App\Repositories\Backend;

use App\Models\User;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Class ResourcesRepository.
 */
class UserRepository extends BaseRepository
{
    /**
     * BlogsRepository constructor.
     *
     * @param Blogs $model
     */
    public function __construct(User $model)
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

    public function getActivePaginated($paged, $sort = 'DESC', $keyword = null, $userType): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        // Apply keyword filter if present
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('first_name', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('email', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('company_name', 'LIKE', '%' . $keyword . '%')
                    ->orWhere(DB::raw("concat(first_name, ' ', last_name)"), 'like', '%' . $keyword . '%');
            });
        }

        // Filter by userType
        if ($userType == 'both') {
            $query->where('role', 'both');
        } elseif ($userType == 'supplier') {
            $query->where('role', 'supplier');
        } elseif ($userType == 'buyer') {
            $query->where('role', 'buyer');
        }

        // Order by ID and paginate
        return $query->orderBy('id', $sort)->paginate($paged);
    }
}
