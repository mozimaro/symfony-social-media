<?php

namespace App\Utils;

use Symfony\Component\HttpFoundation\JsonResponse;

class ErrorHandler extends \Exception
{
    public string $status = 'fail';

    public function __construct(string $message, int $code = 500)
    {
        parent::__construct($message, $code);
    }

    public function toResponse(): JsonResponse
    {
        return new JsonResponse([
            'status' => $this->status,
            'message' => $this->getMessage()
        ], $this->getCode() ?: 500);
    }
}
