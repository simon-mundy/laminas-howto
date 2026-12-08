<?php

declare(strict_types=1);

namespace App\Auth;

use Closure;
use Override;
use PDO;
use PDOStatement;

/**
 * Stands in for your own storage, using SQLite. Counts expire a fixed time after the first attempt
 *
 * @api
 */
final readonly class PdoAttemptStore implements AttemptStoreInterface
{
    /** @param Closure(): int $now The current time in seconds */
    public function __construct(
        private PDO $pdo,
        private int $lifetime,
        private Closure $now,
    ) {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS sign_in_attempts '
                . '(id TEXT PRIMARY KEY, attempts INTEGER NOT NULL, expires INTEGER NOT NULL)',
        );
    }

    #[Override]
    public function forget(string $key): void
    {
        $this->run('DELETE FROM sign_in_attempts WHERE id = ?', [$key]);
    }

    #[Override]
    public function record(string $key): AttemptCount
    {
        $now = ($this->now)();
        $this->run('DELETE FROM sign_in_attempts WHERE expires <= ?', [$now]);

        $statement = $this->run(
            'INSERT INTO sign_in_attempts (id, attempts, expires) VALUES (?, 1, ?) '
                . 'ON CONFLICT (id) DO UPDATE SET attempts = attempts + 1 RETURNING attempts, expires',
            [$key, $now + $this->lifetime],
        );

        /** @var array{attempts: int|string, expires: int|string} $count */
        $count = $statement->fetch(PDO::FETCH_ASSOC);

        return new AttemptCount((int) $count['attempts'], (int) $count['expires'] - $now);
    }

    #[Override]
    public function release(string $key): void
    {
        $this->run('UPDATE sign_in_attempts SET attempts = attempts - 1 WHERE id = ? AND attempts > 0', [$key]);
    }

    /** @param list<int|string> $values */
    private function run(string $sql, array $values): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($values);

        return $statement;
    }
}
