<?php

namespace App\Repositories\Backend;

use App\Models\Inspirations;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Class ResourcesRepository.
 */
class InspirationRepository extends BaseRepository
{
    /**
     * BlogsRepository constructor.
     *
     * @param Blogs $model
     */
    public function __construct(Inspirations $model)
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
                $q->where('title', 'LIKE', '%' . $keyword . '%');
                $q->orWhere('description', 'LIKE', '%' . $keyword . '%');
            })
            ->orderBy('id', $sort)
            ->paginate($paged);
    }
}
