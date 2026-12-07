<?php

declare(strict_types=1);

namespace ApplicationTest\Integration;

use ApplicationTest\Trait\RunsApplicationTrait;
use AppTest\Auth\TestAsset\AbstractSignInScenarios;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

use function session_id;

#[Group('integration')]
#[Group('handler')]
#[RunTestsInSeparateProcesses]
final class SignInTest extends AbstractSignInScenarios
{
    use RunsApplicationTrait;

    #[Override]
    protected function sessionId(): string
    {
        return (string) session_id();
    }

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
