<?php

namespace App\Repositories\V1;

use App\Models\Supplier;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use InvalidArgumentException;

class SupplierRepository extends Repository
{
    public ?int $length = null;
    public ?string $search = null;
    public ?array $searchFields = null;
    public ?bool $throw = null;
    public ?array $with = null;
    public function __construct(Supplier $supplier)
    {
        parent::__construct($supplier);
    }

    /**
     *
     * @param int $length
     * @return SupplierRepository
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
     * @return SupplierRepository
     */
    public function search(array $fields, string $value): self
    {
        $this->searchFields = $fields;
        $this->search = $value;
        return $this;
    }

    /**
     *
     * @return SupplierRepository
     */
    public function throw(): self
    {
        $this->throw = true;
        return $this;
    }

    /**
     *
     * @param array $relations
     * @return SupplierRepository
     */
    public function with(array $relations): self
    {
        $this->with = $relations;
        return $this;
    }

    /**
     *
     * @param array $request
     * @return LengthAwarePaginator|Collection
     * @throws InvalidArgumentException
     */
    public function suppliersHasOutstandingPO(array $request): LengthAwarePaginator|Collection
    {
        $query = $this->model
            ->whereHas('purchaseOrders', function (Builder $query) {
                $query->outstanding();
            })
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

    // /**
    //  * Show a resource
    //  *
    //  * @param array $request
    //  * @return mixed
    //  */
    // public function show(array $request)
    // {
    //     $query = $this->supplier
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
}
