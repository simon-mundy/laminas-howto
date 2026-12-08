<?php

declare(strict_types=1);

namespace AppTest\Forms\TestAsset;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SensitiveParameter;

/**
 * Behaviour every framework's reset password page must show
 */
abstract class AbstractResetPasswordScenarios extends AbstractPageScenarios
{
    private const string PAGE = '/reset-password?token=demo-reset-token';

    /** @return array<string, array{string, string}> */
    public static function badLinks(): array
    {
        return [
            'no token'        => ['GET', '/reset-password'],
            'wrong token'     => ['GET', '/reset-password?token=wrong'],
            'list of tokens'  => ['GET', '/reset-password?token[]=demo-reset-token'],
            'posted bad link' => ['POST', '/reset-password?token=wrong'],
        ];
    }

    #[Test]
    public function keepsTheTokenOutOfReferrers(): void
    {
        static::assertSame('no-referrer', $this->request('GET', self::PAGE)['referrer']);
    }

    #[Test]
    public function offersNewPasswordFieldsToPasswordManagers(): void
    {
        $body = $this->request('GET', self::PAGE)['body'];

        static::assertSame(
            ['new-password', 'new-password'],
            [
                $this->attribute($body, '#password', 'autocomplete'),
                $this->attribute($body, '#password_confirm', 'autocomplete'),
            ],
        );
    }

    #[Test]
    public function redisplaysEmptyPasswordFieldsWithALinkedError(): void
    {
        $token = $this->token($this->request('GET', self::PAGE)['body']);
        $page  = $this->request('POST', self::PAGE, $this->input($token, 'short'));

        static::assertSame([200, 'no-referrer'], [$page['status'], $page['referrer']]);
        static::assertSame('#password', $this->attribute($page['body'], '.error-summary a', 'href'));
        static::assertSame('', $this->attribute($page['body'], '#password', 'value'));
    }

    #[Test]
    #[DataProvider('badLinks')]
    public function refusesABadLinkWithoutShowingTheForm(string $method, string $path): void
    {
        $page = $this->request($method, $path);

        static::assertSame([400, 'no-referrer'], [$page['status'], $page['referrer']]);
        static::assertStringNotContainsString('type="password"', $page['body']);
        static::assertSame('/forgot-password', $this->attribute($page['body'], 'h1 ~ p a', 'href'));
    }

    #[Test]
    public function rejectsAForgedToken(): void
    {
        $this->request('GET', self::PAGE);
        $page = $this->request('POST', self::PAGE, $this->input('forged', 'a quite long new password'));

        static::assertStringContainsString('This form has expired', $page['body']);
    }

    #[Test]
    public function saysTheConfirmationIsOnlyADemo(): void
    {
        $token = $this->token($this->request('GET', self::PAGE)['body']);
        $this->request('POST', self::PAGE, $this->input($token, 'a quite long new password'));

        static::assertStringContainsString(
            'Demo only',
            $this->element($this->request('GET', '/login')['body'], '.demo-note')->textContent ?? '',
        );
    }

    #[Test]
    public function sendsPeopleToSignInAfterwards(): void
    {
        $token = $this->token($this->request('GET', self::PAGE)['body']);
        $sent  = $this->request('POST', self::PAGE, $this->input($token, 'a quite long new password'));

        static::assertSame([303, '/login', 'no-referrer'], [$sent['status'], $sent['location'], $sent['referrer']]);
        static::assertStringContainsString('Your password has been changed', $this->request('GET', '/login')['body']);
    }

    /** @return array<string, string> */
    private function input(
        #[SensitiveParameter]
        string $token,
        #[SensitiveParameter]
        string $password,
    ): array {
        return ['csrf' => $token, 'password' => $password, 'password_confirm' => $password];
    }
}
