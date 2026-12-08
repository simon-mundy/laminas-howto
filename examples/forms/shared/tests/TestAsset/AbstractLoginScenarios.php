<?php

declare(strict_types=1);

namespace AppTest\Forms\TestAsset;

use App\Forms\Login\LoginForm;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SensitiveParameter;

/**
 * Behaviour every framework's sign-in page must show
 */
abstract class AbstractLoginScenarios extends AbstractPageScenarios
{
    private const string EMAIL = 'sam@example.com';

    private const string PASSWORD = 'correct horse battery staple';

    /** @return array<string, array{string, string, string}> */
    public static function accessibleAttributes(): array
    {
        return [
            'account autofill'          => ['#email', 'autocomplete', 'username'],
            'email keyboard'            => ['#email', 'type', 'email'],
            'no auto capitals in email' => ['#email', 'autocapitalize', 'none'],
            'no spell checking'         => ['#email', 'spellcheck', 'false'],
            'password manager'          => ['#password', 'autocomplete', 'current-password'],
            'password masked'           => ['#password', 'type', 'password'],
            'password label'            => ['label[for="password"]', 'for', 'password'],
            'remember me label'         => ['label[for="remember"]', 'for', 'remember'],
            'remember me control'       => ['#remember', 'type', 'checkbox'],
        ];
    }

    /** @return array<string, array{string, string}> */
    public static function wrongCredentials(): array
    {
        return [
            'wrong password'  => [self::EMAIL, 'wrong password'],
            'unknown account' => ['alex@example.com', self::PASSWORD],
        ];
    }

    #[Test]
    #[DataProvider('accessibleAttributes')]
    public function describesEachFieldToBrowsersAndAssistiveTechnology(
        string $selector,
        string $attribute,
        string $expected,
    ): void {
        $body = $this->request('GET', '/login')['body'];

        static::assertSame($expected, $this->attribute($body, $selector, $attribute));
    }

    #[Test]
    public function explainsWhatTheDemoIsFor(): void
    {
        $body = $this->request('GET', '/login')['body'];

        static::assertStringContainsString(
            'correct horse battery staple',
            $this->element($body, '.demo-note')->textContent ?? '',
        );
    }

    #[Test]
    public function keepsAnOpenContactFormValid(): void
    {
        $contact = $this->token($this->request('GET', '/contact')['body']);
        $this->request('GET', '/login');

        $sent = $this->request('POST', '/contact', [
            'csrf'    => $contact,
            'name'    => 'Sam',
            'email'   => self::EMAIL,
            'message' => 'I would like to know more.',
        ]);

        static::assertSame(303, $sent['status']);
    }

    #[Test]
    public function keepsRememberMeTickedAfterAFailedAttempt(): void
    {
        $token = $this->token($this->request('GET', '/login')['body']);
        $input = [...$this->input($token, self::EMAIL, 'wrong password'), 'remember' => '1'];
        $body  = $this->request('POST', '/login', $input)['body'];

        static::assertTrue($this->element($body, '#remember')->hasAttribute('checked'));
    }

    #[Test]
    public function linksAMissingPasswordToItsField(): void
    {
        $token = $this->token($this->request('GET', '/login')['body']);
        $body  = $this->request('POST', '/login', $this->input($token, self::EMAIL, ''))['body'];

        static::assertStringContainsString('<title>Error: Sign in</title>', $body);
        static::assertStringContainsString('Enter your password', $body);
        static::assertSame('#password', $this->attribute($body, '.error-summary a', 'href'));
        static::assertSame('true', $this->attribute($body, '#password', 'aria-invalid'));
    }

    #[Test]
    public function linksATamperedCheckboxToItsError(): void
    {
        $token = $this->token($this->request('GET', '/login')['body']);
        $input = [...$this->input($token), 'remember' => 'maybe'];
        $body  = $this->request('POST', '/login', $input)['body'];

        static::assertStringContainsString('Choose whether to stay signed in', $body);
        static::assertSame('#remember', $this->attribute($body, '.error-summary a', 'href'));
        static::assertSame('remember-error', $this->attribute($body, '#remember', 'aria-describedby'));
    }

    #[Test]
    public function rejectsAForgedToken(): void
    {
        $this->request('GET', '/login');
        $page = $this->request('POST', '/login', $this->input('forged'));

        static::assertSame(200, $page['status']);
        static::assertStringContainsString('This form has expired', $page['body']);
    }

    #[Test]
    #[DataProvider('wrongCredentials')]
    public function rejectsWrongCredentialsWithoutSayingWhichWasWrong(
        string $email,
        #[SensitiveParameter]
        string $password,
    ): void {
        $token = $this->token($this->request('GET', '/login')['body']);
        $page  = $this->request('POST', '/login', $this->input($token, $email, $password));

        static::assertSame(200, $page['status']);
        static::assertStringContainsString(LoginForm::CREDENTIALS_REJECTED, $page['body']);
        static::assertStringContainsString('<title>Error: Sign in</title>', $page['body']);
        static::assertSame('#email', $this->attribute($page['body'], '.error-summary a', 'href'));
        static::assertSame($email, $this->attribute($page['body'], '#email', 'value'));
        static::assertSame('', $this->attribute($page['body'], '#password', 'value'));
    }

    #[Test]
    public function saysTheConfirmationIsOnlyADemo(): void
    {
        $token = $this->token($this->request('GET', '/login')['body']);
        $this->request('POST', '/login', $this->input($token));

        static::assertStringContainsString(
            'Demo only',
            $this->element($this->request('GET', '/login')['body'], '.demo-note')->textContent ?? '',
        );
    }

    #[Test]
    public function signsInOnASecondAttemptThenRedirects(): void
    {
        $first  = $this->token($this->request('GET', '/login')['body']);
        $failed = $this->request('POST', '/login', $this->input($first, self::EMAIL, 'wrong password'));
        $sent   = $this->request('POST', '/login', $this->input($this->token($failed['body'])));

        static::assertSame(303, $sent['status']);
        static::assertSame('/login', $sent['location']);
        static::assertStringContainsString('You are signed in', $this->request('GET', '/login')['body']);
    }

    /** @return array<string, string> */
    private function input(
        #[SensitiveParameter]
        string $token,
        string $email = self::EMAIL,
        #[SensitiveParameter]
        string $password = self::PASSWORD,
    ): array {
        return ['csrf' => $token, 'email' => $email, 'password' => $password, 'remember' => '0'];
    }
}
