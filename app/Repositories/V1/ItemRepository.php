<?php

namespace App\Repositories\V1;

use App\Models\Item;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ItemRepository extends Repository
{
    public function __construct(Item $item)
    {
        parent::__construct($item);
    }

    /**
     *
     * @param int $length
     * @return ItemRepository
     */
    public function paginate(int $length = 10): self
    {
        $this->length = $length;
        return $this;
    }

    /**
     *
     * @param array $request
     * @return LengthAwarePaginator|Collection
     */
    public function itemsHasPrice(array $request): LengthAwarePaginator|Collection
    {
        $query = $this->model
            ->whereHas('price')
            ->with('price')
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

    /**
     *
     * @param array $request
     * @return LengthAwarePaginator|Collection
     */
    public function itemsDoesntHavePrice(array $request): LengthAwarePaginator|Collection
    {
        $query = $this->model
            ->whereDoesntHave('price')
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