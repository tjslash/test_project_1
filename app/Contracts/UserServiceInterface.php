<?php

namespace App\Contracts;

use App\DTO\UserDTO;
use Illuminate\Support\Collection;

interface UserServiceInterface
{
    /**
     * Register a new user
     */
    public function register(UserDTO $userDTO): UserDTO;

    /**
     * Check if nickname exists
     */
    public function nicknameExists(string $nickname): bool;

    /**
     * Get user by nickname
     */
    public function getUser(string $nickname): ?UserDTO;

    /**
     * Get all users
     */
    public function getAllUsers(): Collection;

    /**
     * Clean old users
     */
    public function cleanOldUsers(int $minutes): int;
}
