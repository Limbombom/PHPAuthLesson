<?php
declare(strict_types=1);

namespace AskonaLesson\Repositories;

use AskonaLesson\Database\Connection;
use RuntimeException;

final class RateLimitRepository
{
    public function __construct(
        private readonly Connection $connection,
    ) {}

    /**
     * @return array{counter: int, retryAfter: int}
     */
    public function hit(string $id, int $intervalSeconds): array
    {
        $this->connection->execute(
            'INSERT INTO rate_limits (ID, COUNTER, RESET_AT)
             VALUES (?, 1, DATE_ADD(NOW(), INTERVAL ? SECOND))
             ON DUPLICATE KEY UPDATE
                 COUNTER = IF(RESET_AT <= NOW(), 1, COUNTER + 1),
                 RESET_AT = IF(RESET_AT <= NOW(), DATE_ADD(NOW(), INTERVAL ? SECOND), RESET_AT)',
            [$id, $intervalSeconds, $intervalSeconds]
        );

        $row = $this->connection->fetchOne(
            'SELECT COUNTER,
                    GREATEST(0, TIMESTAMPDIFF(SECOND, NOW(), RESET_AT)) AS RETRY_AFTER
             FROM rate_limits
             WHERE ID = ?',
            [$id]
        );

        if ($row === null) {
            throw new RuntimeException('Rate limit row not found');
        }

        return [
            'counter' => (int) $row['COUNTER'],
            'retryAfter' => (int) $row['RETRY_AFTER'],
        ];
    }
}
