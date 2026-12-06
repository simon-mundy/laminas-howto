<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Login;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Login\LoginForm;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;
use SensitiveParameter;

use function array_values;

#[Group('unit')]
final class LoginFormTest extends TestCase
{
    private LoginForm $form;

    private FakeCsrfGuard $guard;

    /** @return array<string, array{string, string, string}> */
    public static function errorMessages(): array
    {
        return [
            'blank email'     => ['email', '', 'Enter an email address in the format name@example.com'],
            'malformed email' => ['email', 'sam', 'Enter an email address in the format name@example.com'],
            'blank password'  => ['password', '', 'Enter your password'],
            'forged token'    => ['csrf', 'forged', 'This form has expired. Please submit it again.'],
        ];
    }

    /** @return array<string, array{string}> */
    public static function passwords(): array
    {
        return [
            'surrounding spaces' => ['  spaced out  '],
            'one character'      => ['x'],
            'markup'             => ['<b>&"'],
        ];
    }

    #[Test]
    #[DataProvider('errorMessages')]
    public function explainsHowToFixAnError(string $field, string $value, string $message): void
    {
        $this->form->setData($this->input([$field => $value]));
        $this->form->isValid();

        static::assertSame([$message], array_values($this->form->get($field)->getMessages()));
    }

    #[Test]
    #[DataProvider('passwords')]
    public function leavesThePasswordExactlyAsTyped(
        #[SensitiveParameter]
        string $password,
    ): void {
        $this->form->setData($this->input(['password' => $password]));
        $this->form->isValid();

        static::assertSame($password, $this->form->getData()['password']);
    }

    #[Test]
    public function neverSendsThePasswordBackToTheBrowser(): void
    {
        $this->form->setData($this->input());
        $this->form->isValid();
        $this->form->prepare();

        static::assertSame('', $this->form->get('password')->getValue());
    }

    #[Test]
    public function reportsRejectedCredentialsOnTheEmailField(): void
    {
        $this->form->setData($this->input());
        $this->form->isValid();
        $this->form->rejectCredentials();

        static::assertSame(['email' => [LoginForm::CREDENTIALS_REJECTED]], $this->form->getMessages());
    }

    #[Test]
    public function treatsAnUntickedBoxAsNotRemembered(): void
    {
        $this->form->setData($this->input());
        $this->form->isValid();

        static::assertSame('0', $this->form->getData()['remember']);
    }

    protected function setUp(): void
    {
        $this->guard = new FakeCsrfGuard();
        $this->form  = new LoginForm();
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
            'csrf'     => $this->guard->generate(LoginForm::class),
            'email'    => 'sam@example.com',
            'password' => 'correct horse battery staple',
            'remember' => '0',
            ...$overrides,
        ];
    }
}
