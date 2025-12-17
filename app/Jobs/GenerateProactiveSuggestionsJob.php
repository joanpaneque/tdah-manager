<?php

namespace App\Jobs;

use App\Application\UseCases\Pillars\GenerateProactiveSuggestionsUseCase;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateProactiveSuggestionsJob implements ShouldQueue
{
    use Queueable;

    public function handle(GenerateProactiveSuggestionsUseCase $useCase): void
    {
        $users = User::all();

        foreach ($users as $user) {
            try {
                $suggestions = $useCase->execute($user->id);
                
                // Aquí podrías guardar las sugerencias o enviarlas por notificación
                // Por ahora solo las generamos
            } catch (\Exception $e) {
                // Log error pero continúa con otros usuarios
                \Log::error('Error generating proactive suggestions', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
