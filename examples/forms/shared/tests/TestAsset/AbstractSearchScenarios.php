<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\TestAsset;

use Dom\HTMLDocument;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use function str_repeat;
use function strtok;
use function trim;

use const LIBXML_NOERROR;

/**
 * Behaviour every framework's search page must show
 */
abstract class AbstractSearchScenarios extends AbstractPageScenarios
{
    /** @return array<string, array{string, string, string}> */
    public static function accessibleAttributes(): array
    {
        return [
            'sent with get'  => ['search form', 'method', 'get'],
            'search field'   => ['#q', 'type', 'search'],
            'keyboard hint'  => ['#q', 'enterkeyhint', 'search'],
            'category names' => ['fieldset input', 'name', 'categories[]'],
        ];
    }

    /** @return array<string, array{string, list<string>}> */
    public static function searches(): array
    {
        $all = ['Desk lamp', 'Floor lamp', 'Fountain pen', 'Notebook', 'Oak desk', 'Office chair'];

        return [
            'no query'                  => ['', $all],
            'empty fields'              => ['?q=&sort=', $all],
            'a name, ignoring case'     => ['?q=+LAMP+', ['Desk lamp', 'Floor lamp']],
            'one category'              => ['?categories%5B%5D=lighting', ['Desk lamp', 'Floor lamp']],
            'category without brackets' => ['?categories=lighting', ['Desk lamp', 'Floor lamp']],
            'two categories'            => [
                '?categories%5B%5D=lighting&categories%5B%5D=furniture',
                ['Desk lamp', 'Floor lamp', 'Oak desk', 'Office chair'],
            ],
            'in stock with a name'      => ['?q=desk&in_stock=1', ['Desk lamp']],
            'cheapest first'         => ['?q=lamp&sort=price&categories%5B%5D=lighting', ['Desk lamp', 'Floor lamp']],
            'unknown parameters'     => ['?q=pen&utm_source=mail', ['Fountain pen']],
            'list instead of a name' => ['?q%5B%5D=x', $all],
            'list instead of a tick' => ['?in_stock%5B%5D=1', $all],
            'list instead of a sort' => ['?sort%5Ba%5D%5Bb%5D=x', $all],
            'nothing matches'        => ['?q=piano', []],
        ];
    }

    /** @return array<string, array{string, string}> */
    public static function tamperedSearches(): array
    {
        return [
            'unknown category'      => ['?categories%5B%5D=pianos', 'Choose categories from the list'],
            'nested category'       => ['?categories%5B%5D%5B%5D=x', 'Choose categories from the list'],
            'category not in UTF-8' => ['?categories%5B%5D=%FF', 'Choose categories from the list'],
            'unknown tick'          => ['?in_stock=on', 'Tick or untick the stock filter'],
            'unknown sort'          => ['?sort=colour', 'Choose a sort order from the list'],
            'name too long'         => ['?q=' . str_repeat('x', 101), 'Search for 100 characters or fewer'],
        ];
    }

    #[Test]
    public function answersAHeadRequest(): void
    {
        static::assertSame(200, $this->request('HEAD', '/search?q=pen')['status']);
    }

    #[Test]
    public function copesWithATermThatIsNotUtf8(): void
    {
        $page = $this->request('GET', '/search?q=%FF');

        static::assertSame(200, $page['status']);
    }

    #[Test]
    public function escapesTheTermItRepeats(): void
    {
        $page = $this->request('GET', '/search?q=%22%3E%3Cscript%3E');

        static::assertStringNotContainsString('<script>', $page['body']);
    }

    #[Test]
    #[DataProvider('tamperedSearches')]
    public function explainsAnInvalidSearchWithoutResults(string $query, string $message): void
    {
        $page = $this->request('GET', "/search{$query}");

        static::assertSame(200, $page['status']);
        static::assertStringContainsString($message, $page['body']);
        static::assertSame([], $this->names($page['body']));
    }

    #[Test]
    public function keepsTheSearchInTheFields(): void
    {
        $page = $this->request('GET', '/search?q=lamp&categories%5B%5D=lighting&in_stock=1&sort=price');
        $body = $page['body'];

        static::assertSame('lamp', $this->attribute($body, '#q', 'value'));
        static::assertTrue($this->element($body, 'input[value="lighting"]')->hasAttribute('checked'));
        static::assertTrue($this->element($body, '#in_stock')->hasAttribute('checked'));
        static::assertTrue($this->element($body, 'option[value="price"]')->hasAttribute('selected'));
    }

    /** @param list<string> $expected */
    #[Test]
    #[DataProvider('searches')]
    public function listsTheMatchingProducts(string $query, array $expected): void
    {
        $page = $this->request('GET', "/search{$query}");

        static::assertSame(200, $page['status']);
        static::assertStringNotContainsString('error-summary', $page['body']);
        static::assertSame($expected, $this->names($page['body']));
    }

    #[Test]
    public function namesTheResultInTheTitle(): void
    {
        $page = $this->request('GET', '/search?q=pen');

        static::assertStringContainsString('1 product found for “pen” - Search products', $this->title($page['body']));
    }

    #[Test]
    public function refusesToBePosted(): void
    {
        $page = $this->request('POST', '/search', ['q' => 'lamp']);

        static::assertSame(405, $page['status']);
    }

    #[Test]
    #[DataProvider('accessibleAttributes')]
    public function rendersASearchPeopleCanUse(string $selector, string $attribute, string $expected): void
    {
        $page = $this->request('GET', '/search');

        static::assertSame($expected, $this->attribute($page['body'], $selector, $attribute));
    }

    #[Test]
    public function sortsByPrice(): void
    {
        $page = $this->request('GET', '/search?in_stock=1&sort=price');

        static::assertSame(['Notebook', 'Fountain pen', 'Desk lamp', 'Office chair'], $this->names($page['body']));
    }

    /** @return list<string> */
    private function names(string $body): array
    {
        $names = [];

        foreach (HTMLDocument::createFromString($body, LIBXML_NOERROR)->querySelectorAll('.results li') as $item) {
            $names[] = trim((string) strtok((string) $item->textContent, ','));
        }

        return $names;
    }

    private function title(string $body): string
    {
        return (string) $this->element($body, 'title')->textContent;
    }
}
