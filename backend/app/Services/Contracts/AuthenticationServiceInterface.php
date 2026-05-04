<?php

namespace App\Services\Contracts;

use App\Data\ProfileData;
use App\Data\RegisterData;
use App\Models\User;

interface AuthenticationServiceInterface
{
    public function login(string $email, string $password): array;

    public function logout(): bool;

    public function register(RegisterData $data): array;

    public function updateProfile(User $user, ProfileData $data): User;
}
