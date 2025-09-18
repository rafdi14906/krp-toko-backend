<?php

namespace App\Services\V1\Contact;

use App\Repositories\V1\ContactRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class StoreService
{
    protected ContactRepository $contactRepository;
    public function __construct(ContactRepository $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    public function __invoke(array $request): array
    {
        $contactRequest = Arr::except($request, ['types', 'detail']);
        $detailRequest = $request['detail'] ?? null;
        $typesRequest = Arr::flatten(Arr::only($request, 'types'), 1);
        return DB::transaction(function () use ($contactRequest, $detailRequest, $typesRequest) {
            $contact = $this->contactRepository->store($contactRequest);
            $contact->types()->attach($typesRequest);
            if ($detailRequest) {
                $contact->detail()->create($detailRequest);
            }

            return $this->contactRepository
                ->with(['types', 'detail'])
                ->throw()
                ->show(['id' => $contact->id])
                ->toArray();
        });
    }
}