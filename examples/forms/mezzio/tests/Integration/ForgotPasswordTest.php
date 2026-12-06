<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Trait\DispatchesRequestsTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PracticalCode\FormsTest\TestAsset\AbstractForgotPasswordScenarios;

#[Group('integration')]
#[Group('handler')]
final class ForgotPasswordTest extends AbstractForgotPasswordScenarios
{
    use DispatchesRequestsTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }
}
