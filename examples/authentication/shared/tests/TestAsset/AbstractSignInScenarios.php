<?php

declare(strict_types=1);

namespace AppTest\Auth\TestAsset;

use App\Auth\SignOutForm;
use App\Forms\Login\LoginForm;
use AppTest\Auth\Trait\SignsInTrait;
use AppTest\Forms\TestAsset\AbstractPageScenarios;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SensitiveParameter;

/**
 * Behaviour every framework must show when people sign in and out
 */
abstract class AbstractSignInScenarios extends AbstractPageScenarios
{
    use SignsInTrait;

    /** @return array<string, array{string, string}> */
    public static function wrongCredentials(): array
    {
        return [
            'wrong password'  => [self::EMAIL, 'wrong password'],
            'unknown account' => ['alex@example.com', self::PASSWORD],
        ];
    }

    #[Test]
    public function answersTheCheckThatTheServerIsUp(): void
    {
        static::assertSame(200, $this->request('GET', '/hello')['status']);
    }

    #[Test]
    public function explainsWhatTheDemoIsFor(): void
    {
        $body = $this->request('GET', '/login')['body'];

        static::assertStringContainsString(
            self::PASSWORD,
            $this->element($body, '.demo-note')->textContent ?? '',
        );
    }

    #[Test]
    public function ignoresASignInSentWhileSomeoneIsSignedIn(): void
    {
        $this->signIn();
        $sent = $this->request('POST', '/login', $this->credentials('forged', 'alex@example.com', 'wrong password'));

        static::assertSame(303, $sent['status']);
        static::assertSame(self::EMAIL, $this->element($this->request('GET', '/')['body'], 'main strong')->textContent);
    }

    #[Test]
    public function offersSignInWhenNobodyIsSignedIn(): void
    {
        $body = $this->request('GET', '/')['body'];

        static::assertSame('/login', $this->attribute($body, 'main a', 'href'));
        static::assertStringNotContainsString('Sign out', $body);
    }

    #[Test]
    public function refusesToSignOutWithGet(): void
    {
        $this->signIn();

        static::assertSame(405, $this->request('GET', '/logout')['status']);
        static::assertStringContainsString('Signed in as', $this->request('GET', '/')['body']);
    }

    #[Test]
    public function renewsTheSessionIdOnSigningIn(): void
    {
        $token  = $this->token($this->request('GET', '/login')['body']);
        $before = $this->sessionId();

        $this->request('POST', '/login', $this->credentials($token));

        static::assertNotSame($before, $this->sessionId());
    }

    #[Test]
    public function renewsTheSessionIdOnSigningOut(): void
    {
        $this->signIn();
        $token  = $this->token($this->request('GET', '/')['body']);
        $before = $this->sessionId();

        $this->request('POST', '/logout', ['csrf' => $token]);

        static::assertNotSame($before, $this->sessionId());
    }

    #[Test]
    public function sendsASignedInVisitorAwayFromTheSignInPage(): void
    {
        $this->signIn();
        $page = $this->request('GET', '/login');

        static::assertSame(303, $page['status']);
        static::assertSame('/', $page['location']);
    }

    #[Test]
    public function signsInThenShowsWhoIsSignedIn(): void
    {
        $sent = $this->signIn();
        $body = $this->request('GET', '/')['body'];

        static::assertSame(303, $sent['status']);
        static::assertSame('/', $sent['location']);
        static::assertStringContainsString('You are signed in.', $body);
        static::assertSame(self::EMAIL, $this->element($body, 'main strong')->textContent);
    }

    #[Test]
    public function signsInWithTheFilteredEmailAddress(): void
    {
        $this->signIn('  ' . self::EMAIL . ' ');

        static::assertSame(self::EMAIL, $this->element($this->request('GET', '/')['body'], 'main strong')->textContent);
    }

    #[Test]
    public function signsOut(): void
    {
        $this->signIn();
        $token = $this->token($this->request('GET', '/')['body']);

        $sent = $this->request('POST', '/logout', ['csrf' => $token]);
        $body = $this->request('GET', '/')['body'];

        static::assertSame(303, $sent['status']);
        static::assertSame('/', $sent['location']);
        static::assertStringContainsString('You are signed out.', $body);
        static::assertStringContainsString('You are not signed in.', $body);
    }

    #[Test]
    public function staysSignedInWhenTheSignOutTokenIsForged(): void
    {
        $this->signIn();
        $this->request('GET', '/');

        $this->request('POST', '/logout', ['csrf' => 'forged']);
        $body = $this->request('GET', '/')['body'];

        static::assertStringContainsString(SignOutForm::EXPIRED, $body);
        static::assertSame(self::EMAIL, $this->element($body, 'main strong')->textContent);
    }

    #[Test]
    public function staysSignedOutWhenTheSignInTokenIsForged(): void
    {
        $this->request('GET', '/login');
        $page = $this->request('POST', '/login', $this->credentials('forged'));

        static::assertStringContainsString('This form has expired', $page['body']);
        static::assertStringContainsString('You are not signed in.', $this->request('GET', '/')['body']);
    }

    #[Test]
    #[DataProvider('wrongCredentials')]
    public function staysSignedOutWithWrongCredentials(
        string $email,
        #[SensitiveParameter]
        string $password,
    ): void {
        $page = $this->signIn($email, $password);

        static::assertSame(200, $page['status']);
        static::assertStringContainsString(LoginForm::CREDENTIALS_REJECTED, $page['body']);
        static::assertStringContainsString('You are not signed in.', $this->request('GET', '/')['body']);
    }

    abstract protected function sessionId(): string;
}
