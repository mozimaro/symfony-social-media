<?php


namespace App\Event;

use App\Type\UserRole as TypeUserRole;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class RoleCheckEventListener implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            RoleCheckEvent::class => 'onRoleCheck',
        ];
    }

    public function onRoleCheck(RoleCheckEvent $event): void
    {
        $request = $event->getRequest();
        $requiredRole = $event->getRequiredRole();

        // Get user role from decoded token (stored by AuthEventListener)
        $decodedToken = $request->attributes->get('decoded_token');

        if (!$decodedToken) {
            $event->setResponse(new JsonResponse([
                'status' => 'fail',
                'message' => 'User not authenticated',
            ], 401));
            return;
        }

        // التحقق من الصلاحية
        $userRole = TypeUserRole::tryFrom($decodedToken->role ?? '');

        if (!$userRole) {
            $event->setResponse(new JsonResponse([
                'status' => 'fail',
                'message' => 'Invalid user role',
            ], 403));
            return;
        }

        if ($userRole !== $requiredRole) {
            $event->setResponse(new JsonResponse([
                'status' => 'fail',
                'message' => 'Insufficient permissions. Required role: ' . $requiredRole->value,
            ], 403));
        }
    }
}
