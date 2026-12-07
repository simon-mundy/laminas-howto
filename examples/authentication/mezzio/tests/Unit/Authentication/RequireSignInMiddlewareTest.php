<?php

declare(strict_types=1);

namespace AppTest\Unit\Authentication;

use App\Authentication\RequireSignInMiddleware;
use Laminas\Diactoros\Response;
use Laminas\Diactoros\ServerRequest;
use Mezzio\Authentication\AuthenticationInterface;
use Mezzio\Authentication\UserInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Server\RequestHandlerInterface;

#[Group('unit')]
final class RequireSignInMiddlewareTest extends TestCase
{
    #[Test]
    public function tellsTheBrowserNotToKeepAProtectedPage(): void
    {
        $authentication = static::createStub(AuthenticationInterface::class);
        $authentication->method('authenticate')->willReturn(static::createStub(UserInterface::class));
        $handler = static::createStub(RequestHandlerInterface::class);
        $handler->method('handle')->willReturn(new Response());

        $response = new RequireSignInMiddleware($authentication)->process(new ServerRequest(), $handler);

        static::assertSame('no-store', $response->getHeaderLine('Cache-Control'));
    }
}
