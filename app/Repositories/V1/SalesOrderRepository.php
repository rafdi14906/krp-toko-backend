<?php

namespace App\Repositories\V1;

use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;

class SalesOrderRepository extends Repository
{
    public ?int $length = null;
    public ?string $search = null;
    public ?array $searchFields = null;
    public ?bool $throw = null;
    public ?array $with = null;
    public function __construct(SalesOrder $salesOrder)
    {
        $this->model = $salesOrder;
    }

    /**
     *
     * @param int $length
     * @return SalesOrderRepository
     */
    public function paginate(int $length = 10): self
    {
        $this->length = $length;
        return $this;
    }

    /**
     *
     * @param array $fields
     * @param string $value
     * @return SalesOrderRepository
     */
    public function search(array $fields, string $value): self
    {
        $this->searchFields = $fields;
        $this->search = $value;
        return $this;
    }

    /**
     *
     * @return SalesOrderRepository
     */
    public function throw(): self
    {
        $this->throw = true;
        return $this;
    }

    /**
     *
     * @param array $relations
     * @return SalesOrderRepository
     */
    public function with(array $relations): self
    {
        $this->with = $relations;
        return $this;
    }

    /**
     * Show resources
     *
     * @param array $request
     * @return \Illuminate\Database\Eloquent\Collection|\Illuminate\Pagination\LengthAwarePaginator
     */
    // public function all(array $request): \Illuminate\Database\Eloquent\Collection|\Illuminate\Pagination\LengthAwarePaginator
    // {
    //     $query = $this->salesOrder
    //         ->when($this->with, function ($query) {
    //             $query->with($this->with);
    //         })
    //         ->when($request, function ($query) use ($request) {
    //             foreach ($request as $key => $value) {
    //                 $query->when(is_array($value), function ($query) use ($key, $value) {
    //                     $query->whereIn($key, $value);
    //                 }, function ($query) use ($key, $value) {
    //                     $query->where($key, $value);
    //                 });
    //             }
    //         });
    //     return $this->length ? $query->paginate($this->length) : $query->get();
    // }

    /**
     * Show a resource
     *
     * @param array $request
     * @return mixed
     */
    // public function show(array $request)
    // {
    //     $query = $this->salesOrder
    //         ->when($this->with, function ($query) {
    //             $query->with($this->with);
    //         })
    //         ->when($request, function ($query) use ($request) {
    //             foreach ($request as $key => $value) {
    //                 $query->when(is_array($value), function ($query) use ($key, $value) {
    //                     $query->whereIn($key, $value);
    //                 }, function ($query) use ($key, $value) {
    //                     $query->where($key, $value);
    //                 });
    //             }
    //         });
    //     return $this->throw ? $query->firstOrFail() : $query->first();
    // }

    // public function store(array $request)
    // {
    //     return $this->salesOrder->create($request);
    // }

    /**
     *
     * @return SupportCollection<string|int, mixed>
     */
    public function summary()
    {
        return $this->model->query()
            ->selectRaw("
                status,
                COUNT(*) as total
            ")
            ->groupBy('status')
            ->pluck('total', 'status');
    }

    /**
     *
     * @param array $request
     * @return LengthAwarePaginator|Collection
     */
    public function outstandingOrder(array $request): LengthAwarePaginator|Collection
    {
        $query = $this->model
            ->outstanding()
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