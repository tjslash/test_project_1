<?php

namespace Tests\Feature\Api\V1;

use App\Contracts\UserServiceInterface;
use App\DTO\UserDTO;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    protected UserServiceInterface $userService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userService = $this->mock(UserServiceInterface::class);
        $this->app->instance(UserServiceInterface::class, $this->userService);
    }

    #[Test]
    public function it_can_register_a_user()
    {
        $userData = [
            'nickname' => 'john_doe',
            'avatar' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ];

        $this->userService->shouldReceive('nicknameExists')
            ->with('john_doe')
            ->once()
            ->andReturn(false);

        $this->userService->shouldReceive('register')
            ->once()
            ->with(\Mockery::type(UserDTO::class))
            ->andReturnUsing(function ($dto) {
                return new UserDTO(
                    nickname: $dto->nickname,
                    avatar: $dto->avatar,
                    createdAt: now()->timestamp
                );
            });

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'User registered successfully',
            ]);
    }

    #[Test]
    public function it_validates_required_fields()
    {
        $response = $this->postJson('/api/v1/register', []);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nickname', 'avatar']);
    }

    #[Test]
    public function it_validates_avatar_format()
    {
        $this->userService->shouldReceive('nicknameExists')
            ->with('john_doe')
            ->once()
            ->andReturn(false);

        $response = $this->postJson('/api/v1/register', [
            'nickname' => 'john_doe',
            'avatar' => 'invalid_avatar_format',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['avatar']);
    }

    #[Test]
    public function it_returns_error_when_nickname_already_exists()
    {
        $userData = [
            'nickname' => 'existing_user',
            'avatar' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ];

        $this->userService->shouldReceive('nicknameExists')
            ->with('existing_user')
            ->once()
            ->andReturn(true);

        $this->userService->shouldReceive('register')->never();

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nickname']);
    }

    #[Test]
    public function it_handles_service_exceptions()
    {
        $userData = [
            'nickname' => 'john_doe',
            'avatar' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ];

        $this->userService->shouldReceive('nicknameExists')
            ->with('john_doe')
            ->once()
            ->andReturn(false);

        $this->userService->shouldReceive('register')
            ->once()
            ->andThrow(new \Exception('Database error'));

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(500)
            ->assertJson([
                'message' => 'Database error',
            ]);
    }

    #[Test]
    public function it_respects_rate_limiting()
    {
        // Настраиваем мок для всех 5 успешных запросов
        for ($i = 0; $i < 5; $i++) {
            $nickname = "user{$i}";

            $this->userService->shouldReceive('nicknameExists')
                ->with($nickname)
                ->once()
                ->andReturn(false);

            $this->userService->shouldReceive('register')
                ->once()
                ->with(\Mockery::type(UserDTO::class))
                ->andReturn(new UserDTO($nickname, 'avatar'));
        }

        // 5 успешных запросов
        for ($i = 0; $i < 5; $i++) {
            $response = $this->postJson('/api/v1/register', [
                'nickname' => "user{$i}",
                'avatar' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
            ]);
            $response->assertStatus(201);
        }

        // 6-й запрос должен быть ограничен
        $response = $this->postJson('/api/v1/register', [
            'nickname' => 'user5',
            'avatar' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ]);

        $response->assertStatus(429);
    }
}
