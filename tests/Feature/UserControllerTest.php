<?php

namespace Tests\Feature;

use App\Contracts\UserServiceInterface;
use App\DTO\UserDTO;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    protected UserServiceInterface $userService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userService = $this->mock(UserServiceInterface::class);
    }

    #[Test]
    public function it_displays_list_of_users()
    {
        $users = new Collection([
            new UserDTO('john_doe', 'avatar1', 1234567890),
            new UserDTO('jane_doe', 'avatar2', 1234567891),
        ]);

        $this->userService->shouldReceive('getAllUsers')
            ->once()
            ->andReturn($users);

        $response = $this->get('/users');

        $response->assertStatus(200);
        $response->assertSee('john_doe');
        $response->assertSee('jane_doe');
    }

    #[Test]
    public function it_shows_empty_list_when_no_users()
    {
        $this->userService->shouldReceive('getAllUsers')
            ->once()
            ->andReturn(new Collection);

        $response = $this->get('/users');

        $response->assertStatus(200);
        $response->assertSee('Registered Users');
    }
}
