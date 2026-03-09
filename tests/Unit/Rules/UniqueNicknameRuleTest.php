<?php

namespace Tests\Unit\Rules;

use App\Contracts\UserServiceInterface;
use App\Rules\UniqueNicknameRule;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UniqueNicknameRuleTest extends TestCase
{
    protected UniqueNicknameRule $rule;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userService = $this->mock(UserServiceInterface::class);
        $this->rule = new UniqueNicknameRule($this->userService);

    }

    #[Test]
    public function it_passes_when_nickname_is_unique()
    {
        $this->userService->shouldReceive('nicknameExists')
            ->with('new_user')
            ->once()
            ->andReturn(false);

        $failed = false;
        $this->rule->validate('nickname', 'new_user', function ($message) use (&$failed) {
            $failed = true;
        });

        $this->assertFalse($failed);
    }

    #[Test]
    public function it_fails_when_nickname_already_exists()
    {
        $this->userService->shouldReceive('nicknameExists')
            ->with('existing_user')
            ->once()
            ->andReturn(true);

        $failed = false;
        $message = null;
        $this->rule->validate('nickname', 'existing_user', function ($msg) use (&$failed, &$message) {
            $failed = true;
            $message = $msg;
        });

        $this->assertTrue($failed, 'Validation should fail when nickname exists');
        $this->assertEquals('The :attribute has already been taken.', $message);
    }
}
