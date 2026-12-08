<?php

declare(strict_types=1);

namespace AppTest\Forms\TestAsset;

use App\Forms\Profile\ProfileForm;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SensitiveParameter;

/**
 * Behaviour every framework's profile page must show
 */
abstract class AbstractProfileScenarios extends AbstractPageScenarios
{
    /** @return array<string, array{string, string, string}> */
    public static function accessibleAttributes(): array
    {
        return [
            'stored name'       => ['#name', 'value', 'Sam Taylor'],
            'name autofill'     => ['#name', 'autocomplete', 'name'],
            'email autofill'    => ['#email', 'autocomplete', 'email'],
            'stored country'    => ['#country option[selected]', 'value', 'AU'],
            'country autofill'  => ['#country', 'autocomplete', 'country'],
            'web keyboard'      => ['#website', 'type', 'url'],
            'web autofill'      => ['#website', 'autocomplete', 'url'],
            'description hint'  => ['#bio', 'aria-describedby', 'bio-hint'],
            'stored preference' => ['input[name="contact"][checked]', 'value', 'email'],
        ];
    }

    /** @return array<string, array{string, string, string, string}> */
    public static function failures(): array
    {
        return [
            'taken address'  => ['email', 'pat@example.com', ProfileForm::EMAIL_TAKEN, '#email'],
            'no country'     => ['country', '', 'Choose your country', '#country'],
            'script address' => ['website', 'javascript:alert(1)', 'starts with http', '#website'],
            'no preference'  => ['contact', '', 'Choose how we should contact you', '#contact'],
        ];
    }

    #[Test]
    public function describesTheRadioGroupWithItsError(): void
    {
        $token = $this->token($this->request('GET', '/profile')['body']);
        $body  = $this->request('POST', '/profile', [...$this->input($token), 'contact' => ''])['body'];

        static::assertSame('contact-error', $this->attribute($body, 'fieldset', 'aria-describedby'));
        static::assertSame('true', $this->attribute($body, '#contact', 'aria-invalid'));
    }

    #[Test]
    public function explainsWhatTheDemoIsFor(): void
    {
        $body = $this->request('GET', '/profile')['body'];

        static::assertStringContainsString('Nothing is saved', $this->element($body, '.demo-note')->textContent ?? '');
    }

    #[Test]
    public function groupsTheRadioButtonsUnderTheirQuestion(): void
    {
        $body = $this->request('GET', '/profile')['body'];

        static::assertSame('How should we contact you?', $this->element($body, 'fieldset legend')->textContent);
    }

    #[Test]
    #[DataProvider('failures')]
    public function redisplaysWhatWasTypedWithALinkedError(
        string $field,
        string $value,
        string $message,
        string $link,
    ): void {
        $token = $this->token($this->request('GET', '/profile')['body']);
        $page  = $this->request('POST', '/profile', [...$this->input($token), 'name' => 'Samantha', $field => $value]);

        static::assertSame(200, $page['status']);
        static::assertStringContainsString($message, $page['body']);
        static::assertSame($link, $this->attribute($page['body'], '.error-summary a', 'href'));
        static::assertSame('Samantha', $this->attribute($page['body'], '#name', 'value'));
    }

    #[Test]
    public function rejectsAForgedToken(): void
    {
        $this->request('GET', '/profile');
        $page = $this->request('POST', '/profile', $this->input('forged'));

        static::assertStringContainsString('This form has expired', $page['body']);
    }

    #[Test]
    public function savesValidChangesAndRedirects(): void
    {
        $token = $this->token($this->request('GET', '/profile')['body']);
        $sent  = $this->request('POST', '/profile', [...$this->input($token), 'name' => 'Samantha']);

        static::assertSame(303, $sent['status']);
        static::assertSame('/profile', $sent['location']);
        static::assertStringContainsString('Saved the profile for Samantha', $this->request('GET', '/profile')['body']);
    }

    #[Test]
    public function saysTheConfirmationIsOnlyADemo(): void
    {
        $token = $this->token($this->request('GET', '/profile')['body']);
        $this->request('POST', '/profile', [...$this->input($token), 'name' => 'Samantha']);

        static::assertStringContainsString(
            'Demo only',
            $this->element($this->request('GET', '/profile')['body'], '.demo-note')->textContent ?? '',
        );
    }

    #[Test]
    #[DataProvider('accessibleAttributes')]
    public function showsTheStoredDetails(string $selector, string $attribute, string $expected): void
    {
        $body = $this->request('GET', '/profile')['body'];

        static::assertSame($expected, $this->attribute($body, $selector, $attribute));
    }

    /** @return array<string, string> */
    private function input(
        #[SensitiveParameter]
        string $token,
    ): array {
        return [
            'csrf'    => $token,
            'name'    => 'Sam Taylor',
            'email'   => 'sam@example.com',
            'country' => 'AU',
            'website' => '',
            'bio'     => '',
            'contact' => 'email',
        ];
    }
}
