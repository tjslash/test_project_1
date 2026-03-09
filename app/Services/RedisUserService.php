<?php

namespace App\Services;

use App\Contracts\UserServiceInterface;
use App\DTO\UserDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class RedisUserService implements UserServiceInterface
{
    /**
     * @var string Prefix for user keys
     */
    protected string $userPrefix;

    /**
     * @var string Set key for all users
     */
    protected string $usersSet;

    /**
     * @var int User TTL in seconds
     */
    protected int $userTtl;

    public function __construct()
    {
        $this->userPrefix = config('redis-keys.user_prefix', 'user:');
        $this->usersSet = config('redis-keys.users_set', 'users');
        $this->userTtl = config('redis-keys.user_ttl', 3600);
    }

    /**
     * Register a new user
     */
    public function register(UserDTO $userDTO): UserDTO
    {
        Redis::hmset("user:{$userDTO->nickname}", $userDTO->toArray());
        Redis::sadd('users', $userDTO->nickname);

        Log::info('User registered successfully', [
            'nickname' => $userDTO->nickname,
        ]);

        return $userDTO;
    }

    /**
     * Check if nickname exists
     */
    public function nicknameExists(string $nickname): bool
    {
        return Redis::exists("user:{$nickname}");
    }

    /**
     * Get user by nickname
     */
    public function getUser(string $nickname): ?UserDTO
    {
        $data = Redis::hgetall("user:{$nickname}");

        if (empty($data)) {
            return null;
        }

        return UserDTO::fromRedis($data);
    }

    /**
     * Get all users
     */
    public function getAllUsers(): Collection
    {
        $nicknames = Redis::smembers('users');
        $users = collect();

        foreach ($nicknames as $nickname) {
            $user = $this->getUser($nickname);
            if ($user) {
                $users->push($user);
            }
        }

        return $users->sortByDesc('createdAt')->values();
    }

    /**
     * Clean old users
     */
    public function cleanOldUsers(int $minutes): int
    {
        $threshold = now()->subMinutes($minutes)->timestamp;
        $deletedCount = 0;

        $nicknames = Redis::smembers('users');

        foreach ($nicknames as $nickname) {
            $createdAt = Redis::hget("user:{$nickname}", 'created_at');
            if ($createdAt && $createdAt < $threshold) {
                Redis::del("user:{$nickname}");
                Redis::srem('users', $nickname);
                $deletedCount++;
            }
        }

        return $deletedCount;
    }
}
