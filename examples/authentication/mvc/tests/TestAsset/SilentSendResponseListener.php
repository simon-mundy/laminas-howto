<?php

declare(strict_types=1);

namespace ApplicationTest\TestAsset;

use Laminas\EventManager\AbstractListenerAggregate;
use Laminas\EventManager\EventManagerInterface;
use Override;

/**
 * Stops the application printing its response while under test
 */
final class SilentSendResponseListener extends AbstractListenerAggregate
{
    #[Override]
    public function attach(EventManagerInterface $events, $priority = 1): void {}
}
