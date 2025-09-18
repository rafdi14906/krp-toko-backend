<?php

namespace App\Services\V1\Regional;

use App\Repositories\V1\CountryRepository;
use Illuminate\Support\Arr;

class CountryService
{
    protected CountryRepository $countryRepository;
    public function __construct(CountryRepository $countryRepository)
    {
        $this->countryRepository = $countryRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    public function __invoke(array $request): array
    {
        $countryRepository = $this->countryRepository;
        if (isset($request['search'])) {
            $countryRepository = $countryRepository->search(['code', 'name'], $request['search']);
        }
        return $countryRepository->all(Arr::except($request, ['search']))->toArray();
    }
}