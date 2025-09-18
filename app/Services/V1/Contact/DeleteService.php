<?php

namespace App\Services\V1\Contact;

use App\Repositories\V1\ContactRepository;

class DeleteService
{
    protected ContactRepository $contactRepository;
    public function __construct(ContactRepository $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    /**
     *
     * @param array $request
     * @return void
     */
    public function __invoke(array $request): void
    {
        $this->contactRepository->delete($request);
    }
}