<?php

declare(strict_types=1);

namespace AppTest\Forms\Unit\Register;

use App\Forms\Register\EmailAvailabilityInterface;
use App\Forms\Register\RegisterFormFactory;
use AppTest\Forms\TestAsset\FakeCsrfGuard;
use AppTest\Forms\TestAsset\SpyEmailAvailability;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

#[Group('unit')]
final class RegisterFormFactoryTest extends TestCase
{
    #[Test]
    public function givesTheFormTheConfiguredLookup(): void
    {
        $emails    = new SpyEmailAvailability();
        $container = static::createStub(ContainerInterface::class);
        $container->method('get')->willReturnMap([[EmailAvailabilityInterface::class, $emails]]);

        $form = new RegisterFormFactory()($container);
        $form->init();
        $form->setCsrfGuard(new FakeCsrfGuard());
        $form->setData(['email' => 'alex@example.com']);
        $form->isValid();

        static::assertSame(['alex@example.com'], $emails->lookups);
    }
}
