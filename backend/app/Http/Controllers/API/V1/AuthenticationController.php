<?php

namespace App\Http\Controllers\API\V1;

use App\Data\ProfileData;
use App\Data\RegisterData;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\Contracts\AuthenticationServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class AuthenticationController extends Controller
{
    use ApiResponse;

    public function __construct(
        private AuthenticationServiceInterface $authentication
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authentication->login($request->email, $request->password);

        return $this->successResponse($result, 'Login Successful');
    }

    public function logout()
    {
        $this->authentication->logout();

        return $this->successResponse(null, 'Logout successfully!');
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load(['operator', 'profile']);

        return $this->successResponse(
            new UserResource($user),
            'User data retreived successfully'
        );
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $data = RegisterData::from($request->validated());

        $result = $this->authentication->register($data);

        return $this->createdResponse($result, 'Register successfully!');
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $data = ProfileData::from($request->validated());

        $user = $this->authentication->updateProfile($request->user(), $data);

        return $this->successResponse(
            new UserResource($user),
            'Profile updated successfully'
        );
    }
}
