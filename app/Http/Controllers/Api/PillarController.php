<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Pillars\GetFramesByPillarUseCase;
use App\Application\UseCases\Pillars\GetPillarTreeUseCase;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PillarController extends Controller
{
    public function __construct(
        private GetPillarTreeUseCase $getTreeUseCase,
        private GetFramesByPillarUseCase $getFramesByPillarUseCase
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $tree = $this->getTreeUseCase->execute($user->id);

        return response()->json([
            'pillars' => $tree,
        ]);
    }

    public function show(Request $request, int $pillarId): JsonResponse
    {
        $user = $request->user();
        $frames = $this->getFramesByPillarUseCase->execute($pillarId, $user->id);

        return response()->json([
            'frames' => $frames,
        ]);
    }
}
