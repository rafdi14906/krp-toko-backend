<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Container\BindingResolutionException;
use Symfony\Component\HttpFoundation\Response as HttpFoundationResponse;

trait Response
{
    private ?array $page = null;

    /**
     * Set pagination return
     *
     * @param array $pagination
     * @return Response
     */
    public function setPagination(array $pagination): self
    {
        $this->page = $pagination;
        return $this;
    }
    /**
     * Success response
     *
     * @param null|array $data
     * @param null|int $httpCode
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function success(
        ?array $data = null,
        ?int $httpCode = 200
    )
    {
        $body = [
            'status' => HttpFoundationResponse::$statusTexts[$httpCode] ?? HttpFoundationResponse::HTTP_OK,
            'data' => $data,
        ];
        if ($this->page) {
            $body['meta'] = $this->page;
        }
        return response()->json($body, $httpCode);
    }
}