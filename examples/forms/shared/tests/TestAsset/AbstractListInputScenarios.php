<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\TestAsset;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * A request can send a list where a field takes one value, such as "name[]=x". Every page must cope
 */
abstract class AbstractListInputScenarios extends AbstractPageScenarios
{
    /** @return iterable<string, array{string, string}> */
    public static function singleValueFields(): iterable
    {
        $pages = [
            '/contact'                               => ['csrf', 'name', 'email', 'message', 'send'],
            '/login'                                 => ['csrf', 'email', 'password', 'remember', 'signin'],
            '/register'                              => ['csrf', 'name', 'email', 'password', 'terms', 'register'],
            '/forgot-password'                       => ['csrf', 'email', 'send'],
            '/reset-password?token=demo-reset-token' => ['csrf', 'password', 'password_confirm', 'save'],
            '/change-password'                       => ['csrf', 'current_password', 'password', 'save'],
            '/profile' => ['csrf', 'name', 'email', 'country', 'website', 'bio', 'contact', 'save'],
            '/order'   => ['csrf', 'reference', 'line_count', 'save'],
            '/avatar'  => ['csrf', 'avatar', 'upload'],
        ];

        foreach ($pages as $path => $fields) {
            foreach ($fields as $field) {
                yield "{$path} {$field}" => [$path, $field];
            }
        }
    }

    #[Test]
    #[DataProvider('singleValueFields')]
    public function answersAListSentToASingleValueFieldWithAPage(string $path, string $field): void
    {
        $token = $this->token($this->request('GET', $path)['body']);
        $page  = $this->request('POST', $path, ['csrf' => $token, $field => ['x']]);

        static::assertSame(200, $page['status']);
        static::assertStringNotContainsString('value="Array"', $page['body']);
        static::assertStringNotContainsString('>Array<', $page['body']);
    }

    #[Test]
    public function asksForARequiredFieldThatWasSentAsAList(): void
    {
        $token = $this->token($this->request('GET', '/contact')['body']);
        $page  = $this->request('POST', '/contact', ['csrf' => $token, 'name' => ['x']]);

        static::assertStringContainsString('Enter your name', $page['body']);
    }
}
