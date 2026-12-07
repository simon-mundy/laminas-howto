<?php

declare(strict_types=1);

namespace AppTest\Auth\Unit;

use App\Auth\SignInThrottle;
use AppTest\Auth\TestAsset\InMemoryAttemptStore;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class SignInThrottleTest extends TestCase
{
    private SignInThrottle $throttle;

    #[Test]
    public function allowsAnAccountUpToItsLimit(): void
    {
        $this->tryToSignIn(SignInThrottle::ACCOUNT_LIMIT - 1);

        static::assertTrue($this->throttle->allows('sam@example.com', '203.0.113.1'));
    }

    #[Test]
    public function doesNotCountAgainstAnAccountWhileTheAddressIsRefused(): void
    {
        for ($i = 0; $i < SignInThrottle::ADDRESS_LIMIT; ++$i) {
            $this->throttle->allows("user{$i}@example.com", '203.0.113.1');
        }
        $this->tryToSignIn(SignInThrottle::ACCOUNT_LIMIT);

        static::assertTrue($this->throttle->allows('sam@example.com', '203.0.113.2'));
    }

    #[Test]
    public function refusesAnAccountBeyondItsLimitFromAnyAddress(): void
    {
        $this->tryToSignIn(SignInThrottle::ACCOUNT_LIMIT);

        static::assertFalse($this->throttle->allows('SAM@Example.com', '203.0.113.2'));
    }

    #[Test]
    public function refusesAnAddressBeyondItsLimitForAnyAccount(): void
    {
        for ($i = 0; $i < SignInThrottle::ADDRESS_LIMIT; ++$i) {
            $this->throttle->allows("user{$i}@example.com", '203.0.113.1');
        }

        static::assertFalse($this->throttle->allows('sam@example.com', '203.0.113.1'));
    }

    #[Test]
    public function startsTheAccountAgainAfterASuccess(): void
    {
        $this->tryToSignIn(SignInThrottle::ACCOUNT_LIMIT);
        $this->throttle->succeeded('Sam@example.com', '203.0.113.1');

        static::assertTrue($this->throttle->allows('sam@example.com', '203.0.113.1'));
    }

    #[Test]
    public function takesBackOnlyTheSuccessfulAttemptFromTheAddress(): void
    {
        for ($i = 0; $i < SignInThrottle::ADDRESS_LIMIT; ++$i) {
            $this->throttle->allows("user{$i}@example.com", '203.0.113.1');
        }
        $this->throttle->succeeded('user0@example.com', '203.0.113.1');

        static::assertTrue($this->throttle->allows('one@example.com', '203.0.113.1'));
        static::assertFalse($this->throttle->allows('two@example.com', '203.0.113.1'));
    }

    #[Override]
    protected function setUp(): void
    {
        $this->throttle = new SignInThrottle(new InMemoryAttemptStore());
    }

    private function tryToSignIn(int $times): void
    {
        for ($i = 0; $i < $times; ++$i) {
            $this->throttle->allows('sam@example.com', '203.0.113.1');
        }
    }
}
