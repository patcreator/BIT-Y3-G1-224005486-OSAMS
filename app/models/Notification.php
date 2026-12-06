<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * Notification Model (`notifications`)
 * Supports targeted personal notifications (`user_id`) and role/global announcements (`target_role`).
 */
class Notification extends Model
{
    protected string $table = 'notifications';
    protected string $primaryKey = 'notification_id';

    public function notifyUser(
        int $userId,
        string $title,
        string $message,
        string $type = 'info',
        ?string $link = null,
        ?int $createdBy = null
    ): int {
        $stmt = $this->db->prepare(
            "INSERT INTO notifications (user_id, target_role, title, message, type, link, is_read, created_by)
             VALUES (:user_id, 'user', :title, :message, :type, :link, 0, :created_by)"
        );
        $stmt->execute([
            'user_id'    => $userId,
            'title'      => $title,
            'message'    => $message,
            'type'       => $type,
            'link'       => $link,
            'created_by' => $createdBy,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function notifyAdmins(
        string $title,
        string $message,
        string $type = 'info',
        ?string $link = null,
        ?int $createdBy = null
    ): void {
        $stmt = $this->db->query("SELECT user_id FROM users WHERE role = 'admin' AND status = 'active'");
        foreach ($stmt->fetchAll(\PDO::FETCH_COLUMN) as $adminId) {
            $this->notifyUser((int) $adminId, $title, $message, $type, $link, $createdBy);
        }
    }

    /**
     * Broadcasts an announcement by creating personal notification rows for matching active users
     * so each user has independent read/unread state, plus returns count delivered.
     */
    public function broadcastAnnouncement(
        string $targetAudience,
        string $title,
        string $message,
        string $type = 'announcement',
        ?string $link = null,
        ?int $createdBy = null
    ): int {
        if ($targetAudience === 'all') {
            $stmt = $this->db->query("SELECT user_id FROM users WHERE status = 'active'");
        } else {
            $stmt = $this->db->prepare("SELECT user_id FROM users WHERE status = 'active' AND role = :role");
            $stmt->execute(['role' => $targetAudience]);
        }

        $userIds = $stmt->fetchAll(\PDO::FETCH_COLUMN);
        $insert = $this->db->prepare(
            "INSERT INTO notifications (user_id, target_role, title, message, type, link, is_read, created_by)
             VALUES (:user_id, :target_role, :title, :message, :type, :link, 0, :created_by)"
        );

        $count = 0;
        foreach ($userIds as $uid) {
            $insert->execute([
                'user_id'     => (int) $uid,
                'target_role' => $targetAudience,
                'title'       => $title,
                'message'     => $message,
                'type'        => $type,
                'link'        => $link,
                'created_by'  => $createdBy,
            ]);
            $count++;
        }
        return $count;
    }

    public function countUnreadForUser(int $userId, string $role): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM notifications
             WHERE is_read = 0
               AND (user_id = :uid OR (user_id IS NULL AND target_role IN ('all', :role)))"
        );
        $stmt->execute(['uid' => $userId, 'role' => $role]);
        return (int) $stmt->fetchColumn();
    }

    public function getRecentForUser(int $userId, string $role, int $limit = 6): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM notifications
             WHERE user_id = :uid OR (user_id IS NULL AND target_role IN ('all', :role))
             ORDER BY is_read ASC, created_at DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':uid', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':role', $role);
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function paginateForUser(int $userId, string $role, int $page = 1, int $perPage = 12): array
    {
        $where = "WHERE (n.user_id = :uid OR (n.user_id IS NULL AND n.target_role IN ('all', :role)))";
        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM notifications n {$where}");
        $countStmt->execute(['uid' => $userId, 'role' => $role]);
        $total = (int) $countStmt->fetchColumn();

        $meta = $this->paginateMeta($total, $page, $perPage);

        $stmt = $this->db->prepare(
            "SELECT n.*, u.full_name AS sender_name
             FROM notifications n
             LEFT JOIN users u ON u.user_id = n.created_by
             {$where}
             ORDER BY n.is_read ASC, n.created_at DESC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':uid', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':role', $role);
        $stmt->bindValue(':limit', $meta['per_page'], \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $meta['offset'], \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'meta'  => $meta,
        ];
    }

    public function paginateAllForAdmin(int $page = 1, int $perPage = 12): array
    {
        $total = (int) $this->db->query("SELECT COUNT(*) FROM notifications")->fetchColumn();
        $meta = $this->paginateMeta($total, $page, $perPage);

        $stmt = $this->db->prepare(
            "SELECT n.*, r.full_name AS recipient_name, r.role AS recipient_role, s.full_name AS sender_name
             FROM notifications n
             LEFT JOIN users r ON r.user_id = n.user_id
             LEFT JOIN users s ON s.user_id = n.created_by
             ORDER BY n.created_at DESC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit', $meta['per_page'], \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $meta['offset'], \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'meta'  => $meta,
        ];
    }

    public function markAsReadForUser(int $notificationId, int $userId, string $role): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE notifications
             SET is_read = 1
             WHERE notification_id = :nid
               AND (user_id = :uid OR (user_id IS NULL AND target_role IN ('all', :role)))"
        );
        return $stmt->execute(['nid' => $notificationId, 'uid' => $userId, 'role' => $role]);
    }

    public function markAllReadForUser(int $userId, string $role): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE notifications
             SET is_read = 1
             WHERE is_read = 0
               AND (user_id = :uid OR (user_id IS NULL AND target_role IN ('all', :role)))"
        );
        return $stmt->execute(['uid' => $userId, 'role' => $role]);
    }

    public function deleteByAdmin(int $notificationId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM notifications WHERE notification_id = :id");
        return $stmt->execute(['id' => $notificationId]);
    }
}
