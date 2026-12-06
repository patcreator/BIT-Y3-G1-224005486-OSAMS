<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * Donation Model (`donations` principal entity)
 * Records official alumni donations linked to valid alumni and school events.
 */
class Donation extends Model
{
    protected string $table = 'donations';
    protected string $primaryKey = 'donation_id';

    public function findDetailed(int $donationId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT d.*,
                    a.full_name AS alumni_name,
                    a.graduation_year,
                    a.course,
                    a.email AS alumni_email,
                    a.user_id AS alumni_user_id,
                    e.title AS event_title,
                    e.event_date,
                    u.full_name AS recorded_by_name
             FROM donations d
             INNER JOIN alumni a ON a.alumni_id = d.alumni_id
             INNER JOIN events e ON e.event_id = d.event_id
             LEFT JOIN users u ON u.user_id = d.created_by
             WHERE d.donation_id = :id
             LIMIT 1"
        );
        $stmt->execute(['id' => $donationId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function generateReferenceCode(): string
    {
        $year = date('Y');
        $next = ((int) $this->db->query("SELECT COALESCE(MAX(donation_id), 0) + 1 FROM donations")->fetchColumn());
        return sprintf('DON-%s-%04d', $year, $next);
    }

    public function create(array $data): int
    {
        $ref = !empty($data['reference_code']) ? $data['reference_code'] : $this->generateReferenceCode();
        $stmt = $this->db->prepare(
            "INSERT INTO donations (alumni_id, event_id, amount, donated_at, created_by, reference_code, notes)
             VALUES (:alumni_id, :event_id, :amount, :donated_at, :created_by, :reference_code, :notes)"
        );
        $stmt->execute([
            'alumni_id'      => (int) $data['alumni_id'],
            'event_id'       => (int) $data['event_id'],
            'amount'         => number_format((float) $data['amount'], 2, '.', ''),
            'donated_at'     => date('Y-m-d', strtotime($data['donated_at'])),
            'created_by'     => $data['created_by'] ?? null,
            'reference_code' => $ref,
            'notes'          => $data['notes'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $donationId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE donations
             SET alumni_id  = :alumni_id,
                 event_id   = :event_id,
                 amount     = :amount,
                 donated_at = :donated_at,
                 notes      = :notes
             WHERE donation_id = :donation_id"
        );
        return $stmt->execute([
            'alumni_id'   => (int) $data['alumni_id'],
            'event_id'    => (int) $data['event_id'],
            'amount'      => number_format((float) $data['amount'], 2, '.', ''),
            'donated_at'  => date('Y-m-d', strtotime($data['donated_at'])),
            'notes'       => $data['notes'] ?? null,
            'donation_id' => $donationId,
        ]);
    }

    public function delete(int $donationId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM donations WHERE donation_id = :id");
        return $stmt->execute(['id' => $donationId]);
    }

    public function paginate(array $filters, int $page = 1, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(a.full_name LIKE :q1 OR e.title LIKE :q2 OR d.reference_code LIKE :q3 OR d.notes LIKE :q4)";
            $like = '%' . trim((string) $filters['q']) . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
        }
        if (!empty($filters['alumni_id'])) {
            $where[] = "d.alumni_id = :alumni_id";
            $params['alumni_id'] = (int) $filters['alumni_id'];
        }
        if (!empty($filters['event_id'])) {
            $where[] = "d.event_id = :event_id";
            $params['event_id'] = (int) $filters['event_id'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = "d.donated_at >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = "d.donated_at <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $summarySql = "SELECT COUNT(*) AS cnt, COALESCE(SUM(d.amount), 0) AS sum_amt
                       FROM donations d
                       INNER JOIN alumni a ON a.alumni_id = d.alumni_id
                       INNER JOIN events e ON e.event_id = d.event_id
                       {$whereSql}";
        $sumStmt = $this->db->prepare($summarySql);
        $sumStmt->execute($params);
        $sumRow = $sumStmt->fetch() ?: ['cnt' => 0, 'sum_amt' => 0];

        $total = (int) $sumRow['cnt'];
        $filteredSum = (float) $sumRow['sum_amt'];

        $meta = $this->paginateMeta($total, $page, $perPage);

        $sql = "SELECT d.*,
                       a.full_name AS alumni_name,
                       a.graduation_year,
                       a.course,
                       e.title AS event_title,
                       u.full_name AS recorded_by_name
                FROM donations d
                INNER JOIN alumni a ON a.alumni_id = d.alumni_id
                INNER JOIN events e ON e.event_id = d.event_id
                LEFT JOIN users u ON u.user_id = d.created_by
                {$whereSql}
                ORDER BY d.donated_at DESC, d.donation_id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':limit', $meta['per_page'], \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $meta['offset'], \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items'        => $stmt->fetchAll(),
            'meta'         => $meta,
            'filtered_sum' => $filteredSum,
        ];
    }

    public function getForAlumni(int $alumniId): array
    {
        $stmt = $this->db->prepare(
            "SELECT d.*, e.title AS event_title, e.event_date, e.venue, u.full_name AS recorded_by_name
             FROM donations d
             INNER JOIN events e ON e.event_id = d.event_id
             LEFT JOIN users u ON u.user_id = d.created_by
             WHERE d.alumni_id = :aid
             ORDER BY d.donated_at DESC, d.donation_id DESC"
        );
        $stmt->execute(['aid' => $alumniId]);
        return $stmt->fetchAll();
    }

    public function getSummaryForAlumni(int $alumniId): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS donation_count,
                    COALESCE(SUM(amount), 0) AS total_amount,
                    MAX(donated_at) AS last_donation_date,
                    COUNT(DISTINCT event_id) AS events_supported
             FROM donations
             WHERE alumni_id = :aid"
        );
        $stmt->execute(['aid' => $alumniId]);
        $row = $stmt->fetch() ?: [];
        return [
            'donation_count'     => (int) ($row['donation_count'] ?? 0),
            'total_amount'       => (float) ($row['total_amount'] ?? 0),
            'last_donation_date' => $row['last_donation_date'] ?? null,
            'events_supported'   => (int) ($row['events_supported'] ?? 0),
        ];
    }

    public function getGlobalSummary(): array
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) AS total_donations,
                    COALESCE(SUM(amount), 0) AS total_amount,
                    COUNT(DISTINCT alumni_id) AS unique_donors
             FROM donations"
        );
        $row = $stmt->fetch() ?: [];
        return [
            'total_donations' => (int) ($row['total_donations'] ?? 0),
            'total_amount'    => (float) ($row['total_amount'] ?? 0),
            'unique_donors'   => (int) ($row['unique_donors'] ?? 0),
        ];
    }

    public function getRecentDonations(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT d.*, a.full_name AS alumni_name, a.graduation_year, e.title AS event_title
             FROM donations d
             INNER JOIN alumni a ON a.alumni_id = d.alumni_id
             INNER JOIN events e ON e.event_id = d.event_id
             ORDER BY d.donated_at DESC, d.donation_id DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getReportByEvent(): array
    {
        $stmt = $this->db->query(
            "SELECT e.event_id, e.title, e.event_date, e.status,
                    COUNT(d.donation_id) AS donation_count,
                    COUNT(DISTINCT d.alumni_id) AS donor_count,
                    COALESCE(SUM(d.amount), 0) AS total_amount,
                    COALESCE(AVG(d.amount), 0) AS average_amount
             FROM events e
             LEFT JOIN donations d ON d.event_id = e.event_id
             GROUP BY e.event_id
             ORDER BY total_amount DESC, e.event_date DESC"
        );
        return $stmt->fetchAll();
    }

    public function getReportByAlumni(): array
    {
        $stmt = $this->db->query(
            "SELECT a.alumni_id, a.full_name, a.graduation_year, a.course, a.email,
                    COUNT(d.donation_id) AS donation_count,
                    COALESCE(SUM(d.amount), 0) AS total_amount,
                    MAX(d.donated_at) AS latest_donation
             FROM alumni a
             INNER JOIN donations d ON d.alumni_id = a.alumni_id
             GROUP BY a.alumni_id
             ORDER BY total_amount DESC"
        );
        return $stmt->fetchAll();
    }

    public function getReportByDate(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $where = [];
        $params = [];
        if (!empty($dateFrom)) {
            $where[] = "d.donated_at >= :df";
            $params['df'] = $dateFrom;
        }
        if (!empty($dateTo)) {
            $where[] = "d.donated_at <= :dt";
            $params['dt'] = $dateTo;
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(d.donated_at, '%Y-%m') AS donation_month,
                    COUNT(*) AS donation_count,
                    COUNT(DISTINCT d.alumni_id) AS unique_donors,
                    SUM(d.amount) AS total_amount
             FROM donations d
             {$whereSql}
             GROUP BY donation_month
             ORDER BY donation_month DESC"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
