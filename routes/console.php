<?php

use App\Jobs\EvaluateConversationFramesJob;
use App\Jobs\GenerateProactiveSuggestionsJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    dispatch(new EvaluateConversationFramesJob(
        app(\App\Domain\Repositories\ConversationSessionRepositoryInterface::class),
        app(\App\Domain\Repositories\MessageRepositoryInterface::class),
        app(\App\Application\UseCases\Frames\EvaluateConversationUseCase::class)
    ));
})->everyFiveMinutes();

Schedule::call(function () {
    dispatch(new GenerateProactiveSuggestionsJob());
})->hourly();
