<?php

declare(strict_types=1);

return [
    'modules'                 => [
        'Laminas\Filter',
        'Laminas\Form',
        'Laminas\Hydrator',
        'Laminas\I18n',
        'Laminas\InputFilter',
        'Laminas\Mvc\Plugin\FlashMessenger',
        'Laminas\Mvc\Plugin\Identity',
        'Laminas\Router',
        'Laminas\Session',
        'Laminas\Validator',
        'Application',
    ],
    'module_listener_options' => [
        'config_glob_paths' => [],
        'module_paths'      => [__DIR__ . '/../module', __DIR__ . '/../vendor'],
    ],
];
