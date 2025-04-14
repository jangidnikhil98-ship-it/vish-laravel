<?php

namespace App\Repositories\Backend;

use App\Models\Enquiry;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Class ResourcesRepository.
 */
class EnquiryRepository extends BaseRepository
{
    /**
     * BlogsRepository constructor.
     *
     * @param Blogs $model
     */
    public function __construct(Enquiry $model)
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
            ->where(function ($q) use ($keyword) {
                $q->where(DB::raw("concat(first_name, ' ', last_name)"), 'like', '%' . $keyword . '%');
                $q->orWhere('first_name', 'LIKE', '%' . $keyword . '%');
                $q->orWhere('email', 'LIKE', '%' . $keyword . '%');
                $q->orWhere('last_name', 'LIKE', '%' . $keyword . '%');
                $q->orWhere('phone', 'LIKE', '%' . $keyword . '%');
            })
            ->orderBy('id', $sort)
            ->paginate($paged);
    }
}
