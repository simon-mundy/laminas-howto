<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Auth\TestAsset\AbstractSignInScenarios;
use AppTest\Trait\DispatchesRequestsTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;

#[Group('integration')]
#[Group('handler')]
final class SignInTest extends AbstractSignInScenarios
{
    use DispatchesRequestsTrait;

    #[Override]
    protected function sessionId(): string
    {
        return $this->sessions->id();
    }

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }
}
