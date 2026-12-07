<?php

declare(strict_types=1);

namespace AppTest\Auth\TestAsset;

use AppTest\Auth\Trait\SignsInTrait;
use AppTest\Forms\TestAsset\AbstractPageScenarios;
use PHPUnit\Framework\Attributes\Test;

/**
 * Behaviour every framework must show for a page that needs someone to be signed in
 */
abstract class AbstractProtectedPageScenarios extends AbstractPageScenarios
{
    use SignsInTrait;

    #[Test]
    public function answersNotFoundForAnUnknownAddress(): void
    {
        static::assertSame(404, $this->request('GET', '/no-such-page')['status']);
    }

    #[Test]
    public function asksAgainAfterSigningOut(): void
    {
        $this->signIn();
        $token = $this->token($this->request('GET', '/')['body']);
        $this->request('POST', '/logout', ['csrf' => $token]);

        static::assertSame('/login', $this->request('GET', '/account')['location']);
    }

    #[Test]
    public function doesNotRememberThePageAfterAPost(): void
    {
        $this->request('POST', '/account', ['anything' => 'at all']);

        static::assertSame('/', $this->signIn()['location']);
    }

    #[Test]
    public function doesNotSignInFromCredentialsPostedToAProtectedPage(): void
    {
        $sent = $this->request('POST', '/account', $this->credentials('forged'));

        static::assertSame('/login', $sent['location']);
        static::assertStringContainsString('You are not signed in.', $this->request('GET', '/')['body']);
    }

    #[Test]
    public function forgetsTheRememberedPageAtSignOut(): void
    {
        $this->request('GET', '/account');
        $this->signIn();
        $token = $this->token($this->request('GET', '/')['body']);
        $this->request('POST', '/logout', ['csrf' => $token]);

        static::assertSame('/', $this->signIn()['location']);
    }

    #[Test]
    public function ignoresAReturnAddressSuppliedByTheVisitor(): void
    {
        $address = '/login?return=https://evil.example/';
        $token   = $this->token($this->request('GET', $address)['body']);

        static::assertSame('/', $this->request('POST', $address, $this->credentials($token))['location']);
    }

    #[Test]
    public function remembersThePageThroughAFailedAttempt(): void
    {
        $this->request('GET', '/account');
        $this->signIn(password: 'wrong password');

        static::assertSame('/account', $this->signIn()['location']);
    }

    #[Test]
    public function returnsTheVisitorToThePageTheyAskedFor(): void
    {
        $this->request('GET', '/account?tab=billing');
        $sent = $this->signIn();

        static::assertSame(303, $sent['status']);
        static::assertSame('/account?tab=billing', $sent['location']);
        static::assertStringContainsString('You are signed in.', $this->request('GET', $sent['location'])['body']);
    }

    #[Test]
    public function sendsAVisitorWhoIsNotSignedInToSignIn(): void
    {
        $page = $this->request('GET', '/account');

        static::assertSame(303, $page['status']);
        static::assertSame('/login', $page['location']);
        static::assertStringNotContainsString('can see this page', $page['body']);
    }

    #[Test]
    public function showsThePageToSomeoneSignedIn(): void
    {
        $this->signIn();
        $page = $this->request('GET', '/account');

        static::assertSame(200, $page['status']);
        static::assertSame(self::EMAIL, $this->element($page['body'], 'main strong')->textContent);
        static::assertStringContainsString(
            'Demo of a protected page',
            $this->element($page['body'], '.demo-note')->textContent ?? '',
        );
    }
}
