<div class="page-header-row">
    <div>
        <h1>System Activity Logs</h1>
        <p>Immutable, append-only audit trail recording administrative, security, and CRUD operations.</p>
    </div>
    <?php if (is_admin()): ?>
        <a href="<?= e(url('/admin/logs/export?' . http_build_query($filters))) ?>" class="btn btn-outline">
            <i class="fa-solid fa-file-csv"></i> Export Audit CSV
        </a>
    <?php endif; ?>
</div>

<div class="card">
    <form method="GET" action="<?= e(url($routePrefix)) ?>" class="filter-bar">
        <div class="filter-item" style="flex:1.6;">
            <label>Search Logs</label>
            <input type="text" name="q" class="form-control" placeholder="Description, IP, user, action..." value="<?= e($filters['q'] ?? '') ?>">
        </div>
        <?php if (!empty($users)): ?>
        <div class="filter-item">
            <label>User</label>
            <select name="user_id" class="form-control">
                <option value="">All Users</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= (int) $u['user_id'] ?>" <?= ((string) ($filters['user_id'] ?? '') === (string) $u['user_id']) ? 'selected' : '' ?>>
                        <?= e($u['full_name']) ?> (@<?= e($u['username']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        <div class="filter-item">
            <label>Module</label>
            <select name="module" class="form-control">
                <option value="">All Modules</option>
                <?php foreach ($modules as $mod): ?>
                    <option value="<?= e($mod) ?>" <?= (($filters['module'] ?? '') === $mod) ? 'selected' : '' ?>><?= e($mod) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-item">
            <label>Action</label>
            <select name="action" class="form-control">
                <option value="">All Actions</option>
                <?php foreach ($actions as $act): ?>
                    <option value="<?= e($act) ?>" <?= (($filters['action'] ?? '') === $act) ? 'selected' : '' ?>><?= e($act) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-item" style="min-width:135px;">
            <label>From</label>
            <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from'] ?? '') ?>">
        </div>
        <div class="filter-item" style="min-width:135px;">
            <label>To</label>
            <input type="date" name="date_to" class="form-control" value="<?= e($filters['date_to'] ?? '') ?>">
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="<?= e(url($routePrefix)) ?>" class="btn btn-outline">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Module</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>IP</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $l): ?>
                    <tr>
                        <td>#<?= (int) $l['log_id'] ?></td>
                        <td class="text-small" style="white-space:nowrap;"><?= e(format_datetime($l['created_at'])) ?></td>
                        <td class="text-small">
                            <strong><?= e($l['full_name'] ?? 'Guest / System') ?></strong>
                            <?php if (!empty($l['role'])): ?>
                                <div class="text-muted"><?= e($l['role']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge badge-navy"><?= e($l['module']) ?></span></td>
                        <td><code class="text-small"><?= e($l['action']) ?></code></td>
                        <td class="text-small"><?= e(mb_strimwidth((string) $l['description'], 0, 80, '...')) ?></td>
                        <td class="text-small text-muted"><?= e($l['ip_address'] ?? '-') ?></td>
                        <td>
                            <button type="button" class="btn btn-outline btn-sm js-view-log-detail"
                                    data-url="<?= e(url($routePrefix . '/' . $l['log_id'])) ?>">
                                <i class="fa-solid fa-magnifying-glass-plus"></i> Inspect
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
</div>

<!-- AJAX Log Inspection Modal -->
<div class="modal-backdrop" id="logDetailModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3><i class="fa-solid fa-shield-halved"></i> Audit Log Entry Details</h3>
            <button type="button" class="modal-close" data-modal-close><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body" id="logDetailBody"></div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" data-modal-close>Close</button>
        </div>
    </div>
</div>
