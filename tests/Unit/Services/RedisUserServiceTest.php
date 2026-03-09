<?php

namespace Tests\Unit\Services;

use App\DTO\UserDTO;
use App\Services\RedisUserService;
use Illuminate\Support\Facades\Redis;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RedisUserServiceTest extends TestCase
{
    protected RedisUserService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RedisUserService;
        Redis::flushall();
    }

    protected function tearDown(): void
    {
        Redis::flushall();
        parent::tearDown();
    }

    #[Test]
    public function it_registers_a_user()
    {
        $dto = new UserDTO(
            nickname: 'john_doe',
            avatar: 'base64_image',
        );

        $result = $this->service->register($dto);

        $this->assertEquals('john_doe', $result->nickname);
        $this->assertEquals('base64_image', $result->avatar);
        $this->assertNull($result->createdAt);

        $this->assertEquals(1, Redis::exists('user:john_doe'), 'User key should exist in Redis');
        $this->assertEquals(1, Redis::sismember('users', 'john_doe'), 'User should be in users set');

        $userData = Redis::hgetall('user:john_doe');
        $this->assertEquals('john_doe', $userData['nickname']);
        $this->assertEquals('base64_image', $userData['avatar']);
        $this->assertArrayHasKey('created_at', $userData);
    }

    #[Test]
    public function it_checks_if_nickname_exists()
    {
        $this->assertFalse($this->service->nicknameExists('john_doe'));

        // Create user
        $dto = new UserDTO('john_doe', 'avatar');
        $this->service->register($dto);

        $this->assertTrue($this->service->nicknameExists('john_doe'));
    }

    #[Test]
    public function it_gets_user_by_nickname()
    {
        // Non-existent user
        $user = $this->service->getUser('john_doe');
        $this->assertNull($user);

        // Create user
        $dto = new UserDTO('john_doe', 'avatar', 1234567890);
        $this->service->register($dto);

        $user = $this->service->getUser('john_doe');
        $this->assertNotNull($user);
        $this->assertEquals('john_doe', $user->nickname);
        $this->assertEquals('avatar', $user->avatar);
        $this->assertEquals(1234567890, $user->createdAt);
    }

    #[Test]
    public function it_gets_all_users()
    {
        // No users
        $users = $this->service->getAllUsers();
        $this->assertCount(0, $users);

        // Create users
        $this->service->register(new UserDTO('user1', 'avatar1'));
        $this->service->register(new UserDTO('user2', 'avatar2'));
        $this->service->register(new UserDTO('user3', 'avatar3'));

        $users = $this->service->getAllUsers();
        $this->assertCount(3, $users);
    }

    #[Test]
    public function it_cleans_old_users()
    {
        // Create old user
        $oldTimestamp = now()->subMinutes(30)->timestamp;
        $oldUser = new UserDTO('old_user', 'avatar', $oldTimestamp);
        $this->service->register($oldUser);

        // Create new user
        $newUser = new UserDTO('new_user', 'avatar', now()->timestamp);
        $this->service->register($newUser);

        // Clean users older than 15 minutes
        $this->service->cleanOldUsers(15);

        $this->assertFalse($this->service->nicknameExists('old_user'));
        $this->assertTrue($this->service->nicknameExists('new_user'));
    }
}
