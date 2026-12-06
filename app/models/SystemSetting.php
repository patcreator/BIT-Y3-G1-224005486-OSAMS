<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * SystemSetting Model (`system_settings`)
 */
class SystemSetting extends Model
{
    protected string $table = 'system_settings';
    protected string $primaryKey = 'setting_id';

    public function getAllKeyValue(): array
    {
        $stmt = $this->db->query("SELECT setting_key, setting_value FROM system_settings");
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[$row['setting_key']] = $row['setting_value'];
        }
        return $map;
    }

    public function setMany(array $settings, ?int $updatedBy = null): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO system_settings (setting_key, setting_value, setting_group, updated_by)
             VALUES (:key, :val, :grp, :uid)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_by = VALUES(updated_by)"
        );

        foreach ($settings as $key => $info) {
            if (is_array($info)) {
                $val = (string) ($info['value'] ?? '');
                $grp = (string) ($info['group'] ?? 'general');
            } else {
                $val = (string) $info;
                $grp = 'general';
            }

            $stmt->execute([
                'key' => $key,
                'val' => $val,
                'grp' => $grp,
                'uid' => $updatedBy,
            ]);
        }
    }
}
