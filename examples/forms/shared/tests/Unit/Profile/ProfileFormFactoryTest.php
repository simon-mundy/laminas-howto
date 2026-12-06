<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Profile;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Profile\ProfileFormFactory;
use PracticalCode\Forms\Register\EmailAvailabilityInterface;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;
use PracticalCode\FormsTest\TestAsset\SpyEmailAvailability;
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
