<?php

declare(strict_types=1);

namespace AppTest\Forms\TestAsset;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SensitiveParameter;

/**
 * Behaviour every framework's change password page must show
 */
abstract class AbstractChangePasswordScenarios extends AbstractPageScenarios
{
    /** @return array<string, array{string, string}> */
    public static function passwordPurposes(): array
    {
        return [
            'current'  => ['#current_password', 'current-password'],
            'new'      => ['#password', 'new-password'],
            'repeated' => ['#password_confirm', 'new-password'],
        ];
    }

    #[Test]
    public function changesThePasswordAndRedirects(): void
    {
        $token = $this->token($this->request('GET', '/change-password')['body']);
        $sent  = $this->request('POST', '/change-password', $this->input($token, 'correct horse battery staple'));

        static::assertSame([303, '/change-password'], [$sent['status'], $sent['location']]);
        static::assertStringContainsString(
            'Your password has been changed',
            $this->request('GET', '/change-password')['body'],
        );
    }

    #[Test]
    public function refusesAWrongCurrentPasswordAndEmptiesTheFields(): void
    {
        $token = $this->token($this->request('GET', '/change-password')['body']);
        $page  = $this->request('POST', '/change-password', $this->input($token, 'wrong'));

        static::assertSame(200, $page['status']);
        static::assertSame('#current_password', $this->attribute($page['body'], '.error-summary a', 'href'));
        static::assertSame('true', $this->attribute($page['body'], '#current_password', 'aria-invalid'));
        static::assertSame('', $this->attribute($page['body'], '#current_password', 'value'));
        static::assertSame('', $this->attribute($page['body'], '#password', 'value'));
    }

    #[Test]
    public function rejectsAForgedToken(): void
    {
        $this->request('GET', '/change-password');
        $page = $this->request('POST', '/change-password', $this->input('forged', 'correct horse battery staple'));

        static::assertStringContainsString('This form has expired', $page['body']);
    }

    #[Test]
    public function saysTheConfirmationIsOnlyADemo(): void
    {
        $token = $this->token($this->request('GET', '/change-password')['body']);
        $this->request('POST', '/change-password', $this->input($token, 'correct horse battery staple'));

        static::assertStringContainsString(
            'Demo only',
            $this->element($this->request('GET', '/change-password')['body'], '.demo-note')->textContent ?? '',
        );
    }

    #[Test]
    #[DataProvider('passwordPurposes')]
    public function tellsPasswordManagersWhatEachFieldIsFor(string $selector, string $purpose): void
    {
        $body = $this->request('GET', '/change-password')['body'];

        static::assertSame($purpose, $this->attribute($body, $selector, 'autocomplete'));
    }

    /** @return array<string, string> */
    private function input(
        #[SensitiveParameter]
        string $token,
        #[SensitiveParameter]
        string $current,
    ): array {
        return [
            'csrf'             => $token,
            'current_password' => $current,
            'password'         => 'a quite long new password',
            'password_confirm' => 'a quite long new password',
        ];
    }
}
