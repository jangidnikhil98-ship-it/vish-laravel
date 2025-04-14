<?php

namespace App\Repositories\Backend;

use App\Models\Products;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class ResourcesRepository.
 */
class ProductsRepository extends BaseRepository
{
    /**
     * BlogsRepository constructor.
     *
     * @param Blogs $model
     */
    public function __construct(Products $model)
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
                $q->where('product_name', 'LIKE', '%' . $keyword . '%');
                $q->orWhere('sku', 'LIKE', '%' . $keyword . '%');
                $q->orWhere('material_type', 'LIKE', '%' . $keyword . '%');
            })
            ->orderBy('id', $sort)
            ->paginate($paged);
    }
}
