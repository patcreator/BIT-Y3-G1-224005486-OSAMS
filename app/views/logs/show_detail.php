<div class="page-header-row">
    <div>
        <h1>Audit Log Entry #<?= (int) $log['log_id'] ?></h1>
        <p>Recorded at <?= e(format_datetime($log['created_at'])) ?></p>
    </div>
    <a href="<?= e(url(is_admin() ? '/admin/logs' : '/portal/manage/logs')) ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="data-table">
            <tr><th style="width:180px;">Log ID</th><td>#<?= (int) $log['log_id'] ?></td></tr>
            <tr><th>Timestamp</th><td><?= e($log['created_at']) ?></td></tr>
            <tr><th>Actor</th><td><?= e($log['full_name'] ?? 'Guest / System') ?> <?= !empty($log['username']) ? '(@' . e($log['username']) . ')' : '' ?></td></tr>
            <tr><th>Module</th><td><span class="badge badge-navy"><?= e($log['module']) ?></span></td></tr>
            <tr><th>Action</th><td><code><?= e($log['action']) ?></code></td></tr>
            <tr><th>Description</th><td><?= e($log['description']) ?></td></tr>
            <tr><th>IP Address</th><td><?= e($log['ip_address'] ?? '—') ?></td></tr>
            <tr><th>User Agent</th><td><?= e($log['user_agent'] ?? '—') ?></td></tr>
        </table>
    </div>
</div>
