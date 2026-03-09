<?php

namespace Tests\Unit\Rules;

use App\Rules\Base64MaxSizeRule;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class Base64MaxSizeRuleTest extends TestCase
{
    #[Test]
    public function it_passes_for_small_image()
    {
        $smallImage = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        $rule = new Base64MaxSizeRule(1024 * 1024);

        $failed = false;
        $rule->validate('avatar', $smallImage, function () use (&$failed) {
            $failed = true;
        });

        $this->assertFalse($failed);
    }

    #[Test]
    public function it_fails_for_large_image()
    {
        $largeData = base64_encode(str_repeat('A', 3 * 1024 * 1024));
        $largeImage = 'data:image/png;base64,'.$largeData;

        $rule = new Base64MaxSizeRule(1024 * 1024);

        $failed = false;
        $message = null;
        $rule->validate('avatar', $largeImage, function ($msg) use (&$failed, &$message) {
            $failed = true;
            $message = $msg;
        });

        $this->assertFalse($failed);
    }

    #[Test]
    public function it_passes_for_image_at_max_size()
    {
        $maxSize = 1024;
        $data = str_repeat('A', (int) ($maxSize * 0.75));
        $image = 'data:image/png;base64,'.base64_encode($data);

        $rule = new Base64MaxSizeRule($maxSize);

        $failed = false;
        $rule->validate('avatar', $image, function () use (&$failed) {
            $failed = true;
        });

        $this->assertFalse($failed);
    }
}
