<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Frames\SearchFramesUseCase;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(
        private SearchFramesUseCase $searchFramesUseCase
    ) {}

    public function search(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = $request->input('query');
        $pillarId = $request->input('pillar_id');
        $limit = $request->input('limit', 5);

        if (!$query) {
            return response()->json(['error' => 'Query is required'], 400);
        }

        $frames = $this->searchFramesUseCase->execute(
            $user->id,
            $query,
            $pillarId ? (int) $pillarId : null,
            $limit
        );

        return response()->json([
            'frames' => $frames,
        ]);
    }
}
