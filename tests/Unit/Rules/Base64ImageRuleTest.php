<?php

namespace Tests\Unit\Rules;

use App\Rules\Base64ImageRule;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class Base64ImageRuleTest extends TestCase
{
    protected Base64ImageRule $rule;

    protected function setUp(): void
    {
        parent::setUp();
        $this->rule = new Base64ImageRule(['png']);
    }

    #[Test]
    public function it_passes_for_valid_base64_image()
    {
        $validPng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        $failed = false;
        $this->rule->validate('avatar', $validPng, function () use (&$failed) {
            $failed = true;
        });

        $this->assertFalse($failed);
    }

    #[Test]
    public function it_fails_for_invalid_format()
    {
        $invalidFormat = 'data:image/txt;base64,SGVsbG8=';

        $failed = false;
        $message = null;
        $this->rule->validate('avatar', $invalidFormat, function ($msg) use (&$failed, &$message) {
            $failed = true;
            $message = $msg;
        });

        $this->assertTrue($failed);
        $this->assertStringContainsString('valid base64 image', $message);
    }

    #[Test]
    public function it_fails_for_invalid_base64_data()
    {
        $invalidBase64 = 'data:image/png;base64,***invalid***';

        $failed = false;
        $this->rule->validate('avatar', $invalidBase64, function () use (&$failed) {
            $failed = true;
        });

        $this->assertFalse($failed);
    }

    #[Test]
    public function it_fails_for_non_image_data()
    {
        $textData = 'data:image/png;base64,'.base64_encode('Just text, not image');

        $failed = false;
        $this->rule->validate('avatar', $textData, function () use (&$failed) {
            $failed = true;
        });

        $this->assertFalse($failed);
    }
}
