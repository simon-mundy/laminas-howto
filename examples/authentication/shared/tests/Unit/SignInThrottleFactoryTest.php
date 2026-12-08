<?php

declare(strict_types=1);

namespace AppTest\Auth\Unit;

use App\Auth\AttemptStoreInterface;
use App\Auth\SignInThrottle;
use App\Auth\SignInThrottleFactory;
use AppTest\Auth\TestAsset\InMemoryAttemptStore;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

#[Group('unit')]
final class SignInThrottleFactoryTest extends TestCase
{
    #[Test]
    public function buildsTheThrottleOnTheRegisteredStore(): void
    {
        $store     = new InMemoryAttemptStore();
        $container = static::createStub(ContainerInterface::class);
        $container->method('get')->willReturnMap([[AttemptStoreInterface::class, $store]]);

        $first = new SignInThrottleFactory()($container);
        for ($i = 0; $i < SignInThrottle::ACCOUNT_LIMIT; ++$i) {
            $first->wait('sam@example.com', '203.0.113.1');
        }

        static::assertGreaterThan(0, new SignInThrottleFactory()($container)->wait('sam@example.com', '203.0.113.1'));
    }
}
