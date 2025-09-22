<?php

// src/Event/AuthEventListener.php

namespace App\Event;

use App\Event\AuthEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthEventListener implements EventSubscriberInterface
{
    private $secretKey;

    public function __construct(string $secretKey)
    {
        $this->secretKey = $secretKey;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            AuthEvent::class => 'onAuthCheck',
        ];
    }

    public function onAuthCheck(AuthEvent $event): void
    {
        $request = $event->getRequest();

        // 1️⃣ حاول نجيبه من header
        $authHeader = $request->headers->get('Authorization');
        $token = null;

        if ($authHeader && str_starts_with($authHeader, 'Bearer ')) {
            $token = substr($authHeader, 7);
        }

        // 2️⃣ إذا ما لقيناهش في header، حاول من cookie
        if (!$token) {
            $token = $request->cookies->get('token');
        }

        if (!$token) {
            $event->setResponse(new JsonResponse([
                'status' => 'fail',
                'message' => 'User not authenticated',
            ], 401));
            return;
        }

        try {
            // Decode token
            $decoded = JWT::decode($token, new Key($this->secretKey, 'HS256'));

            // Store decoded token in request attributes for later use
            $request->attributes->set('decoded_token', $decoded);

        } catch (\Exception $e) {
            $event->setResponse(new JsonResponse([
                'status' => 'fail',
                'message' => 'User not authenticated',
            ], 401));
        }
    }

}
