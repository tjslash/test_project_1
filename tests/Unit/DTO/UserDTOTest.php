<?php

namespace Tests\Unit\DTO;

use App\DTO\UserDTO;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserDTOTest extends TestCase
{
    #[Test]
    public function it_creates_dto_from_request()
    {
        $request = new Request([
            'nickname' => 'john_doe',
            'avatar' => 'base64_image_data',
        ]);

        $dto = UserDTO::fromRequest($request);

        $this->assertEquals('john_doe', $dto->nickname);
        $this->assertEquals('base64_image_data', $dto->avatar);
        $this->assertNotNull($dto->createdAt);
    }

    #[Test]
    public function it_creates_dto_from_redis_data()
    {
        $redisData = [
            'nickname' => 'john_doe',
            'avatar' => 'base64_image_data',
            'created_at' => '1234567890',
        ];

        $dto = UserDTO::fromRedis($redisData);

        $this->assertEquals('john_doe', $dto->nickname);
        $this->assertEquals('base64_image_data', $dto->avatar);
        $this->assertEquals(1234567890, $dto->createdAt);
    }

    #[Test]
    public function it_converts_dto_to_array()
    {
        $dto = new UserDTO(
            nickname: 'john_doe',
            avatar: 'base64_image_data',
            createdAt: 1234567890,
        );

        $array = $dto->toArray();

        $this->assertEquals([
            'nickname' => 'john_doe',
            'avatar' => 'base64_image_data',
            'created_at' => 1234567890,
        ], $array);
    }

    #[Test]
    public function it_formats_created_at_correctly()
    {
        $dto = new UserDTO(
            nickname: 'john_doe',
            avatar: 'base64_image_data',
            createdAt: 1234567890
        );

        $this->assertEquals('2009-02-13 23:31:30', $dto->getFormattedCreatedAt());

        $dtoWithoutDate = new UserDTO(
            nickname: 'john_doe',
            avatar: 'base64_image_data'
        );

        $this->assertNull($dtoWithoutDate->getFormattedCreatedAt());
    }
}
