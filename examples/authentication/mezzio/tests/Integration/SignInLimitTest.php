<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Auth\TestAsset\AbstractSignInLimitScenarios;
use AppTest\Trait\DispatchesRequestsTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;

#[Group('integration')]
#[Group('handler')]
#[Group('slow')]
final class SignInLimitTest extends AbstractSignInLimitScenarios
{
    use DispatchesRequestsTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }
}
