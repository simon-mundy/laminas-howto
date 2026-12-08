<?php

declare(strict_types=1);

namespace AppTest\Forms\TestAsset;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SensitiveParameter;

/**
 * Behaviour every framework's contact page must show
 */
abstract class AbstractContactScenarios extends AbstractPageScenarios
{
    /** @return array<string, array{string, string, string}> */
    public static function accessibleAttributes(): array
    {
        return [
            'page language'             => ['html', 'lang', 'en'],
            'name autofill'             => ['#name', 'autocomplete', 'name'],
            'email autofill'            => ['#email', 'autocomplete', 'email'],
            'email keyboard'            => ['#email', 'type', 'email'],
            'no auto capitals in email' => ['#email', 'autocapitalize', 'none'],
            'name label'                => ['label[for="name"]', 'for', 'name'],
            'message hint'              => ['#message', 'aria-describedby', 'message-hint'],
        ];
    }

    #[Test]
    public function answersThePrerequisiteExample(): void
    {
        static::assertStringContainsString('Hello', $this->request('GET', '/hello')['body']);
    }

    #[Test]
    #[DataProvider('accessibleAttributes')]
    public function describesEachFieldToBrowsersAndAssistiveTechnology(
        string $selector,
        string $attribute,
        string $expected,
    ): void {
        $body = $this->request('GET', '/contact')['body'];

        static::assertSame($expected, $this->attribute($body, $selector, $attribute));
    }

    #[Test]
    public function explainsWhatTheDemoIsFor(): void
    {
        $body = $this->request('GET', '/contact')['body'];

        static::assertStringContainsString('Nothing is sent', $this->element($body, '.demo-note')->textContent ?? '');
    }

    #[Test]
    public function linksErrorsToTheirFields(): void
    {
        $token = $this->token($this->request('GET', '/contact')['body']);
        $body  = $this->request('POST', '/contact', $this->input($token, 'Hi'))['body'];

        static::assertStringContainsString('<title>Error: Contact us</title>', $body);
        static::assertSame('true', $this->attribute($body, '#message', 'aria-invalid'));
        static::assertSame('message-hint message-error', $this->attribute($body, '#message', 'aria-describedby'));
        static::assertSame('#message', $this->attribute($body, '.error-summary a', 'href'));
    }

    #[Test]
    public function redirectsAfterAValidSubmissionAndConfirmsIt(): void
    {
        $token = $this->token($this->request('GET', '/contact')['body']);
        $sent  = $this->request('POST', '/contact', $this->input($token));

        static::assertSame(303, $sent['status']);
        static::assertSame('/contact', $sent['location']);
        static::assertStringContainsString('your message has been sent', $this->request('GET', '/contact')['body']);
    }

    #[Test]
    public function redisplaysInvalidInputWithErrorsAndAWorkingToken(): void
    {
        $first   = $this->token($this->request('GET', '/contact')['body']);
        $invalid = $this->request('POST', '/contact', $this->input($first, 'Hi'));

        static::assertSame(200, $invalid['status']);
        static::assertStringContainsString('must be at least 10 characters', $invalid['body']);
        static::assertSame('sam@example.com', $this->attribute($invalid['body'], '#email', 'value'));

        $second = $this->token($invalid['body']);

        static::assertNotSame($first, $second);
        static::assertSame(303, $this->request('POST', '/contact', $this->input($second))['status']);
    }

    #[Test]
    public function rejectsAForgedToken(): void
    {
        $this->request('GET', '/contact');
        $page = $this->request('POST', '/contact', $this->input('forged'));

        static::assertSame(200, $page['status']);
        static::assertStringContainsString('This form has expired', $page['body']);
    }

    #[Test]
    public function rejectsAReusedToken(): void
    {
        $token = $this->token($this->request('GET', '/contact')['body']);
        $this->request('POST', '/contact', $this->input($token));
        $replay = $this->request('POST', '/contact', $this->input($token));

        static::assertStringContainsString('This form has expired', $replay['body']);
    }

    #[Test]
    public function saysTheConfirmationIsOnlyADemo(): void
    {
        $token = $this->token($this->request('GET', '/contact')['body']);
        $this->request('POST', '/contact', $this->input($token));

        static::assertStringContainsString(
            'Demo only',
            $this->element($this->request('GET', '/contact')['body'], '.demo-note')->textContent ?? '',
        );
    }

    #[Test]
    public function showsAnEmptyForm(): void
    {
        $page = $this->request('GET', '/contact');

        static::assertSame(200, $page['status']);
        static::assertStringContainsString('name="message"', $page['body']);
        static::assertNotSame('', $this->token($page['body']));
    }

    #[Test]
    public function writesHtml5Markup(): void
    {
        $body = $this->request('GET', '/contact')['body'];

        static::assertFalse($this->element($body, 'form')->hasAttribute('action'));
        static::assertSame('', $this->attribute($body, '#name', 'required'));
    }

    /** @return array<string, string> */
    private function input(#[SensitiveParameter] string $token, string $message = 'I would like to know more.'): array
    {
        return ['csrf' => $token, 'name' => 'Sam', 'email' => 'sam@example.com', 'message' => $message];
    }
}
