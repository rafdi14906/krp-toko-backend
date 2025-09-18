<?php

namespace App\Repositories\V1;

use App\Models\Contact;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactRepository extends Repository
{
    public ?int $length = null;
    public ?bool $throw = null;
    public ?array $with = null;
    public function __construct(Contact $contact)
    {
        parent::__construct($contact);
    }

    /**
     *
     * @param int $length
     * @return ContactRepository
     */
    public function paginate(int $length = 10): self
    {
        $this->length = $length;
        return $this;
    }

    /**
     *
     * @return ContactRepository
     */
    public function throw(): self
    {
        $this->throw = true;
        return $this;
    }

    /**
     *
     * @param array $relations
     * @return ContactRepository
     */
    public function with(array $relations): self
    {
        $this->with = $relations;
        return $this;
    }

    /**
     *
     * @param null|array $request
     * @return Model|null
     */
    public function customer(?array $request = null): Model|null
    {
        return $this->withType('customer', $request);
    }

    /**
     *
     * @param null|array $request
     * @return Collection|LengthAwarePaginator
     */
    // public function customers(?array $request = null): Collection|LengthAwarePaginator
    // {
    //     return $this->withTypes('customer', $request);
    // }

    /**
     *
     * @param null|array $request
     * @return Collection|LengthAwarePaginator
     */
    public function customers(?array $request = null): Collection|LengthAwarePaginator
    {
        $query = $this->model->query()
            ->customers()
            ->with(['detail', 'types']);
        if ($request) {
            $query = $this->where($query, $request);
        }
        return $this->length ? $query->paginate($this->length) : $query->get();
    }

    /**
     *
     * @param null|array $request
     * @return Model|null
     */
    public function employee(?array $request = null): Model|null
    {
        return $this->withType('employee', $request);
    }

    /**
     *
     * @param null|array $request
     * @return Collection|LengthAwarePaginator
     */
    // public function employees(?array $request = null): Collection|LengthAwarePaginator
    // {
    //     return $this->withTypes('employee', $request);
    // }

    /**
     *
     * @param null|array $request
     * @return Collection|LengthAwarePaginator
     */
    public function employees(?array $request = null): Collection|LengthAwarePaginator
    {
        $query = $this->model->query()
            ->employees()
            ->with(['detail', 'types']);
        if ($request) {
            $query = $this->where($query, $request);
        }
        return $this->length ? $query->paginate($this->length) : $query->get();
    }

    /**
     *
     * @param null|array $request
     * @return Model|null
     */
    public function other(?array $request = null): Model|null
    {
        return $this->withType('other', $request);
    }

    /**
     *
     * @param null|array $request
     * @return Collection|LengthAwarePaginator
     */
    // public function others(?array $request = null): Collection|LengthAwarePaginator
    // {
    //     return $this->withTypes('other', $request);
    // }

    /**
     *
     * @param null|array $request
     * @return Collection|LengthAwarePaginator
     */
    public function others(?array $request = null): Collection|LengthAwarePaginator
    {
        $query = $this->model->query()
            ->others()
            ->with(['detail', 'types']);
        if ($request) {
            $query = $this->where($query, $request);
        }
        return $this->length ? $query->paginate($this->length) : $query->get();
    }

    /**
     *
     * @param null|array $request
     * @return Model|null
     */
    public function vendor(?array $request = null): Model|null
    {
        return $this->withType('vendor', $request);
    }

    /**
     *
     * @param null|array $request
     * @return Collection|LengthAwarePaginator
     */
    // public function vendors(?array $request = null): Collection|LengthAwarePaginator
    // {
    //     return $this->withTypes('vendor', $request);
    // }

    /**
     *
     * @param null|array $request
     * @param null|bool $hasOutstandingPO
     * @return Collection|LengthAwarePaginator
     */
    public function vendors(?array $request = null, ?bool $hasOutstandingPO = null): Collection|LengthAwarePaginator
    {
        $query = $this->model->query()
            ->vendors()
            ->with(['detail', 'types'])
            ->when($hasOutstandingPO, function (Builder $query) {
                $query->withOutstandingPO();
            });
        if ($request) {
            $query = $this->where($query, $request);
        }
        return $this->length ? $query->paginate($this->length) : $query->get();
    }

    /**
     * Show a resource
     *
     * @param array $request
     * @return Model | null
     */
    public function withType(string $type, array $request): Model | null
    {
        $query = $this->model
            ->query()
            ->with(['detail', 'types'])
            ->withType($type)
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
     * @param string $type
     * @param null|array $request
     * @return Collection|LengthAwarePaginator
     */
    public function withTypes(string $type, ?array $request = null): Collection|LengthAwarePaginator
    {
        $query = $this->model
            ->with(['detail', 'types'])
            ->withType($type)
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
     * @param Builder $query
     * @param array $request
     * @return Builder
     */
    public function where(Builder $query, array $request): Builder
    {
        return $query->when($this->search && $this->searchFields, function ($query) {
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
    }
}