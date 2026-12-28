<?php

declare(strict_types=1);

namespace App\Repository;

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
            new DateTimeImmutable($row['ends_at']),
            $row['created_by'] === null ? null : (int) $row['created_by'],
        );
    }

    public function add(Event $event): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO events (title, location, category, starts_at, ends_at, created_by)
             VALUES (:title, :location, :category, :starts_at, :ends_at, :created_by)'
        );
        $stmt->execute([
            'title' => $event->getTitle(),
            'location' => $event->getLocation(),
            'category' => $event->getCategory(),
            'starts_at' => $event->getStartsAt()->format('Y-m-d H:i:s'),
            'ends_at' => $event->getEndsAt()->format('Y-m-d H:i:s'),
            'created_by' => $event->getCreatedBy(),
        ]);
    }

    public function deleteForUser(int $eventId, int $userId): bool
    {
        // Sprawdzenie uprawnień i usunięcie wykonujemy w jednym zapytaniu.
        $stmt = $this->pdo->prepare(
            "DELETE FROM events e USING users u
             WHERE e.id = :event_id AND u.id = :user_id
               AND (e.created_by = u.id OR u.permission = 'admin')"
        );
        $stmt->execute(['event_id' => $eventId, 'user_id' => $userId]);

        return $stmt->rowCount() === 1;
    }

    public function findInRange(DateTimeImmutable $from, DateTimeImmutable $until): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM events
             WHERE starts_at < :until AND ends_at > :from_date
             ORDER BY starts_at, id'
        );
        $stmt->execute([
            'from_date' => $from->format('Y-m-d'),
            'until' => $until->format('Y-m-d'),
        ]);

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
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
