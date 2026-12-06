<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Register;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Register\EmailAvailabilityInterface;
use PracticalCode\Forms\Register\RegisterFormFactory;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;
use PracticalCode\FormsTest\TestAsset\SpyEmailAvailability;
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
