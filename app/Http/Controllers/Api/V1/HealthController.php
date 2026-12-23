<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        try {
            DB::select('select 1');
            $database = true;
        } catch (Throwable $e) {
            // Logged for operators; connection details are never returned.
            report($e);
            $database = false;
        }

        return response()->json([
            'data' => [
                'status' => $database ? 'ok' : 'degraded',
                'database' => $database ? 'ok' : 'unavailable',
                'time' => now()->toIso8601String(),
            ],
        ], $database ? 200 : 503)->header('Cache-Control', 'no-store');
    }
}
