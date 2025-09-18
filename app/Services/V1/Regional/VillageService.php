<?php

namespace App\Services\V1\Regional;

use App\Models\District;
use App\Repositories\V1\VillageRepository;
use Illuminate\Support\Arr;

class VillageService
{
    protected VillageRepository $villageRepository;
    public function __construct(VillageRepository $villageRepository)
    {
        $this->villageRepository = $villageRepository;
    }

    /**
     *
     * @param array $request
     * @param District $district
     * @return array
     */
    public function __invoke(array $request, District $district): array
    {
        $villageRepository = $this->villageRepository;
        if (isset($request['search'])) {
            $villageRepository = $villageRepository->search(['code', 'name'], $request['search']);
        }
        $where = Arr::except($request, ['search']);
        $where['district_code'] = $district->code;
        return $villageRepository->all($where)->toArray();
    }
}