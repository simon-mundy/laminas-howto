<?php

declare(strict_types=1);

namespace AppTest\Forms\TestAsset;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Behaviour every framework's forgotten password page must show
 */
abstract class AbstractForgotPasswordScenarios extends AbstractPageScenarios
{
    /** @return array<string, array{string}> */
    public static function addresses(): array
    {
        return ['with an account' => ['sam@example.com'], 'without an account' => ['nobody@example.com']];
    }

    #[Test]
    #[DataProvider('addresses')]
    public function answersEveryAddressTheSameWay(string $email): void
    {
        $token = $this->token($this->request('GET', '/forgot-password')['body']);
        $sent  = $this->request('POST', '/forgot-password', ['csrf' => $token, 'email' => $email]);

        static::assertSame([303, '/forgot-password'], [$sent['status'], $sent['location']]);
        static::assertStringContainsString(
            'If an account uses that address',
            $this->element($this->request('GET', '/forgot-password')['body'], '[role="status"]')->textContent ?? '',
        );
    }

    #[Test]
    public function linksToAWorkingDemoResetPage(): void
    {
        $body = $this->request('GET', '/forgot-password')['body'];
        $link = $this->attribute($body, '.demo-note a', 'href');

        static::assertSame(200, $this->request('GET', $link)['status']);
    }

    #[Test]
    public function redisplaysAMalformedAddressWithALinkedError(): void
    {
        $token = $this->token($this->request('GET', '/forgot-password')['body']);
        $page  = $this->request('POST', '/forgot-password', ['csrf' => $token, 'email' => 'sam']);

        static::assertSame(200, $page['status']);
        static::assertSame('#email', $this->attribute($page['body'], '.error-summary a', 'href'));
        static::assertSame('sam', $this->attribute($page['body'], '#email', 'value'));
    }

    #[Test]
    public function saysTheConfirmationIsOnlyADemo(): void
    {
        $token = $this->token($this->request('GET', '/forgot-password')['body']);
        $this->request('POST', '/forgot-password', ['csrf' => $token, 'email' => 'sam@example.com']);

        static::assertStringContainsString(
            'Demo only',
            $this->element($this->request('GET', '/forgot-password')['body'], '.demo-note')->textContent ?? '',
        );
    }
}
