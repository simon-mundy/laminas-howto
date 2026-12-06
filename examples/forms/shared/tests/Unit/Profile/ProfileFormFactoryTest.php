<?php

declare(strict_types=1);

namespace AppTest\Forms\Unit\Profile;

use App\Forms\Profile\ProfileFormFactory;
use App\Forms\Register\EmailAvailabilityInterface;
use AppTest\Forms\TestAsset\FakeCsrfGuard;
use AppTest\Forms\TestAsset\SpyEmailAvailability;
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
