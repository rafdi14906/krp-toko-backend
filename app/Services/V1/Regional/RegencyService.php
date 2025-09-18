<?php

namespace App\Services\V1\Regional;

use App\Models\Province;
use App\Repositories\V1\RegencyRepository;
use Illuminate\Support\Arr;

class RegencyService
{
    protected RegencyRepository $regencyRepository;
    public function __construct(RegencyRepository $regencyRepository)
    {
        $this->regencyRepository = $regencyRepository;
    }

    /**
     *
     * @param array $request
     * @param Province $province
     * @return array
     */
    public function __invoke(array $request, Province $province): array
    {
        $regencyRepository = $this->regencyRepository;
        if (isset($request['search'])) {
            $regencyRepository = $regencyRepository->search(['code', 'name'], $request['search']);
        }
        $where = Arr::except($request, ['search']);
        $where['province_code'] = $province->code;
        return $regencyRepository->all($where)->toArray();
    }
}