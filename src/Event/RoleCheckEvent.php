<?php

// src/Event/RoleCheckEvent.php

namespace App\Event;

use App\Enum\UserRole;
use App\Type\UserRole as TypeUserRole;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\EventDispatcher\Event;

class RoleCheckEvent extends Event
{
    private Request $request;
    private ?Response $response;
    private TypeUserRole $requiredRole;

    public function __construct(Request $request, TypeUserRole $requiredRole)
    {
        $this->request = $request;
        $this->requiredRole = $requiredRole;
        $this->response = null;
    }

    public function getRequest(): Request
    {
        return $this->request;
    }

    public function getRequiredRole(): TypeUserRole
    {
        return $this->requiredRole;
    }

    public function getResponse(): ?Response
    {
        return $this->response;
    }

    public function setResponse(Response $response): void
    {
        $this->response = $response;
    }

    public function hasResponse(): bool
    {
        return $this->response !== null;
    }
}
