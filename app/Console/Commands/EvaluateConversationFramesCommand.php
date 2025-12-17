<?php

namespace App\Console\Commands;

use App\Jobs\EvaluateConversationFramesJob;
use Illuminate\Console\Command;

class EvaluateConversationFramesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'frames:evaluate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manually evaluate conversation frames (runs EvaluateConversationFramesJob)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Evaluating conversation frames...');

        $sessionRepository = app(\App\Domain\Repositories\ConversationSessionRepositoryInterface::class);
        $messageRepository = app(\App\Domain\Repositories\MessageRepositoryInterface::class);
        
        // Debug: Ver todas las sesiones
        $allSessions = \App\Models\ConversationSession::all();
        $this->info("Total sessions found: {$allSessions->count()}");
        
        foreach ($allSessions as $session) {
            $this->line("  - User ID: {$session->user_id}, Last message: {$session->last_message_at}, Count: {$session->messages_without_frame_count}, Processing: " . ($session->is_being_processed ? 'yes' : 'no'));
        }
        
        // Recalcular contadores de mensajes sin frame para todas las sesiones
        foreach ($allSessions as $session) {
            $session->recalculateMessageCount();
        }
        
        // Resetear sesiones que quedaron marcadas como procesando (stuck)
        $stuckSessions = \App\Models\ConversationSession::where('is_being_processed', true)
            ->where('last_message_at', '<', now()->subMinutes(5))
            ->get();
        
        if ($stuckSessions->count() > 0) {
            $this->warn("Found {$stuckSessions->count()} stuck session(s), resetting...");
            foreach ($stuckSessions as $session) {
                $sessionRepository->markAsNotProcessing($session->user_id);
                $this->line("  - Reset user {$session->user_id}");
            }
        }
        
        // Buscar sesiones inactivas
        $sessions = $sessionRepository->findInactive(1);
        $this->info("Inactive sessions (>1 min): {$sessions->count()}");
        
        foreach ($sessions as $session) {
            $messages = $messageRepository->findUnframed($session->user_id);
            $this->line("  - User {$session->user_id}: {$messages->count()} unframed messages");
        }
        
        // Verificar frames creados
        $totalFrames = \App\Models\ContextFrame::where('user_id', 1)->count();
        $this->info("Total context frames for user 1: {$totalFrames}");

        dispatch_sync(new EvaluateConversationFramesJob(
            $sessionRepository,
            $messageRepository,
            app(\App\Application\UseCases\Frames\EvaluateConversationUseCase::class)
        ));

        $this->info('Done!');

        return Command::SUCCESS;
    }
}
