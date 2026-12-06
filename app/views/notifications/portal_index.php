<div class="page-header-row">
    <div>
        <h1>My Notifications</h1>
        <p>School announcements, event alerts, and account updates.</p>
    </div>
    <form method="POST" action="<?= e(url('/portal/notifications/mark-all-read')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline"><i class="fa-solid fa-check-double"></i> Mark All as Read</button>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <?php if (empty($notifications)): ?>
            <div class="empty-state">
                <i class="fa-regular fa-bell"></i>
                <h4>You're All Caught Up</h4>
                <p>No notifications at this time.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Notification</th>
                        <th>Received</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($notifications as $n): ?>
                        <tr class="js-notif-item" style="<?= (int) $n['is_read'] === 0 ? 'background:#F0F7FF;' : '' ?>">
                            <td>
                                <strong><?= e($n['title']) ?></strong>
                                <div class="text-small text-muted mt-2"><?= e($n['message']) ?></div>
                                <?php if (!empty($n['link'])): ?>
                                    <div class="mt-2"><a href="<?= e(url($n['link'])) ?>" class="text-small fw-bold">Open Linked Page &rarr;</a></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-small" style="white-space:nowrap;"><?= e(format_datetime($n['created_at'])) ?></td>
                            <td>
                                <?php if ((int) $n['is_read'] === 1): ?>
                                    <span class="badge badge-success"><i class="fa-solid fa-check"></i> Read</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Unread</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ((int) $n['is_read'] === 0): ?>
                                    <button type="button" class="btn btn-outline btn-sm js-mark-notif-read"
                                            data-url="<?= e(url('/portal/notifications/' . $n['notification_id'] . '/read')) ?>">
                                        <i class="fa-solid fa-check"></i> Mark Read
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
</div>
