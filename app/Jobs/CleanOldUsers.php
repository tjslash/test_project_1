<?php

namespace App\Jobs;

use App\Contracts\UserServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CleanOldUsers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected $minutes = 60)
    {
        $this->minutes = $minutes;
    }

    public function handle(UserServiceInterface $userService): void
    {
        $userService->cleanOldUsers($this->minutes);
    }
}
