<?php

namespace App\DTO;

use Illuminate\Http\Request;

class UserDTO
{
    public function __construct(
        public readonly string $nickname,
        public readonly string $avatar,
        public readonly ?int $createdAt = null,
    ) {}

    /**
     * Create DTO from request
     */
    public static function fromRequest(Request $request): self
    {
        return new self(
            nickname: $request->nickname,
            avatar: $request->avatar,
            createdAt: now()->timestamp
        );
    }

    /**
     * Create DTO from Redis data
     */
    public static function fromRedis(array $data): self
    {
        return new self(
            nickname: $data['nickname'] ?? '',
            avatar: $data['avatar'] ?? '',
            createdAt: isset($data['created_at']) ? (int) $data['created_at'] : null,
        );
    }

    /**
     * Convert DTO to array for Redis storage
     */
    public function toArray(): array
    {
        return [
            'nickname' => $this->nickname,
            'avatar' => $this->avatar,
            'created_at' => $this->createdAt ?? now()->timestamp,
        ];
    }

    /**
     * Get formatted created date
     */
    public function getFormattedCreatedAt(): ?string
    {
        return $this->createdAt
            ? date('Y-m-d H:i:s', $this->createdAt)
            : null;
    }
}
