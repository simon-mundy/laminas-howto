<?php

declare(strict_types=1);

namespace Application;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\View\PrepareFormPresentation;
use Laminas\ServiceManager\Factory\InvokableFactory;
use Laminas\Session\Storage\SessionArrayStorage;

return [
    'service_manager' => [
        'factories' => [
            CsrfGuardInterface::class => Csrf\SessionCsrfGuardFactory::class,
        ],
    ],
    'session_config'  => [
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ],
    'session_storage' => [
        'type' => SessionArrayStorage::class,
    ],
    'view_helpers'    => [
        'aliases'   => ['prepareFormPresentation' => PrepareFormPresentation::class],
        'factories' => [PrepareFormPresentation::class => InvokableFactory::class],
    ],
    'view_manager'    => [
        'doctype'            => 'HTML5',
        'not_found_template' => 'error/404',
        'exception_template' => 'error/index',
        'template_map'       => [
            'layout/layout'   => __DIR__ . '/../view/layout/layout.phtml',
            'error/404'       => __DIR__ . '/../view/error/404.phtml',
            'error/index'     => __DIR__ . '/../view/error/index.phtml',
            'demo::intro'     => __DIR__ . '/../../../vendor/laminas-howto/authentication-shared/demo/intro.phtml',
            'forms::checkbox' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/checkbox.phtml',
            'forms::error-summary' =>
                __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/error-summary.phtml',
            'forms::field'    => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/field.phtml',
        ],
    ],
];
