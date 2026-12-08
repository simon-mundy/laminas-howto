<?php

declare(strict_types=1);

namespace AppTest\Auth\Unit;

use App\Auth\SignInThrottle;
use AppTest\Auth\TestAsset\InMemoryAttemptStore;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class SignInThrottleTest extends TestCase
{
    private InMemoryAttemptStore $store;

    private SignInThrottle $throttle;

    /** @return array<string, array{int, string}> */
    public static function waitProvider(): array
    {
        return [
            'a full count'          => [900, 'Too many sign-in attempts. Try again in 15 minutes'],
            'part of a minute over' => [61, 'Too many sign-in attempts. Try again in 2 minutes'],
            'exactly one minute'    => [60, 'Too many sign-in attempts. Try again in 1 minute'],
            'one second'            => [1, 'Too many sign-in attempts. Try again in 1 minute'],
        ];
    }

    #[Test]
    public function allowsAnAccountUpToItsLimit(): void
    {
        $this->tryToSignIn(SignInThrottle::ACCOUNT_LIMIT - 1);

        static::assertSame(0, $this->throttle->wait('sam@example.com', '203.0.113.1'));
    }

    #[Test]
    public function answersTheTimeLeftOnTheAccountCount(): void
    {
        $this->tryToSignIn(SignInThrottle::ACCOUNT_LIMIT);
        $this->store->passTime(100);

        static::assertSame(800, $this->throttle->wait('sam@example.com', '203.0.113.2'));
    }

    #[Test]
    public function answersTheTimeLeftOnTheAddressCount(): void
    {
        $this->failOnManyAccounts();
        $this->store->passTime(240);

        static::assertSame(660, $this->throttle->wait('sam@example.com', '203.0.113.1'));
    }

    #[Test]
    public function doesNotCountAgainstAnAccountWhileTheAddressIsRefused(): void
    {
        $this->failOnManyAccounts();
        $this->tryToSignIn(SignInThrottle::ACCOUNT_LIMIT);

        static::assertSame(0, $this->throttle->wait('sam@example.com', '203.0.113.2'));
    }

    #[Test]
    #[DataProvider('waitProvider')]
    public function givesTheWaitInWholeMinutes(int $seconds, string $message): void
    {
        static::assertSame($message, SignInThrottle::refusal($seconds));
    }

    #[Test]
    public function refusesAnAccountBeyondItsLimitFromAnyAddress(): void
    {
        $this->tryToSignIn(SignInThrottle::ACCOUNT_LIMIT);

        static::assertSame(SignInThrottle::LIFETIME, $this->throttle->wait('SAM@Example.com', '203.0.113.2'));
    }

    #[Test]
    public function refusesAnAddressBeyondItsLimitForAnyAccount(): void
    {
        $this->failOnManyAccounts();

        static::assertSame(SignInThrottle::LIFETIME, $this->throttle->wait('sam@example.com', '203.0.113.1'));
    }

    #[Test]
    public function startsTheAccountAgainAfterASuccess(): void
    {
        $this->tryToSignIn(SignInThrottle::ACCOUNT_LIMIT);
        $this->throttle->succeeded('Sam@example.com', '203.0.113.1');

        static::assertSame(0, $this->throttle->wait('sam@example.com', '203.0.113.1'));
    }

    #[Test]
    public function takesBackOnlyTheSuccessfulAttemptFromTheAddress(): void
    {
        $this->failOnManyAccounts();
        $this->throttle->succeeded('user0@example.com', '203.0.113.1');

        static::assertSame(
            [0, SignInThrottle::LIFETIME],
            [
                $this->throttle->wait('one@example.com', '203.0.113.1'),
                $this->throttle->wait('two@example.com', '203.0.113.1'),
            ],
        );
    }

    #[Override]
    protected function setUp(): void
    {
        $this->store    = new InMemoryAttemptStore();
        $this->throttle = new SignInThrottle($this->store);
    }

    private function failOnManyAccounts(): void
    {
        for ($i = 0; $i < SignInThrottle::ADDRESS_LIMIT; ++$i) {
            $this->throttle->wait("user{$i}@example.com", '203.0.113.1');
        }
    }

    private function tryToSignIn(int $times): void
    {
        for ($i = 0; $i < $times; ++$i) {
            $this->throttle->wait('sam@example.com', '203.0.113.1');
        }
    }
}
