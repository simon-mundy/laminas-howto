<?php

declare(strict_types=1);

namespace ApplicationTest\Integration;

use ApplicationTest\Trait\RunsApplicationTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PracticalCode\FormsTest\TestAsset\AbstractForgotPasswordScenarios;

#[Group('integration')]
#[Group('handler')]
#[RunTestsInSeparateProcesses]
final class ForgotPasswordTest extends AbstractForgotPasswordScenarios
{
    use RunsApplicationTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->resetSession();
    }

    #[Override]
    protected function tearDown(): void
    {
        $this->resetSession();
    }
}
