<?php

namespace App\Services\V1\Contact;

use App\Repositories\V1\ContactRepository;
use Illuminate\Support\Arr;

class IndexService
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
        if (isset($request['length'])) {
            $data = $this->paginate(
                Arr::except($request, ['page', 'length', 'type']),
                $request['length'],
                $request['page'],
                $request['type'] ?? null
            );
        } else {
            $data = $this->all(Arr::except($request, ['page', 'length', 'type']), $request['type'] ?? null);
        }
        return $data;
    }

    /**
     *
     * @param array $request
     * @param ?string $contactType
     * @return array
     */
    protected function all(array $request, ?string $contactType = null): array
    {
        $where = Arr::except($request, ['has_outstanding_po']);
        switch ($contactType) {
            case 'customer':
                $data = $this->contactRepository->with(['detail', 'types'])->customers($where);
                break;
            case 'employee':
                $data = $this->contactRepository->with(['detail', 'types'])->employees($where);
                break;
            case 'other':
                $data = $this->contactRepository->with(['detail', 'types'])->others($where);
                break;
            case 'vendor':
                $hasOutstandingPO = null;
                if (isset($request['has_outstanding_po']) && $request['has_outstanding_po'] === true) {
                    $hasOutstandingPO = true;
                } elseif (isset($request['has_outstanding_po']) && $request['has_outstanding_po'] === false) {
                    $hasOutstandingPO = false;
                }
                $data = $this->contactRepository->with(['detail', 'types'])->vendors($where, $hasOutstandingPO);
                break;
            default:
                $data = $this->contactRepository->with(['detail', 'types'])->all($where);
                break;
        }
        return $data->toArray();
    }

    /**
     *
     * @param array $request
     * @param int $length
     * @param int $page
     * @param ?string $contactType
     * @return array
     */
    protected function paginate(array $request, int $length = 10, int $page = 1, ?string $contactType = null): array
    {
        switch ($contactType) {
            case 'customer':
                $data = $this->contactRepository
                    ->with(['detail', 'types'])
                    ->paginate($length)
                    ->customers($request);
                break;
            case 'employee':
                $data = $this->contactRepository
                    ->with(['detail', 'types'])
                    ->paginate($length)
                    ->employees($request);
                break;
            case 'other':
                $data = $this->contactRepository
                    ->with(['detail', 'types'])
                    ->paginate($length)
                    ->others($request);
                break;
            case 'vendor':
                $data = $this->contactRepository
                    ->with(['detail', 'types'])
                    ->paginate($length)
                    ->vendors($request);
                break;
            default:
                $data = $this->contactRepository
                    ->with(['detail', 'types'])
                    ->paginate($length)
                    ->all($request);
                break;
        }
        $totalData = $data->total();
        return [
            'items' => $data->items(),
            'meta' => [
                'total' => $totalData,
                'from' => ($page * $length - $length) + 1,
                'to' => ($page * $length) > $totalData ? $totalData : $page * $length,
                'current_page' => (int) $page,
                'last_page' => (int) ceil($totalData / $length),
                'per_page' => (int) $page,
            ],
        ];
    }
}
