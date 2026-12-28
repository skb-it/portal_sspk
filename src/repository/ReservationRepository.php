<?php

declare(strict_types=1);

namespace App\Repository;

use DateTimeImmutable;
use PDO;

final class ReservationRepository
{
    public function __construct(private PDO $pdo) {}

    public function rooms(): array
    {
        $rooms = $this->pdo->query('SELECT id, name, capacity FROM rooms ORDER BY id')->fetchAll();
        return array_column($rooms, null, 'id');
    }

    public function forWeek(DateTimeImmutable $monday): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, room_id, user_id, purpose, people, notes, starts_at::date AS day,
                    to_char(starts_at, 'HH24:MI') AS start_time, to_char(ends_at, 'HH24:MI') AS end_time
             FROM reservations WHERE starts_at >= :monday AND starts_at < :next_monday
             ORDER BY starts_at, room_id"
        );
        $stmt->execute([
            'monday' => $monday->format('Y-m-d'),
            'next_monday' => $monday->modify('+1 week')->format('Y-m-d'),
        ]);
        return $stmt->fetchAll();
    }

    public function reserve(int $userId, array $data): bool
    {
        // Ograniczenie w bazie rozstrzyga też jednoczesne próby zajęcia tego samego terminu.
        $stmt = $this->pdo->prepare(
            'INSERT INTO reservations (room_id, user_id, starts_at, ends_at, purpose, people, notes)
             VALUES (:room, :user, :start, :end, :purpose, :people, :notes)
             ON CONFLICT DO NOTHING'
        );
        $stmt->execute([
            'room' => $data['room'],
            'user' => $userId,
            'start' => $data['day'] . ' ' . $data['start'],
            'end' => $data['day'] . ' ' . $data['end'],
            'purpose' => $data['purpose'],
            'people' => $data['people'],
            'notes' => $data['notes'],
        ]);
        return $stmt->rowCount() === 1;
    }

    public function cancel(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM reservations r USING users u
             WHERE r.id = :id AND u.id = :user AND (r.user_id = u.id OR u.permission = 'admin')"
        );
        $stmt->execute(['id' => $id, 'user' => $userId]);
        return $stmt->rowCount() === 1;
    }
}
