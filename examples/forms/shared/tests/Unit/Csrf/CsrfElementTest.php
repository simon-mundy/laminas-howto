<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Csrf;

use LogicException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Csrf\CsrfElement;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;

#[Group('unit')]
final class CsrfElementTest extends TestCase
{
    #[Test]
    public function failsClosedWithoutAGuard(): void
    {
        $element = new CsrfElement('csrf');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('setCsrfGuard()');

        $element->getInputSpecification();
    }

    #[Test]
    public function ignoresASubmittedValueWhenRendering(): void
    {
        $element = new CsrfElement('csrf');
        $element->setGuard(new FakeCsrfGuard(), 'form');
        $element->setValue('submitted');

        static::assertSame('token-1', $element->getValue());
        static::assertSame('token-1', $element->getValue());
    }
}
