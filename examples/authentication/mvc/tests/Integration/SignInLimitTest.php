<?php

declare(strict_types=1);

namespace ApplicationTest\Integration;

use ApplicationTest\Trait\RunsApplicationTrait;
use AppTest\Auth\TestAsset\AbstractSignInLimitScenarios;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[Group('integration')]
#[Group('handler')]
#[Group('slow')]
#[RunTestsInSeparateProcesses]
final class SignInLimitTest extends AbstractSignInLimitScenarios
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
