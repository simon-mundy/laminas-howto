<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Password;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Password\ForgotPasswordForm;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;

use function array_values;

#[Group('unit')]
final class ForgotPasswordFormTest extends TestCase
{
    private ForgotPasswordForm $form;

    private FakeCsrfGuard $guard;

    /** @return array<string, array{string}> */
    public static function badAddresses(): array
    {
        return ['blank' => [''], 'spaces' => ['   '], 'no at sign' => ['sam'], 'no domain' => ['sam@']];
    }

    #[Test]
    public function acceptsAnyWellFormedAddressAndTrimsIt(): void
    {
        $this->submit('  nobody@example.com ');

        static::assertTrue($this->form->isValid());
        static::assertSame('nobody@example.com', $this->form->getData()['email']);
    }

    #[Test]
    #[DataProvider('badAddresses')]
    public function explainsTheExpectedFormatOnce(string $email): void
    {
        $this->submit($email);
        $this->form->isValid();

        static::assertSame(
            ['Enter an email address in the format name@example.com'],
            array_values($this->form->get('email')->getMessages()),
        );
    }

    protected function setUp(): void
    {
        $this->guard = new FakeCsrfGuard();
        $this->form  = new ForgotPasswordForm();
        $this->form->init();
        $this->form->setCsrfGuard($this->guard);
    }

    private function submit(string $email): void
    {
        $this->form->setData(['csrf' => $this->guard->generate(ForgotPasswordForm::class), 'email' => $email]);
    }
}
