<?php

namespace App\Http\Controllers\API\V1;

use App\Models\Country;
use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Services\V1\Regional\VillageService;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VillageController extends Controller
{
    protected VillageService $villageService;
    public function __construct(VillageService $villageService)
    {
        $this->villageService = $villageService;
    }

    /**
     *
     * @param Request $request
     * @param Country $country
     * @param Province $province
     * @param Regency $regency
     * @param District $district
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function indexByDistrict(
        Request $request,
        Country $country,
        Province $province,
        Regency $regency,
        District $district
    ): JsonResponse
    {
        $data = ($this->villageService)($request->validate([
            'code' => 'nullable',
            'name' => 'nullable',
            'search' => 'nullable',
        ]), $district);
        return $this->success($data);
    }
}
