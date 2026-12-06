<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * Alumni Model (`alumni` principal entity)
 * Handles CRUD, duplicate prevention, user account linking, search & filters, and reporting.
 */
class Alumni extends Model
{
    protected string $table = 'alumni';
    protected string $primaryKey = 'alumni_id';

    public function findDetailed(int $alumniId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT a.*,
                    u.username AS linked_username,
                    u.status AS account_status,
                    u.role AS account_role,
                    u.last_login_at,
                    COALESCE((SELECT SUM(d.amount) FROM donations d WHERE d.alumni_id = a.alumni_id), 0) AS total_donated,
                    (SELECT COUNT(*) FROM donations d WHERE d.alumni_id = a.alumni_id) AS donation_count
             FROM alumni a
             LEFT JOIN users u ON u.user_id = a.user_id
             WHERE a.alumni_id = :id
             LIMIT 1"
        );
        $stmt->execute(['id' => $alumniId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM alumni WHERE user_id = :uid LIMIT 1");
        $stmt->execute(['uid' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM alumni WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function emailExists(string $email, ?int $excludeAlumniId = null): bool
    {
        if ($excludeAlumniId !== null) {
            $stmt = $this->db->prepare("SELECT 1 FROM alumni WHERE email = :e AND alumni_id != :id LIMIT 1");
            $stmt->execute(['e' => strtolower(trim($email)), 'id' => $excludeAlumniId]);
        } else {
            $stmt = $this->db->prepare("SELECT 1 FROM alumni WHERE email = :e LIMIT 1");
            $stmt->execute(['e' => strtolower(trim($email))]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO alumni
                (user_id, full_name, graduation_year, course, phone, email, bio, current_organization, job_title, is_public, record_status)
             VALUES
                (:user_id, :full_name, :graduation_year, :course, :phone, :email, :bio, :current_organization, :job_title, :is_public, :record_status)"
        );
        $stmt->execute([
            'user_id'              => $data['user_id'] ?? null,
            'full_name'            => $data['full_name'],
            'graduation_year'      => (int) $data['graduation_year'],
            'course'               => $data['course'],
            'phone'                => $data['phone'] ?? null,
            'email'                => strtolower(trim($data['email'])),
            'bio'                  => $data['bio'] ?? null,
            'current_organization' => $data['current_organization'] ?? null,
            'job_title'            => $data['job_title'] ?? null,
            'is_public'            => isset($data['is_public']) ? (int) (bool) $data['is_public'] : 1,
            'record_status'        => $data['record_status'] ?? 'active',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $alumniId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE alumni
             SET user_id              = :user_id,
                 full_name            = :full_name,
                 graduation_year      = :graduation_year,
                 course               = :course,
                 phone                = :phone,
                 email                = :email,
                 bio                  = :bio,
                 current_organization = :current_organization,
                 job_title            = :job_title,
                 is_public            = :is_public,
                 record_status        = :record_status
             WHERE alumni_id = :alumni_id"
        );
        return $stmt->execute([
            'user_id'              => $data['user_id'] ?? null,
            'full_name'            => $data['full_name'],
            'graduation_year'      => (int) $data['graduation_year'],
            'course'               => $data['course'],
            'phone'                => $data['phone'] ?? null,
            'email'                => strtolower(trim($data['email'])),
            'bio'                  => $data['bio'] ?? null,
            'current_organization' => $data['current_organization'] ?? null,
            'job_title'            => $data['job_title'] ?? null,
            'is_public'            => isset($data['is_public']) ? (int) (bool) $data['is_public'] : 1,
            'record_status'        => $data['record_status'] ?? 'active',
            'alumni_id'            => $alumniId,
        ]);
    }

    public function updateSelfProfile(int $alumniId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE alumni
             SET full_name            = :full_name,
                 graduation_year      = :graduation_year,
                 course               = :course,
                 phone                = :phone,
                 email                = :email,
                 bio                  = :bio,
                 current_organization = :current_organization,
                 job_title            = :job_title,
                 is_public            = :is_public
             WHERE alumni_id = :alumni_id"
        );
        return $stmt->execute([
            'full_name'            => $data['full_name'],
            'graduation_year'      => (int) $data['graduation_year'],
            'course'               => $data['course'],
            'phone'                => $data['phone'] ?? null,
            'email'                => strtolower(trim($data['email'])),
            'bio'                  => $data['bio'] ?? null,
            'current_organization' => $data['current_organization'] ?? null,
            'job_title'            => $data['job_title'] ?? null,
            'is_public'            => isset($data['is_public']) ? (int) (bool) $data['is_public'] : 1,
            'alumni_id'            => $alumniId,
        ]);
    }

    public function linkUserAccount(int $alumniId, ?int $userId): bool
    {
        $stmt = $this->db->prepare("UPDATE alumni SET user_id = :uid WHERE alumni_id = :aid");
        return $stmt->execute(['uid' => $userId, 'aid' => $alumniId]);
    }

    public function updateRecordStatus(int $alumniId, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE alumni SET record_status = :status WHERE alumni_id = :id");
        return $stmt->execute(['status' => $status, 'id' => $alumniId]);
    }

    public function countDonations(int $alumniId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM donations WHERE alumni_id = :id");
        $stmt->execute(['id' => $alumniId]);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $alumniId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM alumni WHERE alumni_id = :id");
        return $stmt->execute(['id' => $alumniId]);
    }

    public function paginate(array $filters, int $page = 1, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(a.full_name LIKE :q1 OR a.email LIKE :q2 OR a.course LIKE :q3 OR a.phone LIKE :q4 OR u.username LIKE :q5)";
            $like = '%' . trim((string) $filters['q']) . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
            $params['q5'] = $like;
        }
        if (!empty($filters['graduation_year'])) {
            $where[] = "a.graduation_year = :grad_year";
            $params['grad_year'] = (int) $filters['graduation_year'];
        }
        if (!empty($filters['course'])) {
            $where[] = "a.course = :course";
            $params['course'] = $filters['course'];
        }
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'unlinked') {
                $where[] = "a.user_id IS NULL";
            } elseif ($filters['status'] === 'linked') {
                $where[] = "a.user_id IS NOT NULL";
            } else {
                $where[] = "(u.status = :status1 OR (a.user_id IS NULL AND a.record_status = :status2))";
                $params['status1'] = $filters['status'];
                $params['status2'] = $filters['status'];
            }
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countSql = "SELECT COUNT(*)
                     FROM alumni a
                     LEFT JOIN users u ON u.user_id = a.user_id
                     {$whereSql}";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $meta = $this->paginateMeta($total, $page, $perPage);

        $sql = "SELECT a.*,
                       u.username AS linked_username,
                       u.status AS user_account_status,
                       (SELECT COUNT(*) FROM donations d WHERE d.alumni_id = a.alumni_id) AS donation_count,
                       COALESCE((SELECT SUM(d.amount) FROM donations d WHERE d.alumni_id = a.alumni_id), 0) AS total_donated
                FROM alumni a
                LEFT JOIN users u ON u.user_id = a.user_id
                {$whereSql}
                ORDER BY a.graduation_year DESC, a.full_name ASC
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

    /**
     * Publicly permitted & approved alumni directory listing (privacy-safe columns only).
     */
    public function paginatePublicDirectory(array $filters, int $page = 1, int $perPage = 9): array
    {
        $where = [
            "a.is_public = 1",
            "a.record_status = 'active'",
            "(a.user_id IS NULL OR u.status = 'active')",
        ];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(a.full_name LIKE :q1 OR a.course LIKE :q2 OR a.current_organization LIKE :q3)";
            $like = '%' . trim((string) $filters['q']) . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }
        if (!empty($filters['graduation_year'])) {
            $where[] = "a.graduation_year = :grad_year";
            $params['grad_year'] = (int) $filters['graduation_year'];
        }
        if (!empty($filters['course'])) {
            $where[] = "a.course = :course";
            $params['course'] = $filters['course'];
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM alumni a LEFT JOIN users u ON u.user_id = a.user_id {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $meta = $this->paginateMeta($total, $page, $perPage);

        $sql = "SELECT a.alumni_id, a.full_name, a.graduation_year, a.course,
                       a.bio, a.current_organization, a.job_title
                FROM alumni a
                LEFT JOIN users u ON u.user_id = a.user_id
                {$whereSql}
                ORDER BY a.graduation_year DESC, a.full_name ASC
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

    public function getDistinctGraduationYears(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT graduation_year FROM alumni ORDER BY graduation_year DESC");
        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    public function getDistinctCourses(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT course FROM alumni ORDER BY course ASC");
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function getAllForSelect(): array
    {
        $stmt = $this->db->query("SELECT alumni_id, full_name, graduation_year, course, email FROM alumni ORDER BY full_name ASC");
        return $stmt->fetchAll();
    }

    public function getAllForExport(array $filters = []): array
    {
        $res = $this->paginate($filters, 1, 10000);
        return $res['items'];
    }

    public function countAll(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM alumni")->fetchColumn();
    }

    public function getReportByGraduationYear(): array
    {
        $stmt = $this->db->query(
            "SELECT a.graduation_year,
                    COUNT(*) AS alumni_count,
                    SUM(CASE WHEN a.user_id IS NOT NULL THEN 1 ELSE 0 END) AS registered_portal_count,
                    COALESCE(SUM(d_tot.total_amt), 0) AS cohort_donations
             FROM alumni a
             LEFT JOIN (
                 SELECT alumni_id, SUM(amount) AS total_amt
                 FROM donations
                 GROUP BY alumni_id
             ) d_tot ON d_tot.alumni_id = a.alumni_id
             GROUP BY a.graduation_year
             ORDER BY a.graduation_year DESC"
        );
        return $stmt->fetchAll();
    }

    public function getReportByCourse(): array
    {
        $stmt = $this->db->query(
            "SELECT a.course,
                    COUNT(*) AS alumni_count,
                    MIN(a.graduation_year) AS earliest_cohort,
                    MAX(a.graduation_year) AS latest_cohort,
                    COALESCE(SUM(d_tot.total_amt), 0) AS course_donations
             FROM alumni a
             LEFT JOIN (
                 SELECT alumni_id, SUM(amount) AS total_amt
                 FROM donations
                 GROUP BY alumni_id
             ) d_tot ON d_tot.alumni_id = a.alumni_id
             GROUP BY a.course
             ORDER BY alumni_count DESC, a.course ASC"
        );
        return $stmt->fetchAll();
    }
}
