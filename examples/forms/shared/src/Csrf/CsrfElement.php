<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Csrf;

use Laminas\Form\Element;
use Laminas\InputFilter\InputProviderInterface;
use LogicException;
use Override;

/**
 * Hidden field that always renders a fresh token, ignoring whatever was submitted
 *
 * A guard must be set before the form is rendered or validated.
 *
 * @api
 */
final class CsrfElement extends Element implements InputProviderInterface
{
    /** @var array<string, scalar|null> */
    protected $attributes = ['type' => 'hidden'];

    private ?CsrfGuardInterface $guard = null;

    private string $key = '';

    private ?string $token = null;

    /** @return array{name: string, required: true, error_message: string, validators: list<CsrfValidator>} */
    #[Override]
    public function getInputSpecification(): array
    {
        return [
            'name'          => (string) $this->getName(),
            'required'      => true,
            'error_message' => CsrfValidator::MESSAGE,
            'validators'    => [new CsrfValidator($this->guard(), $this->key)],
        ];
    }

    #[Override]
    public function getValue(): string
    {
        return $this->token ??= $this->guard()->generate($this->key);
    }

    /** @param string $key Identifies the form, so that forms do not replace each other's tokens */
    public function setGuard(CsrfGuardInterface $guard, string $key): void
    {
        $this->guard = $guard;
        $this->key   = $key;
        $this->token = null;
    }

    /** @throws LogicException If no guard has been set. */
    private function guard(): CsrfGuardInterface
    {
        return $this->guard ?? throw new LogicException('Call setCsrfGuard() on the form before using it');
    }
}
