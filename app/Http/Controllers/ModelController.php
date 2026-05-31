<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ModelController extends Controller
{
    /**
     * Get statistics for all available models
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function stats()
    {
        try {
            $statsFile = storage_path('app/model_stats.json');

            if (!file_exists($statsFile)) {
                return response()->json([
                    'error' => 'Model statistics file not found'
                ], 404);
            }

            $stats = json_decode(file_get_contents($statsFile), true);

            return response()->json($stats);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve model statistics',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
