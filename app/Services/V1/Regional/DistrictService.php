<?php

namespace App\Services\V1\Regional;

use App\Models\Regency;
use App\Repositories\V1\DistrictRepository;
use Illuminate\Support\Arr;

class DistrictService
{
    protected DistrictRepository $districtRepository;
    public function __construct(DistrictRepository $districtRepository)
    {
        $this->districtRepository = $districtRepository;
    }

    /**
     *
     * @param array $request
     * @param Regency $regency
     * @return array
     */
    public function __invoke(array $request, Regency $regency): array
    {
        $districtRepository = $this->districtRepository;
        if (isset($request['search'])) {
            $districtRepository = $districtRepository->search(['code', 'name'], $request['search']);
        }
        $where = Arr::except($request, ['search']);
        $where['regency_code'] = $regency->code;
        return $districtRepository->all($where)->toArray();
    }
}