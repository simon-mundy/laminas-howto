<?php

declare(strict_types=1);

namespace AppTest\Forms\TestAsset;

use App\Forms\Register\EmailAvailableValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SensitiveParameter;

/**
 * Behaviour every framework's registration page must show
 */
abstract class AbstractRegisterScenarios extends AbstractPageScenarios
{
    private const string PASSWORD = 'correct horse battery staple';

    /** @return array<string, array{string, string, string}> */
    public static function accessibleAttributes(): array
    {
        return [
            'name autofill'         => ['#name', 'autocomplete', 'name'],
            'account autofill'      => ['#email', 'autocomplete', 'username'],
            'password generator'    => ['#password', 'autocomplete', 'new-password'],
            'password length'       => ['#password', 'minlength', '15'],
            'password rules'        => ['#password', 'aria-describedby', 'password-hint'],
            'confirmation autofill' => ['#password_confirm', 'autocomplete', 'new-password'],
            'confirmation label'    => ['label[for="password_confirm"]', 'for', 'password_confirm'],
            'terms label'           => ['label[for="terms"]', 'for', 'terms'],
        ];
    }

    /** @return array<string, array{array<string, string>, string, string}> */
    public static function failures(): array
    {
        return [
            'taken address'  => [['email' => 'sam@example.com'], EmailAvailableValidator::MESSAGE, '#email'],
            'mismatch'       => [['password_confirm' => 'another long password'], 'do not match', '#password_confirm'],
            'terms unticked' => [['terms' => '0'], 'Agree to the terms', '#terms'],
        ];
    }

    #[Test]
    public function createsAnAccountAndRedirects(): void
    {
        $token = $this->token($this->request('GET', '/register')['body']);
        $sent  = $this->request('POST', '/register', $this->input($token));

        static::assertSame(303, $sent['status']);
        static::assertSame('/register', $sent['location']);
        static::assertStringContainsString('account has been created', $this->request('GET', '/register')['body']);
    }

    #[Test]
    #[DataProvider('accessibleAttributes')]
    public function describesEachFieldToBrowsersAndAssistiveTechnology(
        string $selector,
        string $attribute,
        string $expected,
    ): void {
        $body = $this->request('GET', '/register')['body'];

        static::assertSame($expected, $this->attribute($body, $selector, $attribute));
    }

    #[Test]
    public function explainsWhatTheDemoIsFor(): void
    {
        $body = $this->request('GET', '/register')['body'];

        static::assertStringContainsString('already taken', $this->element($body, '.demo-note')->textContent ?? '');
    }

    #[Test]
    public function rejectsAForgedToken(): void
    {
        $this->request('GET', '/register');
        $page = $this->request('POST', '/register', $this->input('forged'));

        static::assertStringContainsString('This form has expired', $page['body']);
    }

    /** @param array<string, string> $overrides */
    #[Test]
    #[DataProvider('failures')]
    public function reportsAFailureWithoutReturningThePasswords(array $overrides, string $message, string $link): void
    {
        $token = $this->token($this->request('GET', '/register')['body']);
        $page  = $this->request('POST', '/register', [...$this->input($token), ...$overrides]);

        static::assertSame(200, $page['status']);
        static::assertStringContainsString('<title>Error: Create an account</title>', $page['body']);
        static::assertStringContainsString($message, $page['body']);
        static::assertSame($link, $this->attribute($page['body'], '.error-summary a', 'href'));
        static::assertSame('', $this->attribute($page['body'], '#password', 'value'));
        static::assertSame('', $this->attribute($page['body'], '#password_confirm', 'value'));
        static::assertSame('Alex', $this->attribute($page['body'], '#name', 'value'));
    }

    #[Test]
    public function saysTheConfirmationIsOnlyADemo(): void
    {
        $token = $this->token($this->request('GET', '/register')['body']);
        $this->request('POST', '/register', $this->input($token));

        static::assertStringContainsString(
            'Demo only',
            $this->element($this->request('GET', '/register')['body'], '.demo-note')->textContent ?? '',
        );
    }

    /** @return array<string, string> */
    private function input(
        #[SensitiveParameter]
        string $token,
    ): array {
        return [
            'csrf'             => $token,
            'name'             => 'Alex',
            'email'            => 'alex@example.com',
            'password'         => self::PASSWORD,
            'password_confirm' => self::PASSWORD,
            'terms'            => '1',
        ];
    }
}
