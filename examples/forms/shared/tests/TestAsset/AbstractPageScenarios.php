<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\TestAsset;

use Dom\Element;
use Dom\HTMLDocument;
use PHPUnit\Framework\TestCase;

use const LIBXML_NOERROR;

/**
 * Lets shared scenarios drive a real application and inspect its pages
 */
abstract class AbstractPageScenarios extends TestCase
{
    /**
     * @param array<array-key, mixed> $files FakeUpload objects, keyed the way the form names them
     * @return array{status: int, location: string, referrer: string, body: string}
     */
    abstract protected function request(string $method, string $path, array $post = [], array $files = []): array;

    protected function attribute(string $body, string $selector, string $attribute): string
    {
        return (string) $this->element($body, $selector)->getAttribute($attribute);
    }

    protected function element(string $body, string $selector): Element
    {
        $element = HTMLDocument::createFromString($body, LIBXML_NOERROR)->querySelector($selector);

        static::assertNotNull($element, $selector);

        return $element;
    }

    protected function token(string $body): string
    {
        return $this->attribute($body, 'input[name="csrf"]', 'value');
    }
}
