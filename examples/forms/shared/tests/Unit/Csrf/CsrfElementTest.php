<?php

declare(strict_types=1);

namespace AppTest\Forms\Unit\Csrf;

use App\Forms\Csrf\CsrfElement;
use AppTest\Forms\TestAsset\FakeCsrfGuard;
use LogicException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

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
