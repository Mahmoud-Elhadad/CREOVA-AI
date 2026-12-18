<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiSchemaStatic
{
    /**
     * Build a standard JSON API response envelope.
     *
     * @param  array<string, mixed>|null  $data
     * @param  string|array<string, mixed>|null  $error
     */
    public static function Schema(
        int $code,
        bool $status,
        ?array $data = null,
        string|array|null $error = null,
        ?string $message = null,
    ): JsonResponse {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data,
            'errors' => $error,
        ], $code);
    }
}
