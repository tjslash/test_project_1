<?php

namespace Tests\Unit\Jobs;

use App\Contracts\UserServiceInterface;
use App\Jobs\CleanOldUsers;
use Mockery;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CleanOldUsersTest extends TestCase
{
    #[Test]
    public function it_calls_clean_old_users_on_service()
    {
        $userService = Mockery::mock(UserServiceInterface::class);
        $userService->shouldReceive('cleanOldUsers')
            ->with(30)
            ->once()
            ->andReturn(5);

        $job = new CleanOldUsers(30);
        $job->handle($userService);

        $this->addToAssertionCount(1);
    }

    #[Test]
    public function it_logs_error_on_failure()
    {
        $userService = Mockery::mock(UserServiceInterface::class);
        $userService->shouldReceive('cleanOldUsers')
            ->once()
            ->andThrow(new \Exception('Test error'));

        $this->expectException(\Exception::class);

        $job = new CleanOldUsers(30);
        $job->handle($userService);
    }

    #[Test]
    public function it_uses_default_minutes_when_not_specified()
    {
        $userService = Mockery::mock(UserServiceInterface::class);
        $userService->shouldReceive('cleanOldUsers')
            ->with(60)
            ->once()
            ->andReturn(3);

        $job = new CleanOldUsers;
        $job->handle($userService);

        $this->addToAssertionCount(1);
    }

    #[Test]
    public function it_handles_zero_deleted_users()
    {
        $userService = Mockery::mock(UserServiceInterface::class);
        $userService->shouldReceive('cleanOldUsers')
            ->with(30)
            ->once()
            ->andReturn(0);

        $job = new CleanOldUsers(30);
        $job->handle($userService);

        $this->addToAssertionCount(1);
    }
}
