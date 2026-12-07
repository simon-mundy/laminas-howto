<?php

declare(strict_types=1);

namespace App\Auth;

use PDO;
use Psr\Container\ContainerInterface;

use function time;

/** @api */
final class PdoAttemptStoreFactory
{
    public function __invoke(ContainerInterface $container): PdoAttemptStore
    {
        /** @var array{sign_in: array{attempts_database: string}} $config */
        $config = $container->get('config');

        return new PdoAttemptStore(
            new PDO("sqlite:{$config['sign_in']['attempts_database']}"),
            SignInThrottle::LIFETIME,
            time(...),
        );
    }
}
