<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Password;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Password\ChangePasswordForm;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;
use SensitiveParameter;

use function array_values;
use function str_repeat;

#[Group('unit')]
final class ChangePasswordFormTest extends TestCase
{
    private ChangePasswordForm $form;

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
    public function acceptsAnyCurrentPasswordWithoutJudgingIt(): void
    {
        $this->form->setData($this->input(['current_password' => ' x ']));

        static::assertTrue($this->form->isValid());
        static::assertSame(' x ', $this->form->getData()['current_password']);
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
    public function asksForTheCurrentPassword(): void
    {
        $this->form->setData($this->input(['current_password' => '']));
        $this->form->isValid();

        static::assertSame(
            ['Enter your current password'],
            array_values($this->form->get('current_password')->getMessages()),
        );
    }

    #[Test]
    public function reportsAWrongCurrentPasswordOnItsField(): void
    {
        $this->form->rejectCurrentPassword();

        static::assertSame([ChangePasswordForm::CURRENT_REJECTED], $this->form->get('current_password')->getMessages());
    }

    protected function setUp(): void
    {
        $this->guard = new FakeCsrfGuard();
        $this->form  = new ChangePasswordForm();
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
            'csrf'             => $this->guard->generate(ChangePasswordForm::class),
            'current_password' => 'correct horse battery staple',
            'password'         => 'a quite long new password',
            'password_confirm' => 'a quite long new password',
            ...$overrides,
        ];
    }
}
