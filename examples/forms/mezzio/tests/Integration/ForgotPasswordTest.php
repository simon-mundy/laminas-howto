<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Trait\DispatchesRequestsTrait;
use LaminasHowto\FormsTest\TestAsset\AbstractForgotPasswordScenarios;
use Override;
use PHPUnit\Framework\Attributes\Group;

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
