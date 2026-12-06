<?php

declare(strict_types=1);

namespace Application;

use Laminas\Session\Storage\SessionArrayStorage;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;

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
    'view_manager'    => [
        'doctype'            => 'HTML5',
        'not_found_template' => 'error/404',
        'exception_template' => 'error/index',
        'template_map'       => [
            'layout/layout'   => __DIR__ . '/../view/layout/layout.phtml',
            'error/404'       => __DIR__ . '/../view/error/404.phtml',
            'error/index'     => __DIR__ . '/../view/error/index.phtml',
            'demo::intro'     => __DIR__ . '/../../../vendor/practical-code/forms-shared/demo/intro.phtml',
            'forms::checkbox' => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/checkbox.phtml',
            'forms::error-summary' =>
                __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/error-summary.phtml',
            'forms::field'    => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/field.phtml',
        ],
    ],
];
