<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class AuthException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $status = 401,
        public readonly string $errorCode = 'auth_error',
        public readonly array $headers = [],
    ) {
        parent::__construct($message);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'code' => $this->errorCode,
        ], $this->status, $this->headers);
    }
}
