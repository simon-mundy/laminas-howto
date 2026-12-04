<?php

declare(strict_types=1);

namespace LaminasHowto\Forms\Csrf;

use Laminas\Form\Form;
use LogicException;
use Override;

/**
 * Base class for forms submitted with POST
 *
 * Subclasses must call parent::init().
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
}
