<?php

namespace App\Services\V1\ChartOfAccount;

use App\Repositories\V1\ChartOfAccountRepository;
use Illuminate\Support\Arr;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class IndexService
{
    protected ChartOfAccountRepository $coaRepository;
    public function __construct(ChartOfAccountRepository $coaRepository)
    {
        $this->coaRepository = $coaRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    public function __invoke(array $request): array
    {
        $where = Arr::except($request, ['length', 'page']);
        if (isset($request['length'])) {
            $data = $this->paginate($where, $request['length'], $request['page']);
        } else {
            $data = $this->all($where);
        }
        return $data;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    protected function all(array $request): array
    {
        return $this->coaRepository
            ->with(['children'])
            ->all($request)
            ->toArray();
    }

    /**
     *
     * @param array $request
     * @param int $length
     * @return array
     */
    protected function paginate(
        array $request,
        int $length = 10,
        int $page = 1
    ): array
    {
        $data = $this->coaRepository
            ->with(['children'])
            ->paginate($length)
            ->all($request);
        $totalData = $data->total();
        $from = ($page * $length - $length) + 1;
        $to = ($page * $length) > $totalData ? $totalData : $page * $length;
        $lastPage = (int) ceil($totalData / $length);
        if ($page > $lastPage) throw new BadRequestHttpException('Invalid page parameter');
        return [
            'items' => $data->items(),
            'meta' => [
                'total' => $totalData,
                'from' => $from,
                'to' => $to,
                'current_page' => $page,
                'last_page' => $lastPage,
                'per_page' => $length,
            ],
        ];
    }
}