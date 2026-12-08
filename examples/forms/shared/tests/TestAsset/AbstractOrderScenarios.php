<?php

declare(strict_types=1);

namespace AppTest\Forms\TestAsset;

use Dom\HTMLDocument;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use SensitiveParameter;

use function array_fill;
use function array_unique;
use function array_values;

use const LIBXML_NOERROR;

/**
 * Behaviour every framework's order page must show
 */
abstract class AbstractOrderScenarios extends AbstractPageScenarios
{
    /** @return array<string, array{string, string, string}> */
    public static function accessibleAttributes(): array
    {
        return [
            'stored reference'    => ['#reference', 'value', 'PO-1001'],
            'first line'          => ['#line-1-description', 'value', 'Notebooks'],
            'second line'         => ['#line-2-description', 'value', 'Desk lamp'],
            'quantity keyboard'   => ['#line-1-quantity', 'inputmode', 'numeric'],
            'price keyboard'      => ['#line-1-price', 'inputmode', 'decimal'],
            'price hint'          => ['#line-2-price', 'aria-describedby', 'line-2-price-hint'],
            'skips validation'    => ['#add_line', 'formnovalidate', 'formnovalidate'],
            'hidden first button' => ['form input[type="submit"]', 'name', 'save'],
        ];
    }

    /** @return array<string, array{mixed}> */
    public static function malformedLines(): array
    {
        return [
            'text instead of lines'  => ['zzz'],
            'text instead of a line' => [['zzz']],
            'list instead of text'   => [[['description' => ['x'], 'quantity' => ['1'], 'price' => ['1']]]],
        ];
    }

    #[Test]
    public function addsALineWithoutValidatingAndThenSavesIt(): void
    {
        $token = $this->token($this->request('GET', '/order')['body']);
        $added = $this->request('POST', '/order', [...$this->input($token), 'reference' => '', 'add_line' => 'Add']);

        static::assertSame(200, $added['status']);
        static::assertSame('', $this->attribute($added['body'], '#line-3-description', 'value'));
        static::assertTrue($this->element($added['body'], '#line-3-description')->hasAttribute('autofocus'));
        static::assertStringNotContainsString('There is a problem', $added['body']);

        $input            = $this->input($this->token($added['body']));
        $input['lines'][] = ['description' => 'Stapler', 'quantity' => '1', 'price' => '4.25'];

        $saved = $this->request('POST', '/order', $input);

        static::assertSame([303, '/order'], [$saved['status'], $saved['location']]);
        static::assertStringContainsString('Total: 65.25', $this->request('GET', '/order')['body']);
    }

    #[Test]
    #[DataProvider('malformedLines')]
    public function answersMalformedInputWithTheForm(mixed $lines): void
    {
        $token = $this->token($this->request('GET', '/order')['body']);
        $page  = $this->request('POST', '/order', [...$this->input($token), 'lines' => $lines]);

        static::assertSame(200, $page['status']);
        static::assertStringContainsString('Line 1: Enter a description', $page['body']);
    }

    #[Test]
    public function explainsWhatTheDemoIsFor(): void
    {
        $body = $this->request('GET', '/order')['body'];

        static::assertStringContainsString('Nothing is saved', $this->element($body, '.demo-note')->textContent ?? '');
    }

    #[Test]
    public function limitsTheNumberOfLines(): void
    {
        $token          = $this->token($this->request('GET', '/order')['body']);
        $input          = $this->input($token);
        $input['lines'] = array_fill(0, 21, $input['lines'][0]);
        $body           = $this->request('POST', '/order', $input)['body'];

        static::assertStringContainsString('An order can have up to 20 lines', $body);
        static::assertStringNotContainsString('id="add_line"', $body);
        static::assertStringNotContainsString('line-21-description', $body);
    }

    #[Test]
    public function namesTheLineInEachErrorAndLinksToTheField(): void
    {
        $token                      = $this->token($this->request('GET', '/order')['body']);
        $input                      = $this->input($token);
        $input['lines'][1]['price'] = 'free';
        $page                       = $this->request('POST', '/order', $input);
        $link                       = $this->element($page['body'], '.error-summary a');

        static::assertSame(200, $page['status']);
        static::assertSame('#line-2-price', $link->getAttribute('href'));
        static::assertSame('Line 2: Enter a unit price as an amount, such as 12.50', $link->textContent);
        static::assertSame('free', $this->attribute($page['body'], '#line-2-price', 'value'));
        static::assertSame('true', $this->attribute($page['body'], '#line-2-price', 'aria-invalid'));
    }

    #[Test]
    public function rejectsAForgedToken(): void
    {
        $this->request('GET', '/order');
        $page = $this->request('POST', '/order', $this->input('forged'));

        static::assertStringContainsString('This form has expired', $page['body']);
    }

    #[Test]
    public function removesALineAndRenumbersTheRest(): void
    {
        $token                       = $this->token($this->request('GET', '/order')['body']);
        $input                       = $this->input($token);
        $input['lines'][0]['remove'] = '1';
        $body                        = $this->request('POST', '/order', $input)['body'];

        static::assertSame('Desk lamp', $this->attribute($body, '#line-1-description', 'value'));
        static::assertStringNotContainsString('line-2-description', $body);
        static::assertStringNotContainsString('Remove line', $body);
        static::assertTrue($this->element($body, '#add_line')->hasAttribute('autofocus'));
        static::assertSame('line-removed', $this->attribute($body, '#add_line', 'aria-describedby'));
        static::assertSame(
            'Line 1 was removed. Any lines after it have moved up.',
            $this->element($body, '#line-removed')->textContent,
        );
    }

    #[Test]
    public function saysTheConfirmationIsOnlyADemo(): void
    {
        $token = $this->token($this->request('GET', '/order')['body']);
        $this->request('POST', '/order', $this->input($token));

        static::assertStringContainsString(
            'Demo only',
            $this->element($this->request('GET', '/order')['body'], '.demo-note')->textContent ?? '',
        );
    }

    #[Test]
    #[DataProvider('accessibleAttributes')]
    public function showsTheStoredOrder(string $selector, string $attribute, string $expected): void
    {
        $body = $this->request('GET', '/order')['body'];

        static::assertSame($expected, $this->attribute($body, $selector, $attribute));
    }

    #[Test]
    public function usesEachIdOnlyOnce(): void
    {
        $body = $this->request('GET', '/order')['body'];
        $ids  = [];

        foreach (HTMLDocument::createFromString($body, LIBXML_NOERROR)->querySelectorAll('[id]') as $element) {
            $ids[] = $element->getAttribute('id');
        }

        static::assertSame(array_values(array_unique($ids)), $ids);
    }

    /** @return array{csrf: string, reference: string, lines: list<array<string, string>>} */
    private function input(#[SensitiveParameter] string $token): array
    {
        return [
            'csrf'      => $token,
            'reference' => 'PO-1001',
            'lines'     => [
                ['description' => 'Notebooks', 'quantity' => '10', 'price' => '3.50'],
                ['description' => 'Desk lamp', 'quantity' => '1', 'price' => '26.00'],
            ],
        ];
    }
}
