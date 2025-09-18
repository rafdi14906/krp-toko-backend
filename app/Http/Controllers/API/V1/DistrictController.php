<?php

namespace App\Http\Controllers\API\V1;

use App\Models\Country;
use App\Models\Province;
use App\Models\Regency;
use App\Services\V1\Regional\DistrictService;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    protected DistrictService $districtService;
    public function __construct(DistrictService $districtService)
    {
        $this->districtService = $districtService;
    }

    /**
     *
     * @param Request $request
     * @param Country $country
     * @param Province $province
     * @param Regency $regency
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function indexByRegency(
        Request $request,
        Country $country,
        Province $province,
        Regency $regency
    ): JsonResponse
    {
        $data = ($this->districtService)($request->validate([
            'code' => 'nullable',
            'name' => 'nullable',
            'search' => 'nullable',
        ]), $regency);
        return $this->success($data);
    }
}
