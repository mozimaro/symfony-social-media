<?php

namespace App\Utils;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Type\UserRole;

class GenerateToken
{
    /**
     * Generate a JWT token
     *
     * @param int $id
     * @param UserRole $role
     * @param string $expiresIn Expiration time in seconds, e.g., '3600' for 1 hour
     * @return string
     */
    public static function generate(int $id, UserRole $role, string $expiresIn = '3600'): string
    {
        $secretKey = $_ENV['JWT_SECRET'] ?? null;

        if (!$secretKey) {
            throw new \RuntimeException('JWT_SECRET is not defined in environment variables.');
        }

        $issuedAt = time();
        $expire = $issuedAt + (int)$expiresIn; // expiresIn should be in seconds

        $payload = [
            'id' => $id,
            'role' => $role->value,
            'iat' => $issuedAt,
            'exp' => $expire,
        ];

        return JWT::encode($payload, $secretKey, 'HS256');
    }
}
