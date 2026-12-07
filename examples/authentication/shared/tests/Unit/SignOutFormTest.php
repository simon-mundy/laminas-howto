<?php

declare(strict_types=1);

namespace AppTest\Auth\Unit;

use App\Auth\SignOutForm;
use AppTest\Forms\TestAsset\FakeCsrfGuard;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class SignOutFormTest extends TestCase
{
    #[Test]
    public function postsToTheSignOutRoute(): void
    {
        $form = new SignOutForm();
        $form->init();

        static::assertSame('/logout', $form->getAttribute('action'));
        static::assertSame('POST', $form->getAttribute('method'));
    }

    #[Test]
    public function refusesASubmissionWithoutAToken(): void
    {
        $form = new SignOutForm();
        $form->init();
        $form->setCsrfGuard(new FakeCsrfGuard());
        $form->setData([]);

        static::assertFalse($form->isValid());
    }
}
