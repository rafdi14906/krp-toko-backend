<?php

namespace App\Services\V1\User;

use App\Repositories\V1\UserRepository;
use Illuminate\Support\Arr;

class IndexService
{
    protected UserRepository $userRepository;
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    public function __invoke(array $request): array
    {
        if (isset($request['length'])) {
            $data = $this->paginate(Arr::except($request, 'length'), $request['length']);
        } else {
            $data = $this->all($request);
        }
        return $data;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    protected function all(array $request): array
    {
        return $this->userRepository->all($request)->toArray();
    }

    /**
     *
     * @param array $request
     * @param int $length
     * @return array
     */
    protected function paginate(array $request, int $length = 10): array
    {
        $data = $this->userRepository
            ->paginate($length)
            ->all($request);
        $totalData = $data->total();
        return [
            'items' => $data->items(),
            'meta' => [
                'total' => $totalData,
                'from' => ($request['page'] * $request['length'] - $request['length']) + 1,
                'to' => ($request['page'] * $request['length']) > $totalData ? $totalData : $request['page'] * $request['length'],
                'current_page' => (int) $request['page'],
                'last_page' => (int) ceil($totalData / $request['length']),
                'per_page' => (int) $request['page'],
            ],
        ];
    }
}