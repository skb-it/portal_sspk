<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use App\Model\Event;

use DateTimeImmutable;
use PDO;

final class EventRepository
{
    public function __construct(
        private PDO $pdo
    ) {
    }

    private function hydrate(array $row): Event
    {
        return new Event(
            (int) $row['id'],
            $row['title'],
            $row['location'],
            $row['category'],
            new DateTimeImmutable($row['starts_at']),
            new DateTimeImmutable($row['ends_at'])
        );
    }

    public function findUpcoming(int $limit = 3): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM events
            WHERE starts_at >= NOW()
            ORDER BY starts_at ASC
            LIMIT :limit'
        );

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return array_map([$this, 'hydrate'], $rows);
    }


}