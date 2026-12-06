<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Password;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Password\ResetPasswordForm;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;
use SensitiveParameter;

use function array_values;
use function str_repeat;

#[Group('unit')]
final class ResetPasswordFormTest extends TestCase
{
    private ResetPasswordForm $form;

    private FakeCsrfGuard $guard;

    /** @return array<string, array{string, string, string, string}> */
    public static function passwordErrors(): array
    {
        $long = str_repeat('a', 129);

        return [
            'blank'          => ['', '', 'password', 'Enter a password'],
            'too short'      => ['short', 'short', 'password', 'Your password must be at least 15 characters'],
            'too long'       => [$long, $long, 'password', 'Your password must be 128 characters or fewer'],
            'not repeated'   => ['a quite long new password', '', 'password_confirm', 'Enter your password again'],
            'does not match' => [
                'a quite long new password',
                'another one',
                'password_confirm',
                'The passwords do not match',
            ],
        ];
    }

    #[Test]
    #[DataProvider('passwordErrors')]
    public function appliesTheSharedPasswordRules(
        #[SensitiveParameter]
        string $password,
        #[SensitiveParameter]
        string $confirm,
        string $field,
        string $message,
    ): void {
        $this->form->setData($this->input(['password' => $password, 'password_confirm' => $confirm]));
        $this->form->isValid();

        static::assertSame([$message], array_values($this->form->get($field)->getMessages()));
    }

    #[Test]
    public function keepsEveryCharacterOfAnAcceptedPassword(): void
    {
        $password = '  spaces count here  ';
        $this->form->setData($this->input(['password' => $password, 'password_confirm' => $password]));

        static::assertTrue($this->form->isValid());
        static::assertSame($password, $this->form->getData()['password']);
    }

    #[Test]
    public function neverSendsThePasswordsBack(): void
    {
        $this->form->setData($this->input(['password_confirm' => 'something else']));
        $this->form->isValid();
        $this->form->prepare();

        static::assertSame(
            ['', ''],
            [$this->form->get('password')->getValue(), $this->form->get('password_confirm')->getValue()],
        );
    }

    protected function setUp(): void
    {
        $this->guard = new FakeCsrfGuard();
        $this->form  = new ResetPasswordForm();
        $this->form->init();
        $this->form->setCsrfGuard($this->guard);
    }

    /**
     * @param array<string, string> $overrides
     * @return array<string, string>
     */
    private function input(array $overrides = []): array
    {
        return [
            'csrf'             => $this->guard->generate(ResetPasswordForm::class),
            'password'         => 'a quite long new password',
            'password_confirm' => 'a quite long new password',
            ...$overrides,
        ];
    }
}
