<?php

namespace App\Jobs;

use App\Application\UseCases\Frames\EvaluateConversationUseCase;
use App\Domain\Repositories\ConversationSessionRepositoryInterface;
use App\Domain\Repositories\MessageRepositoryInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class EvaluateConversationFramesJob implements ShouldQueue
{
    use Queueable;

    public function handle(
        ConversationSessionRepositoryInterface $sessionRepository,
        MessageRepositoryInterface $messageRepository,
        EvaluateConversationUseCase $evaluateUseCase
    ): void {

        // Buscar sesiones inactivas (> 1 minuto para testing)
        $sessions = $sessionRepository->findInactive(1);
        
        Log::info('EvaluateConversationFramesJob started', [
            'sessions_found' => $sessions->count(),
        ]);

        foreach ($sessions as $session) {
            try {
                Log::info('Processing session', [
                    'user_id' => $session->user_id,
                    'last_message_at' => $session->last_message_at,
                    'messages_count' => $session->messages_without_frame_count,
                ]);

                // Marcar como procesando
                $sessionRepository->markAsProcessing($session->user_id);

                // Obtener mensajes sin frame
                $messages = $messageRepository->findUnframed($session->user_id);
                
                Log::info('Unframed messages found', [
                    'user_id' => $session->user_id,
                    'messages_count' => $messages->count(),
                ]);

                if ($messages->isEmpty()) {
                    Log::info('No unframed messages, resetting count', [
                        'user_id' => $session->user_id,
                    ]);
                    $session->resetMessageCount();
                    continue;
                }

                // Evaluar y crear frame si tiene valor
                Log::info('Evaluating conversation', [
                    'user_id' => $session->user_id,
                    'messages_count' => $messages->count(),
                ]);
                
                // Convertir Collection a array de objetos Message (no toArray() que convierte a arrays)
                $messagesArray = $messages->all();
                $frame = $evaluateUseCase->execute($session->user_id, $messagesArray);
                
                if ($frame) {
                    Log::info('Frame created successfully', [
                        'user_id' => $session->user_id,
                        'frame_id' => $frame->id,
                    ]);
                    // Solo resetear contador si se creó el frame
                    $session->resetMessageCount();
                } else {
                    Log::info('No frame created (conversation had no value)', [
                        'user_id' => $session->user_id,
                    ]);
                    // NO resetear el contador si no se creó frame, para que pueda intentarse de nuevo
                    // Solo desmarcar como procesando
                    $sessionRepository->markAsNotProcessing($session->user_id);
                }

            } catch (\Exception $e) {
                Log::error('Error evaluating conversation frames', [
                    'user_id' => $session->user_id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

                $sessionRepository->markAsNotProcessing($session->user_id);
            }
        }
        
        Log::info('EvaluateConversationFramesJob completed');
    }
}
