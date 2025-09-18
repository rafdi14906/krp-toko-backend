<?php

namespace App\Services\V1\Contact;

use App\Repositories\V1\ContactRepository;

class ShowService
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
        return $this->contactRepository
            ->with(['detail', 'types'])
            ->throw()
            ->show($request)
            ->toArray();
    }
}