<div class="page-header-row">
    <div>
        <h1>Notifications &amp; System Announcements</h1>
        <p>Broadcast announcements to Alumni, Staff, or specific individuals and manage your administrator alerts.</p>
    </div>
    <form method="POST" action="<?= e(url('/admin/notifications/mark-all-read')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline"><i class="fa-solid fa-check-double"></i> Mark My Alerts Read</button>
    </form>
</div>

<div class="grid-2" style="grid-template-columns: 1.15fr 1.35fr;">
    <!-- Publish Announcement Card -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-bullhorn" style="color:var(--color-accent-blue);"></i> Publish Announcement / Notification</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= e(url('/admin/notifications/broadcast')) ?>">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label">Target Audience *</label>
                    <select name="audience" id="audienceSelect" class="form-control">
                        <option value="all">All Active Registered Users (Alumni, Staff &amp; Admins)</option>
                        <option value="alumni">All Active Alumni Only</option>
                        <option value="staff">All Active Staff Only</option>
                        <option value="specific_user">Specific Individual User</option>
                    </select>
                </div>

                <div class="form-group" id="specificUserGroup" style="display:none;">
                    <label class="form-label">Select Recipient User *</label>
                    <select name="specific_user" class="form-control">
                        <option value="">— Select User —</option>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= (int) $u['user_id'] ?>"><?= e($u['full_name']) ?> (@<?= e($u['username']) ?> · <?= e($u['role']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Notification Category</label>
                    <select name="type" class="form-control">
                        <option value="announcement">Official School Announcement</option>
                        <option value="info">Information</option>
                        <option value="success">Positive Notice</option>
                        <option value="warning">Important Alert</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. 2027 Alumni Mentorship Applications Open" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Message *</label>
                    <textarea name="message" class="form-control" rows="4" placeholder="Write the full notification message..." required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Optional Portal Action Link</label>
                    <input type="text" name="link" class="form-control" placeholder="e.g. /portal/events">
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-paper-plane"></i> Send Notification
                </button>
            </form>
        </div>
    </div>

    <!-- Admin Alerts Feed -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-bell" style="color:var(--color-accent-blue);"></i> My Administrator Alerts</h3>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Alert</th><th>Time</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($myFeed as $n): ?>
                        <tr class="js-notif-item" style="<?= (int) $n['is_read'] === 0 ? 'background:#F0F7FF;' : '' ?>">
                            <td>
                                <strong class="text-small"><?= e($n['title']) ?></strong>
                                <div class="text-small text-muted"><?= e($n['message']) ?></div>
                            </td>
                            <td class="text-small" style="white-space:nowrap;"><?= e(format_datetime($n['created_at'], 'M j, H:i')) ?></td>
                            <td>
                                <?php if ((int) $n['is_read'] === 0): ?>
                                    <button type="button" class="btn btn-outline btn-sm js-mark-notif-read"
                                            data-url="<?= e(url('/admin/notifications/' . $n['notification_id'] . '/read')) ?>">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                <?php else: ?>
                                    <span class="badge badge-success">Read</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- System Notification Log -->
<div class="card">
    <div class="card-header">
        <h3><i class="fa-solid fa-envelopes-bulk" style="color:var(--color-accent-blue);"></i> Dispatched Notifications Ledger</h3>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>ID</th><th>Recipient / Target</th><th>Title &amp; Message</th><th>Read</th><th>Created</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($allSent as $sn): ?>
                    <tr>
                        <td>#<?= (int) $sn['notification_id'] ?></td>
                        <td class="text-small">
                            <?php if (!empty($sn['recipient_name'])): ?>
                                <strong><?= e($sn['recipient_name']) ?></strong> <span class="badge badge-navy"><?= e($sn['recipient_role']) ?></span>
                            <?php else: ?>
                                <span class="badge badge-info">Broadcast: <?= e($sn['target_role']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong class="text-small"><?= e($sn['title']) ?></strong>
                            <div class="text-small text-muted"><?= e(mb_strimwidth((string) $sn['message'], 0, 90, '...')) ?></div>
                        </td>
                        <td><?= (int) $sn['is_read'] === 1 ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-warning">Unread</span>' ?></td>
                        <td class="text-small"><?= e(format_datetime($sn['created_at'])) ?></td>
                        <td>
                            <form method="POST" action="<?= e(url('/admin/notifications/' . $sn['notification_id'] . '/delete')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-ghost-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
</div>
