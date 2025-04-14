<?php

namespace App\Repositories\Backend;

use App\Models\News;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class ResourcesRepository.
 */
class NewsRepository extends BaseRepository
{
    /**
     * BlogsRepository constructor.
     *
     * @param Blogs $model
     */
    public function __construct(News $model)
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
                $q->orWhere('author', 'LIKE', '%' . $keyword . '%');
            })
            ->orderBy('id', $sort)
            ->paginate($paged);
    }
}
