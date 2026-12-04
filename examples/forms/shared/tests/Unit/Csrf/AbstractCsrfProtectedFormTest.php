<?php

declare(strict_types=1);

namespace LaminasHowto\FormsTest\Unit\Csrf;

use Laminas\Form\Element;
use LaminasHowto\FormsTest\TestAsset\FakeCsrfGuard;
use LaminasHowto\FormsTest\TestAsset\UninitialisedForm;
use LogicException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class AbstractCsrfProtectedFormTest extends TestCase
{
    #[Test]
    public function refusesToProtectAFormWhoseCsrfElementWasReplaced(): void
    {
        $form = new UninitialisedForm();
        $form->add(new Element('csrf'));

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The csrf element is missing');

        $form->setCsrfGuard(new FakeCsrfGuard());
    }
}
