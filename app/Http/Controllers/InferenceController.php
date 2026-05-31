<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InferenceController extends Controller
{
    /**
     * Run inference on the given text using the specified model
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function infer(Request $request)
    {
        $request->validate([
            'model' => 'required|in:llama,gemma,qwen',
            'text' => 'required|string|max:1000',
        ]);

        $model = $request->input('model');
        $text = $request->input('text');

        try {
            // Call the Python inference server
            $result = $this->callInferenceServer($model, $text);

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Inference error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Inference failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Call the Python inference server running on localhost:5000
     *
     * @param string $model
     * @param string $text
     * @return array
     */
    private function callInferenceServer(string $model, string $text): array
    {
        $serverUrl = config('app.inference_server_url', 'http://localhost:5000');
        $endpoint = "{$serverUrl}/infer/{$model}";

        $startTime = microtime(true);

        // Prepare the request
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $endpoint,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode(['text' => $text]),
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        $inferenceMs = (int)((microtime(true) - $startTime) * 1000);

        if ($curlError) {
            throw new \Exception("cURL error: {$curlError}");
        }

        if ($httpCode !== 200) {
            throw new \Exception("Server returned status {$httpCode}");
        }

        $data = json_decode($response, true);

        if (!is_array($data)) {
            throw new \Exception("Invalid response format from inference server");
        }

        // Ensure required fields exist
        return [
            'tokens' => $data['tokens'] ?? [],
            'labels' => $data['labels'] ?? [],
            'confidence' => $data['confidence'] ?? array_fill(0, count($data['tokens'] ?? []), null),
            'inference_ms' => $inferenceMs,
        ];
    }
}
