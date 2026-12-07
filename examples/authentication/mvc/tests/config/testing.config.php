<?php

declare(strict_types=1);

use ApplicationTest\TestAsset\SilentSendResponseListener;
use Laminas\Mvc\SendResponseListener;

return [
    'service_manager' => [
        'factories' => [
            SendResponseListener::class => static fn(): SilentSendResponseListener => new SilentSendResponseListener(),
        ],
    ],
];
