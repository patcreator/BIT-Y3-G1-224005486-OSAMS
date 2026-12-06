<div class="page-header-row">
    <div>
        <h1>Login History &amp; Failed Attempt Monitor</h1>
        <p>Track successful sign-ins, failed credential attempts, IP addresses, and client user agents.</p>
    </div>
    <div style="display:flex; gap:0.65rem; align-items:center;">
        <span class="badge badge-danger" style="padding:0.5rem 0.9rem; font-size:0.82rem;">
            <i class="fa-solid fa-triangle-exclamation"></i> Failed Attempts (Last 24h): <?= (int) $failedLast24h ?>
        </span>
        <a href="<?= e(url('/admin/login-history/export?' . http_build_query($filters))) ?>" class="btn btn-outline">
            <i class="fa-solid fa-file-csv"></i> Export CSV
        </a>
    </div>
</div>

<div class="card">
    <form method="GET" action="<?= e(url('/admin/login-history')) ?>" class="filter-bar">
        <div class="filter-item" style="flex:1.8;">
            <label>Search Identifier / IP / Failure Reason</label>
            <input type="text" name="q" class="form-control" placeholder="Username, IP, reason..." value="<?= e($filters['q'] ?? '') ?>">
        </div>
        <div class="filter-item">
            <label>Account</label>
            <select name="user_id" class="form-control">
                <option value="">All Accounts</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= (int) $u['user_id'] ?>" <?= ((string) ($filters['user_id'] ?? '') === (string) $u['user_id']) ? 'selected' : '' ?>>
                        <?= e($u['full_name']) ?> (@<?= e($u['username']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-item">
            <label>Login Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="success" <?= (($filters['status'] ?? '') === 'success') ? 'selected' : '' ?>>Successful</option>
                <option value="failed" <?= (($filters['status'] ?? '') === 'failed') ? 'selected' : '' ?>>Failed</option>
            </select>
        </div>
        <div class="filter-item" style="min-width:135px;">
            <label>From Date</label>
            <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from'] ?? '') ?>">
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="<?= e(url('/admin/login-history')) ?>" class="btn btn-outline">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date &amp; Time</th>
                    <th>Identifier Attempted</th>
                    <th>Matched User</th>
                    <th>Status</th>
                    <th>Failure Reason</th>
                    <th>IP Address</th>
                    <th>Browser / User Agent</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $r): ?>
                    <tr>
                        <td class="text-small" style="white-space:nowrap;"><?= e(format_datetime($r['created_at'])) ?></td>
                        <td><strong><?= e($r['identifier_attempted']) ?></strong></td>
                        <td class="text-small">
                            <?php if (!empty($r['full_name'])): ?>
                                <?= e($r['full_name']) ?> <span class="badge badge-navy"><?= e($r['role']) ?></span>
                            <?php else: ?>
                                <span class="text-muted">Unmatched</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                        <td class="text-small text-muted"><?= e($r['failure_reason'] ?: '—') ?></td>
                        <td class="text-small"><code><?= e($r['ip_address'] ?? '—') ?></code></td>
                        <td class="text-small text-muted"><?= e(mb_strimwidth((string) ($r['user_agent'] ?? ''), 0, 58, '...')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
</div>
