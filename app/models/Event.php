<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * Event Model (`events` principal entity)
 */
class Event extends Model
{
    protected string $table = 'events';
    protected string $primaryKey = 'event_id';

    public function findDetailed(int $eventId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT e.*,
                    u.full_name AS creator_name,
                    (SELECT COUNT(*) FROM donations d WHERE d.event_id = e.event_id) AS donation_count,
                    COALESCE((SELECT SUM(d.amount) FROM donations d WHERE d.event_id = e.event_id), 0) AS total_donations
             FROM events e
             LEFT JOIN users u ON u.user_id = e.created_by
             WHERE e.event_id = :id
             LIMIT 1"
        );
        $stmt->execute(['id' => $eventId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO events (title, event_date, venue, description, status, created_by)
             VALUES (:title, :event_date, :venue, :description, :status, :created_by)"
        );
        $stmt->execute([
            'title'       => $data['title'],
            'event_date'  => date('Y-m-d H:i:s', strtotime($data['event_date'])),
            'venue'       => $data['venue'],
            'description' => $data['description'],
            'status'      => $data['status'] ?? 'published',
            'created_by'  => $data['created_by'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $eventId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE events
             SET title       = :title,
                 event_date  = :event_date,
                 venue       = :venue,
                 description = :description,
                 status      = :status
             WHERE event_id  = :event_id"
        );
        return $stmt->execute([
            'title'       => $data['title'],
            'event_date'  => date('Y-m-d H:i:s', strtotime($data['event_date'])),
            'venue'       => $data['venue'],
            'description' => $data['description'],
            'status'      => $data['status'],
            'event_id'    => $eventId,
        ]);
    }

    public function updateStatus(int $eventId, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE events SET status = :status WHERE event_id = :id");
        return $stmt->execute(['status' => $status, 'id' => $eventId]);
    }

    public function countDonations(int $eventId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM donations WHERE event_id = :id");
        $stmt->execute(['id' => $eventId]);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $eventId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM events WHERE event_id = :id");
        return $stmt->execute(['id' => $eventId]);
    }

    public function paginate(array $filters, int $page = 1, int $perPage = 10, bool $publicOnly = false): array
    {
        $where = [];
        $params = [];

        if ($publicOnly) {
            $where[] = "e.status IN ('published', 'completed')";
        }

        if (!empty($filters['q'])) {
            $where[] = "(e.title LIKE :q1 OR e.venue LIKE :q2 OR e.description LIKE :q3)";
            $like = '%' . trim((string) $filters['q']) . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }
        if (!empty($filters['status']) && !$publicOnly) {
            $where[] = "e.status = :status";
            $params['status'] = $filters['status'];
        }
        if (!empty($filters['timeframe'])) {
            if ($filters['timeframe'] === 'upcoming') {
                $where[] = "e.event_date >= NOW() AND e.status != 'cancelled'";
            } elseif ($filters['timeframe'] === 'past') {
                $where[] = "(e.event_date < NOW() OR e.status = 'completed')";
            }
        }
        if (!empty($filters['date_from'])) {
            $where[] = "DATE(e.event_date) >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = "DATE(e.event_date) <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM events e {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $meta = $this->paginateMeta($total, $page, $perPage);

        $sql = "SELECT e.*,
                       u.full_name AS creator_name,
                       (SELECT COUNT(*) FROM donations d WHERE d.event_id = e.event_id) AS donation_count,
                       COALESCE((SELECT SUM(d.amount) FROM donations d WHERE d.event_id = e.event_id), 0) AS total_donations
                FROM events e
                LEFT JOIN users u ON u.user_id = e.created_by
                {$whereSql}
                ORDER BY e.event_date DESC, e.event_id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':limit', $meta['per_page'], \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $meta['offset'], \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'meta'  => $meta,
        ];
    }

    public function getUpcomingPublished(int $limit = 4): array
    {
        $stmt = $this->db->prepare(
            "SELECT e.*
             FROM events e
             WHERE e.status = 'published' AND e.event_date >= NOW()
             ORDER BY e.event_date ASC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllForSelect(): array
    {
        $stmt = $this->db->query("SELECT event_id, title, event_date, status FROM events ORDER BY event_date DESC");
        return $stmt->fetchAll();
    }

    public function getSummaryCounts(): array
    {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total_events,
                SUM(CASE WHEN status = 'published' AND event_date >= NOW() THEN 1 ELSE 0 END) AS upcoming_events,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_events,
                SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) AS published_events
             FROM events"
        );
        $row = $stmt->fetch() ?: [];
        return [
            'total_events'     => (int) ($row['total_events'] ?? 0),
            'upcoming_events'  => (int) ($row['upcoming_events'] ?? 0),
            'completed_events' => (int) ($row['completed_events'] ?? 0),
            'published_events' => (int) ($row['published_events'] ?? 0),
        ];
    }

    public function getEventStatisticsReport(): array
    {
        $stmt = $this->db->query(
            "SELECT e.event_id, e.title, e.event_date, e.venue, e.status,
                    COUNT(d.donation_id) AS donation_count,
                    COUNT(DISTINCT d.alumni_id) AS unique_donors,
                    COALESCE(SUM(d.amount), 0) AS total_raised
             FROM events e
             LEFT JOIN donations d ON d.event_id = e.event_id
             GROUP BY e.event_id
             ORDER BY e.event_date DESC"
        );
        return $stmt->fetchAll();
    }
}
