<?php

namespace App\Repositories\V1;

use App\Models\InventoryTransaction;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class InventoryTransactionRepository extends Repository
{
    public function __construct(InventoryTransaction $inventory)
    {
        parent::__construct($inventory);
    }

    /**
     * Get resources
     *
     * @param array $request
     * @return Collection|LengthAwarePaginator
     */
    public function all(?array $request = null): Collection|LengthAwarePaginator
    {
        $query = $this->model
            ->when($this->with, function ($query) {
                $query->with($this->with);
            })
            ->when($this->search && $this->searchFields, function ($query) {
                $query->where(function ($query) {
                    foreach ($this->searchFields as $field) {
                        $query->orWhere($field, 'like', "%{$this->search}%");
                    }
                });
            })
            ->when($request, function ($query) use ($request) {
                foreach ($request as $key => $value) {
                    $query->when(is_array($value), function ($query) use ($key, $value) {
                        $query->whereIn($key, $value);
                    }, function ($query) use ($key, $value) {
                        $query->where($key, $value);
                    });
                }
            });
        return $this->length ? $query->paginate($this->length) : $query->get();
    }
}