<?php

declare(strict_types=1);

namespace AppTest\TestAsset;

use Mezzio\Session\Session;
use Mezzio\Session\SessionInterface;
use Mezzio\Session\SessionPersistenceInterface;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class InMemorySessionPersistence implements SessionPersistenceInterface
{
    /** @var array<array-key, mixed> */
    private array $data = [];

    private int $renewals = 0;

    public function id(): string
    {
        return "session-{$this->renewals}";
    }

    #[Override]
    public function initializeSessionFromRequest(ServerRequestInterface $request): SessionInterface
    {
        return new Session($this->data);
    }

    #[Override]
    public function persistSession(SessionInterface $session, ResponseInterface $response): ResponseInterface
    {
        $this->data     = $session->toArray();
        $this->renewals += $session->isRegenerated() ? 1 : 0;

        return $response;
    }
}
