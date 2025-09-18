<?php

namespace App\Repositories\V1;

use App\Models\Price;

class PriceRepository
{
    protected Price $price;
    public ?bool $throw = null;
    public ?array $with = null;
    public function __construct(Price $price)
    {
        $this->price = $price;
    }

    public function throw(): self
    {
        $this->throw = true;
        return $this;
    }

    public function with(array $relations): self
    {
        $this->with = $relations;
        return $this;
    }

    /**
     * Show a resource
     *
     * @param array $request
     * @return mixed
     */
    public function show(array $request)
    {
        $query = $this->price
            ->when($this->with, function ($query) {
                $query->with($this->with);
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
        return $this->throw ? $query->firstOrFail() : $query->first();
    }
}