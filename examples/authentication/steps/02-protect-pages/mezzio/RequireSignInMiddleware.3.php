<?php

declare(strict_types=1);

namespace App\Authentication;

use App\Auth\ReturnPath;
use Laminas\Diactoros\Response\RedirectResponse;
use Mezzio\Authentication\AuthenticationInterface;
use Mezzio\Authentication\UserInterface;
use Mezzio\Session\SessionInterface;
use Mezzio\Session\SessionMiddleware;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @api */
final readonly class RequireSignInMiddleware implements MiddlewareInterface
{
    public function __construct(
        private AuthenticationInterface $authentication,
    ) {}

    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        // Asking with GET reads the session only, so a form posted to this page cannot sign anyone in
        $user = $this->authentication->authenticate($request->withMethod('GET'));

        if (null !== $user) {
            // Without this, the Back button can show the page again after sign-out
            return $handler->handle($request->withAttribute(UserInterface::class, $user))
                ->withHeader('Cache-Control', 'no-store');
        }

        if ($request->getMethod() === 'GET') {
            /** @var SessionInterface $session */
            $session = $request->getAttribute(SessionMiddleware::SESSION_ATTRIBUTE);
            $uri     = $request->getUri();
            $query   = $uri->getQuery();

            $session->set(ReturnPath::SESSION_KEY, $uri->getPath() . ('' === $query ? '' : "?{$query}"));
        }

        return new RedirectResponse('/login', 303);
    }
}
