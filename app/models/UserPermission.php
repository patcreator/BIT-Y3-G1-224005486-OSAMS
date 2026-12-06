<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * UserPermission Model (`user_permissions`)
 * Stores configurable module permissions for Staff members.
 */
class UserPermission extends Model
{
    protected string $table = 'user_permissions';
    protected string $primaryKey = 'permission_id';

    public function getUserPermissionKeys(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT permission_key FROM user_permissions WHERE user_id = :uid ORDER BY permission_key ASC");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function syncPermissions(int $userId, array $permissionKeys, ?int $grantedBy = null): void
    {
        $allowedKeys = array_keys((array) app_config('staff_permissions', []));
        $validKeys = array_values(array_unique(array_intersect($permissionKeys, $allowedKeys)));

        $del = $this->db->prepare("DELETE FROM user_permissions WHERE user_id = :uid");
        $del->execute(['uid' => $userId]);

        if (empty($validKeys)) {
            return;
        }

        $ins = $this->db->prepare(
            "INSERT INTO user_permissions (user_id, permission_key, granted_by)
             VALUES (:user_id, :permission_key, :granted_by)"
        );
        foreach ($validKeys as $key) {
            $ins->execute([
                'user_id'        => $userId,
                'permission_key' => $key,
                'granted_by'     => $grantedBy,
            ]);
        }
    }
}
