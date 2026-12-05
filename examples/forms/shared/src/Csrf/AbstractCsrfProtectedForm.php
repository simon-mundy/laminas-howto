<?php

declare(strict_types=1);

namespace LaminasHowto\Forms\Csrf;

use Laminas\Form\Element\Captcha;
use Laminas\Form\Element\File;
use Laminas\Form\Element\MonthSelect;
use Laminas\Form\Element\MultiCheckbox;
use Laminas\Form\Element\Radio;
use Laminas\Form\Element\Select;
use Laminas\Form\ElementInterface;
use Laminas\Form\Form;
use LogicException;
use Override;
use Traversable;

use function is_array;
use function iterator_to_array;

/**
 * Base class for forms submitted with POST
 *
 * Subclasses must call parent::init(). A list sent to a field that takes one value is treated as
 * not sent, because laminas-form cannot redisplay it. Fields inside fieldsets are not checked.
 *
 * @api
 *
 * @template TData
 *
 * @extends Form<TData>
 */
abstract class AbstractCsrfProtectedForm extends Form
{
    #[Override]
    public function init(): void
    {
        $this->add([
            'name' => 'csrf',
            'type' => CsrfElement::class,
        ]);
    }

    /** @throws LogicException If the csrf element has been replaced by another type. */
    public function setCsrfGuard(CsrfGuardInterface $guard): void
    {
        $element = $this->get('csrf');

        if (! $element instanceof CsrfElement) {
            throw new LogicException('The csrf element is missing');
        }

        $element->setGuard($guard, static::class);
    }

    /** @param iterable<mixed, mixed> $data */
    #[Override]
    public function setData(iterable $data): static
    {
        $data = $data instanceof Traversable ? iterator_to_array($data) : $data;

        foreach ($this->getElements() as $element) {
            $name = (string) $element->getName();

            if (! is_array($data[$name] ?? null) || $this->takesList($element)) {
                continue;
            }

            unset($data[$name]);
        }

        parent::setData($data);

        return $this;
    }

    private function takesList(ElementInterface $element): bool
    {
        // Radio buttons extend MultiCheckbox, but only one of them can be chosen
        if ($element instanceof MultiCheckbox) {
            return ! $element instanceof Radio;
        }

        return (
            $element instanceof File
                || $element instanceof Captcha
                || $element instanceof MonthSelect
                || $element instanceof Select
                && (bool) $element->getAttribute('multiple')
        );
    }
}
