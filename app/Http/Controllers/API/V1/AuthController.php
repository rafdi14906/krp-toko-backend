<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\MenuHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class AuthController extends Controller
{
    /**
     *
     * @param Request $request
     * @return JsonResponse
     * @throws InvalidArgumentException
     * @throws BindingResolutionException
     * @throws UnauthorizedHttpException
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth()->attempt($credentials)) {
            throw new UnauthorizedHttpException('Bearer', 'Unauthorized');
        }

        $menus = MenuHelper::getAccessibleMenus();
        $user = auth()->user();
        $user->getPermissionsViaRoles();
        $user->getRoleNames();
        // dd($permissions, $user, $user->getPermissionsViaRoles()->toArray());

        $tokenResponse = $this->respondWithToken($token);

        return $this->success([
            'token' => $tokenResponse,
            'user' => $user,
            'menus' => $menus,
        ]);
    }

    /**
     *
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function me()
    {
        $user = auth()->user();
        $user->getRoleNames();
        return $this->success(auth()->user()->toArray());
    }

    /**
     *
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function logout()
    {
        auth()->logout();
        return $this->success(null, 204);
    }

    /**
     *
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function refresh()
    {
        $tokenResponse = $this->respondWithToken(auth()->refresh());
        return $this->success($tokenResponse);
    }

    /**
     *
     * @param mixed $token
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    protected function respondWithToken($token)
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ];
    }
}
