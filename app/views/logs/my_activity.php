<div class="page-header-row">
    <div>
        <h1>My Activity &amp; Login History</h1>
        <p>Append-only audit history of your account actions and recent sign-in sessions.</p>
    </div>
</div>

<div class="grid-2" style="grid-template-columns: 1.4fr 1fr;">
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-clipboard-list" style="color:var(--color-accent-blue);"></i> Personal Activity History</h3>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $l): ?>
                        <tr>
                            <td class="text-small" style="white-space:nowrap;"><?= e(format_datetime($l['created_at'])) ?></td>
                            <td><span class="badge badge-navy"><?= e($l['module']) ?></span></td>
                            <td class="text-small"><?= e($l['description']) ?></td>
                            <td class="text-small text-muted"><?= e($l['ip_address'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-user-shield" style="color:var(--color-accent-blue);"></i> Recent Login Sessions</h3>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date &amp; Time</th>
                        <th>Status</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logins as $lg): ?>
                        <tr>
                            <td class="text-small"><?= e(format_datetime($lg['created_at'])) ?></td>
                            <td><span class="badge badge-<?= e($lg['status']) ?>"><?= e($lg['status']) ?></span></td>
                            <td class="text-small text-muted"><?= e($lg['ip_address'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
