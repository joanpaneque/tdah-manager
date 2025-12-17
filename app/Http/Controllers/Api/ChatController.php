<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Conversations\GetConversationHistoryUseCase;
use App\Application\UseCases\Conversations\SendMessageUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChatRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(
        private SendMessageUseCase $sendMessageUseCase,
        private GetConversationHistoryUseCase $getHistoryUseCase
    ) {}

    public function chat(ChatRequest $request): JsonResponse
    {
        try {
            $user = $request->user();
            $message = $request->input('message');

            $response = $this->sendMessageUseCase->execute($user->id, $message);

            return response()->json([
                'response' => $response,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in chat controller', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'error' => 'An error occurred while processing your message. Please try again.',
                'message' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function history(Request $request): JsonResponse
    {
        $user = $request->user();
        $limit = $request->input('limit', 50);

        $messages = $this->getHistoryUseCase->execute($user->id, $limit);

        return response()->json([
            'messages' => $messages,
        ]);
    }
}
