<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class VotingRepository
{
    public const OPTIONS = ['za' => 'Za', 'przeciw' => 'Przeciw', 'wstrzymuje' => 'Wstrzymuję się'];

    public function __construct(private PDO $pdo) {}

    public function open(int $chairId, string $title, string $description, int $minutes): ?int
    {
        $stmt = $this->pdo->prepare(<<<'SQL'
            WITH created AS (
                INSERT INTO polls (chair_id, title, description, pin, closes_at)
                VALUES (:chair, :title, :description, :pin, CURRENT_TIMESTAMP + make_interval(mins => :minutes))
                ON CONFLICT DO NOTHING
                RETURNING id, chair_id
            )
            INSERT INTO poll_participants (poll_id, user_id, joined)
            SELECT c.id, u.id, u.id = c.chair_id FROM created c CROSS JOIN users u
            RETURNING poll_id
            SQL);
        $stmt->execute([
            'chair' => $chairId, 'title' => $title, 'description' => $description,
            'pin' => sprintf('%06d', random_int(0, 999999)), 'minutes' => $minutes,
        ]);
        return $stmt->fetchColumn() ?: null;
    }

    public function current(int $userId): ?array
    {
        return $this->find($userId, null);
    }

    public function find(int $userId, ?int $id): ?array
    {
        $filter = $id === null ? 'p.closes_at > CURRENT_TIMESTAMP' : 'p.id = :id';
        $stmt = $this->pdo->prepare(<<<SQL
            SELECT p.id, p.title, p.description, p.closes_at,
                   p.closes_at > CURRENT_TIMESTAMP AS active,
                   EXTRACT(EPOCH FROM (p.closes_at - CURRENT_TIMESTAMP)) AS seconds,
                   me.user_id IS NOT NULL AS eligible, me.joined, me.voted,
                   CASE WHEN p.chair_id = :chair AND p.closes_at > CURRENT_TIMESTAMP THEN p.pin END AS pin,
                   (SELECT count(*) FROM poll_participants WHERE poll_id = p.id) AS eligible_count,
                   (SELECT count(*) FROM poll_participants WHERE poll_id = p.id AND joined) AS present,
                   p.votes_for + p.votes_against + p.votes_abstain AS total,
                   CASE WHEN p.closes_at <= CURRENT_TIMESTAMP THEN p.votes_for END AS za,
                   CASE WHEN p.closes_at <= CURRENT_TIMESTAMP THEN p.votes_against END AS przeciw,
                   CASE WHEN p.closes_at <= CURRENT_TIMESTAMP THEN p.votes_abstain END AS wstrzymuje
            FROM polls p
            LEFT JOIN poll_participants me ON me.poll_id = p.id AND me.user_id = :user
            WHERE $filter
            SQL);
        $params = ['chair' => $userId, 'user' => $userId];
        if ($id !== null) {
            $params['id'] = $id;
        }
        $stmt->execute($params);
        return $stmt->fetch() ?: null;
    }

    public function history(): array
    {
        return $this->pdo->query(<<<'SQL'
            SELECT id, title, closes_at, votes_for AS za, votes_against AS przeciw, votes_abstain AS wstrzymuje
            FROM polls WHERE closes_at <= CURRENT_TIMESTAMP ORDER BY closes_at DESC
            SQL)->fetchAll();
    }

    public function join(int $id, int $userId, string $pin): bool
    {
        $stmt = $this->pdo->prepare(<<<'SQL'
            WITH room AS (
                SELECT id, pin, closes_at FROM polls WHERE id = :id FOR SHARE
            )
            UPDATE poll_participants m
            SET joined = (p.pin = :pin), retry_after = clock_timestamp() + interval '3 seconds'
            FROM room p
            WHERE p.closes_at > clock_timestamp()
              AND m.poll_id = p.id AND m.user_id = :user AND NOT m.joined
              AND (m.retry_after IS NULL OR m.retry_after <= clock_timestamp())
            RETURNING joined
            SQL);
        $stmt->execute(['id' => $id, 'user' => $userId, 'pin' => $pin]);
        return (bool) $stmt->fetchColumn();
    }

    public function cast(int $id, int $userId, string $vote): bool
    {
        // Blokada synchronizuje oddawanie głosów z zamknięciem sali.
        // Tylko pierwsza zmiana voted z false na true zwiększa licznik.
        $stmt = $this->pdo->prepare(<<<'SQL'
            WITH room AS (
                SELECT id, closes_at FROM polls WHERE id = :id FOR UPDATE
            ), accepted AS (
                UPDATE poll_participants m SET voted = TRUE
                FROM room r
                WHERE m.poll_id = r.id AND m.user_id = :user AND m.joined AND NOT m.voted
                  AND r.closes_at > clock_timestamp()
                RETURNING m.poll_id
            )
            UPDATE polls p
            SET votes_for = votes_for + (v.choice = 'za')::int,
                votes_against = votes_against + (v.choice = 'przeciw')::int,
                votes_abstain = votes_abstain + (v.choice = 'wstrzymuje')::int
            FROM accepted a, (SELECT CAST(:vote AS text) AS choice) v
            WHERE p.id = a.poll_id
            SQL);
        if (!isset(self::OPTIONS[$vote])) {
            return false;
        }
        $stmt->execute(['id' => $id, 'user' => $userId, 'vote' => $vote]);
        return $stmt->rowCount() === 1;
    }

    public function close(int $id, int $chairId): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE polls SET closes_at = clock_timestamp()
             WHERE id = :id AND chair_id = :chair AND closes_at > clock_timestamp()'
        );
        $stmt->execute(['id' => $id, 'chair' => $chairId]);
        return $stmt->rowCount() === 1;
    }
}
