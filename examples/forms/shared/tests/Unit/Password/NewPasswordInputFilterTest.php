<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Password;

use Laminas\InputFilter\InputFilterPluginManager;
use Laminas\ServiceManager\ServiceManager;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Password\NewPasswordInputFilter;

use function array_keys;

#[Group('unit')]
final class NewPasswordInputFilterTest extends TestCase
{
    #[Test]
    public function isEmptyWhenCreatedDirectly(): void
    {
        static::assertSame([], new NewPasswordInputFilter()->getInputs());
    }

    #[Test]
    public function isInitialisedByThePluginManager(): void
    {
        $filter = $this->manager()->get(NewPasswordInputFilter::class);

        static::assertSame(['password', 'password_confirm'], array_keys($filter->getInputs()));
    }

    #[Test]
    public function isNotSharedBetweenForms(): void
    {
        $manager = $this->manager();

        static::assertNotSame(
            $manager->get(NewPasswordInputFilter::class),
            $manager->get(NewPasswordInputFilter::class),
        );
    }

    private function manager(): InputFilterPluginManager
    {
        return new InputFilterPluginManager(new ServiceManager());
    }
}
