<?php

declare(strict_types=1);

namespace AppTest\Auth\Integration;

use App\Auth\PdoAttemptStoreFactory;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

#[Group('integration')]
#[Group('repository')]
final class PdoAttemptStoreFactoryTest extends TestCase
{
    #[Test]
    public function buildsTheStoreOnTheConfiguredDatabase(): void
    {
        $container = static::createStub(ContainerInterface::class);
        $container->method('get')
            ->willReturnMap([
                ['config', ['sign_in' => ['attempts_database' => ':memory:']]],
            ]);

        $store = new PdoAttemptStoreFactory()($container);

        static::assertSame(1, $store->record('key')->attempts);
    }
}
