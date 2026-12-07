<?php

declare(strict_types=1);

namespace App;

use App\Forms\View\PrepareFormPresentation;
use Laminas\ServiceManager\Factory\InvokableFactory;

/**
 * Settings every page needs. Each chapter adds its own provider
 *
 * @api
 */
final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'view_helper_config' => ['doctype' => 'HTML5'],
            'view_helpers'       => [
                'aliases'   => ['prepareFormPresentation' => PrepareFormPresentation::class],
                'factories' => [PrepareFormPresentation::class => InvokableFactory::class],
            ],
            'session'            => [
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
            ],
            'templates'          => [
                'layout' => 'layout::default',
                'paths'  => [
                    'auth'   => [__DIR__ . '/../../vendor/laminas-howto/authentication-shared/templates'],
                    'demo'   => [__DIR__ . '/../../vendor/laminas-howto/authentication-shared/demo'],
                    'error'  => [__DIR__ . '/../../templates/error'],
                    'forms'  => [__DIR__ . '/../../vendor/laminas-howto/forms-shared/templates'],
                    'layout' => [__DIR__ . '/../../templates/layout'],
                ],
            ],
        ];
    }
}
