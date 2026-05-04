<?php

namespace App\Services;

use App\Data\ProfileData;
use App\Data\RegisterData;
use App\Models\User;
use App\Repositories\ProfileRepository;
use App\Repositories\UserRepository;
use App\Services\Contracts\AuthenticationServiceInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenticationService implements AuthenticationServiceInterface
{
    private int $EXPIRED_IN = 3600;

    public function __construct(
        private UserRepository $userRepository,
        private ProfileRepository $profileRepository,
    ) {}

    public function login(string $email, string $password): array
    {
        if (! Auth::attempt(['email' => $email, 'password' => $password])) {
            throw new AuthenticationException('Invalid Credentials');
        }

        $user = Auth::user();

        return $this->generateTokens($user);
    }

    public function logout(): bool
    {
        $user = Auth::user();

        if (! $user) {
            throw new AuthenticationException;
        }

        $user->currentAccessToken()->delete();

        return true;
    }

    public function register(RegisterData $data): array
    {
        $user = $this->userRepository->create([
            'name' => $data->getFullname(),
            'email' => $data->email,
            'password' => Hash::make($data->password),
        ]);

        $this->profileRepository->create([
            'user_id' => $user->id,
            'lastname' => $data->lastname,
            'firstname' => $data->firstname,
            'middlename' => $data->middlename,
        ]);

        return $this->generateTokens($user);
    }

    public function updateProfile(User $user, ProfileData $data): User
    {
        $profileFields = $data->toArray();

        $user->loadMissing('profile');

        if ($user->profile) {
            $this->profileRepository->update($user->profile->id, $profileFields);
        } else {
            $this->profileRepository->create(array_merge(
                ['user_id' => $user->id],
                $profileFields,
            ));
        }

        $nameKeys = ['firstname', 'middlename', 'lastname'];

        if (array_intersect($nameKeys, array_keys($profileFields))) {
            $profile = $user->profile()->first();

            $name = trim(implode(' ', array_filter([
                $profile->firstname,
                $profile->middlename,
                $profile->lastname,
            ])));

            if ($name !== '') {
                $this->userRepository->update($user->id, ['name' => $name]);
            }
        }

        return $user->fresh(['profile']);
    }

    private function generateTokens(User $user): array
    {
        // Access token — expires in 60 minutes
        $accessToken = $user->createToken('access_token', ['*'], now()->addMinutes(60));

        // Refresh token — expires in 30 days
        $refreshToken = $user->createToken('refresh_token', ['refresh'], now()->addDays(30));

        $this->userRepository->update($user->id, ['last_login_at' => now()]);

        return [
            'user' => $user,
            'access_token' => $accessToken->plainTextToken,
            'refresh_token' => $refreshToken->plainTextToken,
            'expires_in' => $this->EXPIRED_IN, // seconds
        ];
    }
}
