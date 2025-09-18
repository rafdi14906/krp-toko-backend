<?php

namespace App\Repositories\V1;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use LogicException;

class Repository
{
    protected Model $model;
    public ?int $length = null;
    public ?string $search = null;
    public ?array $searchFields = null;
    public ?bool $throw = null;
    public ?array $with = null;
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     *
     * @param int $length
     * @return Repository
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
     * @return Repository
     */
    public function search(array $fields, string $value): self
    {
        $this->searchFields = $fields;
        $this->search = $value;
        return $this;
    }

    /**
     *
     * @return Repository
     */
    public function throw(): self
    {
        $this->throw = true;
        return $this;
    }

    /**
     *
     * @param array $relations
     * @return Repository
     */
    public function with(array $relations): self
    {
        $this->with = $relations;
        return $this;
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

    /**
     *
     * @param null|array $request
     * @return int
     */
    public function count(?array $request = null): int
    {
        return $this->model->query()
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
            })
            ->count();
    }

    /**
     * Show a resource
     *
     * @param array $request
     * @return Model
     */
    public function show(array $request): Model
    {
        $query = $this->model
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

    /**
     *
     * @param array $request
     * @return Model
     */
    public function store(array $request): Model
    {
        return $this->model->create($request);
    }

    /**
     *
     * @param array $request
     * @param array $where
     * @return Model|null
     */
    public function update(array $request, array $where): Model|null
    {
        return tap($this->throw()->show($where), function ($model) use ($request) {
            $model->update($request);
        });
    }

    /**
     *
     * @param array $where
     * @return void
     * @throws LogicException
     */
    public function delete(array $where): void
    {
        $this->throw()->show($where)->delete();
    }
}