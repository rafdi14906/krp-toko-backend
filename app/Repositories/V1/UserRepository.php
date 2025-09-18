<?php

namespace App\Repositories\V1;

use App\Models\User;

class UserRepository
{
    protected User $user;
    public ?int $length = null;
    public ?bool $throw = null;
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function paginate(int $length = 10): self
    {
        $this->length = $length;
        return $this;
    }

    public function throw(): self
    {
        $this->throw = true;
        return $this;
    }

    /**
     * Show resources
     *
     * @param array $request
     * @param ?string $roleName
     * @return \Illuminate\Database\Eloquent\Collection|\Illuminate\Pagination\LengthAwarePaginator
     */
    public function all(array $request, ?string $roleName = null): \Illuminate\Database\Eloquent\Collection|\Illuminate\Pagination\LengthAwarePaginator
    {
        $query = $this->user
            ->when($request, function ($query) use ($request) {
                foreach ($request as $key => $value) {
                    $query->when(is_array($value), function ($query) use ($key, $value) {
                        $query->whereIn($key, $value);
                    }, function ($query) use ($key, $value) {
                        $query->where($key, $value);
                    });
                }
            })
            ->when($roleName, function ($query) use ($roleName) {
                $query->when($roleName == 'operator', function ($query) {
                    $query->operator();
                });
            });
        return $this->length ? $query->paginate($this->length) : $query->get();
    }

    /**
     * Show a resource
     *
     * @param array $request
     * @return mixed
     */
    public function show(array $request)
    {
        $query = $this->user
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