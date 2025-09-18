<?php

namespace App\Services\V1\Regional;

use App\Models\Country;
use App\Repositories\V1\ProvinceRepository;
use Illuminate\Support\Arr;

class ProvinceService
{
    protected ProvinceRepository $provinceRepository;
    public function __construct(ProvinceRepository $provinceRepository)
    {
        $this->provinceRepository = $provinceRepository;
    }

    /**
     *
     * @param array $request
     * @param Country $country
     * @return array
     */
    public function __invoke(array $request, Country $country): array
    {
        $provinceRepository = $this->provinceRepository;
        if (isset($request['search'])) {
            $provinceRepository = $provinceRepository->search(['code', 'name'], $request['search']);
        }
        $where = Arr::except($request, ['search']);
        $where['country_code'] = $country->code;
        return $provinceRepository->all($where)->toArray();
    }
}