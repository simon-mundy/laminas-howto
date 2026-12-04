<?php

declare(strict_types=1);

namespace LaminasHowto\FormsTest\Unit\Profile;

use LaminasHowto\Forms\Profile\ProfileFormFactory;
use LaminasHowto\Forms\Register\EmailAvailabilityInterface;
use LaminasHowto\FormsTest\TestAsset\FakeCsrfGuard;
use LaminasHowto\FormsTest\TestAsset\SpyEmailAvailability;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

#[Group('unit')]
final class ProfileFormFactoryTest extends TestCase
{
    #[Test]
    public function givesTheFormTheConfiguredLookup(): void
    {
        $emails    = new SpyEmailAvailability();
        $container = static::createStub(ContainerInterface::class);
        $container->method('get')->willReturnMap([[EmailAvailabilityInterface::class, $emails]]);

        $form = new ProfileFormFactory()($container);
        $form->init();
        $form->setCsrfGuard(new FakeCsrfGuard());
        $form->setData(['email' => 'new@example.com']);
        $form->isValid();

        static::assertSame(['new@example.com'], $emails->lookups);
    }
}
