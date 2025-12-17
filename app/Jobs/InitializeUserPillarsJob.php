<?php

namespace App\Jobs;

use App\Application\UseCases\Pillars\InitializeUserPillarsUseCase;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class InitializeUserPillarsJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private int $userId
    ) {}

    public function handle(InitializeUserPillarsUseCase $useCase): void
    {
        $useCase->execute($this->userId);
    }
}
