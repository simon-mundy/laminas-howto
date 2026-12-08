<?php

declare(strict_types=1);

namespace AppTest\Auth\TestAsset;

use App\Auth\SignInThrottle;
use AppTest\Auth\Trait\SignsInTrait;
use AppTest\Forms\TestAsset\AbstractPageScenarios;
use PHPUnit\Framework\Attributes\Test;

/**
 * Behaviour every framework must show when someone keeps trying to sign in
 */
abstract class AbstractSignInLimitScenarios extends AbstractPageScenarios
{
    use SignsInTrait;

    #[Test]
    public function allowsSignInAgainOnceTheAttemptsExpire(): void
    {
        $this->enterWrongPassword(SignInThrottle::ACCOUNT_LIMIT);
        static::assertSame(429, $this->signIn()['status']);
        $this->passTime(SignInThrottle::LIFETIME);

        static::assertSame(303, $this->signIn()['status']);
    }

    #[Test]
    public function countsAnAccountWhateverTheCaseOfItsAddress(): void
    {
        $this->enterWrongPassword(SignInThrottle::ACCOUNT_LIMIT, 'SAM@EXAMPLE.COM');

        static::assertSame(429, $this->signIn()['status']);
    }

    #[Test]
    public function doesNotCountAnAttemptWithAForgedToken(): void
    {
        for ($i = 0; $i <= SignInThrottle::ACCOUNT_LIMIT; ++$i) {
            $this->request('POST', '/login', $this->credentials('forged'));
        }

        static::assertSame(303, $this->signIn()['status']);
    }

    #[Test]
    public function keepsTheAddressCountThroughASuccess(): void
    {
        $this->failOnManyAccounts(SignInThrottle::ADDRESS_LIMIT - 1);
        $this->signIn();
        $token = $this->token($this->request('GET', '/')['body']);
        $this->request('POST', '/logout', ['csrf' => $token]);

        static::assertSame(200, $this->signIn('one@example.com')['status']);
        static::assertSame(429, $this->signIn()['status']);
    }

    #[Test]
    public function limitsAnUnknownAccountTheSameWay(): void
    {
        $this->enterWrongPassword(SignInThrottle::ACCOUNT_LIMIT, 'alex@example.com');
        $page = $this->signIn('alex@example.com', 'wrong password');

        static::assertSame(429, $page['status']);
        static::assertStringContainsString(SignInThrottle::refusal(SignInThrottle::LIFETIME), $page['body']);
    }

    #[Test]
    public function limitsOneAddressAcrossManyAccountsButNoOtherAddress(): void
    {
        $this->failOnManyAccounts(SignInThrottle::ADDRESS_LIMIT);

        static::assertSame(429, $this->signIn()['status']);

        $this->useAddress('203.0.113.2');

        static::assertSame(303, $this->signIn()['status']);
    }

    #[Test]
    public function refusesEvenTheCorrectPasswordAfterTooManyFailures(): void
    {
        $this->enterWrongPassword(SignInThrottle::ACCOUNT_LIMIT);
        $page = $this->signIn();

        static::assertSame(429, $page['status']);
        static::assertSame('900', $page['retryAfter']);
        static::assertStringContainsString(
            SignInThrottle::refusal(SignInThrottle::LIFETIME),
            $this->element($page['body'], '[role="alert"]')->textContent ?? '',
        );
        static::assertStringContainsString('You are not signed in.', $this->request('GET', '/')['body']);
    }

    #[Test]
    public function saysHowLongIsLeftOnTheCount(): void
    {
        $this->enterWrongPassword(SignInThrottle::ACCOUNT_LIMIT);
        $this->passTime(600);
        $page = $this->signIn();

        static::assertSame('300', $page['retryAfter']);
        static::assertStringContainsString(
            'Too many sign-in attempts. Try again in 5 minutes',
            $this->element($page['body'], '[role="alert"]')->textContent ?? '',
        );
    }

    #[Test]
    public function startsTheAccountAgainAfterASuccess(): void
    {
        $this->enterWrongPassword(SignInThrottle::ACCOUNT_LIMIT - 1);
        $this->signIn();
        $token = $this->token($this->request('GET', '/')['body']);
        $this->request('POST', '/logout', ['csrf' => $token]);
        $this->enterWrongPassword(SignInThrottle::ACCOUNT_LIMIT - 1);

        static::assertSame(303, $this->signIn()['status']);
    }

    abstract protected function passTime(int $seconds): void;

    abstract protected function useAddress(string $address): void;

    private function enterWrongPassword(int $times, string $email = self::EMAIL): void
    {
        for ($i = 0; $i < $times; ++$i) {
            static::assertSame(200, $this->signIn($email, 'wrong password')['status']);
        }
    }

    private function failOnManyAccounts(int $times): void
    {
        for ($i = 0; $i < $times; ++$i) {
            static::assertSame(200, $this->signIn("user{$i}@example.com", 'wrong password')['status']);
        }
    }
}
