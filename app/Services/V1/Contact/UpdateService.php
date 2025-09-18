<?php

namespace App\Services\V1\Contact;

use App\Repositories\V1\ContactRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class UpdateService
{
    protected ContactRepository $contactRepository;
    public function __construct(ContactRepository $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    /**
     *
     * @param array $request
     * @param array $where
     * @return array
     */
    public function __invoke(array $request, array $where): array
    {
        $contactRequest = Arr::except($request, ['types', 'detail']);
        $detailRequest = $request['detail'] ?? null;
        $typesRequest = Arr::flatten(Arr::only($request, 'types'), 1);
        return DB::transaction(function () use ($contactRequest, $detailRequest, $typesRequest, $where) {
            $contact = $this->contactRepository->update($contactRequest, $where);
            $contact->types()->detach();
            $contact->types()->attach($typesRequest);
            if ($detailRequest) {
                $contact->detail()->update($detailRequest);
            }

            return $this->contactRepository
                ->with(['types', 'detail'])
                ->throw()
                ->show(['id' => $contact->id])
                ->toArray();
        });
    }
}