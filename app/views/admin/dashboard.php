<div class="page-header-row">
    <div>
        <h1>Administrator Management Dashboard</h1>
        <p>Live operational metrics, pending staff approvals, recent contributions, and system audit activity.</p>
    </div>
    <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
        <a href="<?= e(url('/admin/reports')) ?>" class="btn btn-outline"><i class="fa-solid fa-chart-pie"></i> Analytics &amp; Exports</a>
        <a href="<?= e(url('/admin/alumni')) ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Manage Alumni</a>
    </div>
</div>

<!-- Complete 11 Required System Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Alumni</div>
            <div class="stat-value"><?= number_format((int) $stats['total_alumni']) ?></div>
            <div class="stat-meta"><a href="<?= e(url('/admin/alumni')) ?>">View directory &rarr;</a></div>
        </div>
        <div class="circle-icon blue"><i class="fa-solid fa-user-graduate"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Total Staff</div>
            <div class="stat-value"><?= number_format((int) $stats['total_staff']) ?></div>
            <div class="stat-meta"><a href="<?= e(url('/admin/staff')) ?>">Manage staff &rarr;</a></div>
        </div>
        <div class="circle-icon navy"><i class="fa-solid fa-user-tie"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Pending Staff Approvals</div>
            <div class="stat-value" style="color:<?= $stats['pending_staff'] > 0 ? 'var(--color-warning)' : 'inherit' ?>;">
                <?= number_format((int) $stats['pending_staff']) ?>
            </div>
            <div class="stat-meta"><a href="<?= e(url('/admin/staff?status=pending')) ?>">Review requests &rarr;</a></div>
        </div>
        <div class="circle-icon amber"><i class="fa-solid fa-user-clock"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Registered Users</div>
            <div class="stat-value"><?= number_format((int) $stats['total_users']) ?></div>
            <div class="stat-meta">
                <?= (int) $stats['active_accounts'] ?> active · <?= (int) $stats['suspended_accounts'] ?> suspended
            </div>
        </div>
        <div class="circle-icon green"><i class="fa-solid fa-users"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">School Events</div>
            <div class="stat-value"><?= number_format((int) $stats['total_events']) ?></div>
            <div class="stat-meta">
                <?= (int) $stats['upcoming_events'] ?> upcoming · <?= (int) $stats['completed_events'] ?> completed
            </div>
        </div>
        <div class="circle-icon blue"><i class="fa-solid fa-calendar-days"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Donations Recorded</div>
            <div class="stat-value"><?= number_format((int) $stats['donation_count']) ?></div>
            <div class="stat-meta">Total: <strong><?= e(format_money((float) $stats['donation_total'])) ?></strong></div>
        </div>
        <div class="circle-icon green"><i class="fa-solid fa-hand-holding-dollar"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Active Accounts</div>
            <div class="stat-value"><?= number_format((int) $stats['active_accounts']) ?></div>
            <div class="stat-meta"><?= (int) $stats['suspended_accounts'] ?> suspended account(s)</div>
        </div>
        <div class="circle-icon navy"><i class="fa-solid fa-user-check"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Failed Logins (24h)</div>
            <div class="stat-value"><?= number_format((int) $stats['failed_logins_24h']) ?></div>
            <div class="stat-meta"><a href="<?= e(url('/admin/login-history?status=failed')) ?>">Security monitor &rarr;</a></div>
        </div>
        <div class="circle-icon red"><i class="fa-solid fa-shield-virus"></i></div>
    </div>
</div>

<!-- Pending Staff Approvals Banner / Table -->
<?php if (!empty($pendingStaffRecords)): ?>
<div class="card">
    <div class="card-header">
        <h3><i class="fa-solid fa-user-clock" style="color:var(--color-warning);"></i> Pending Staff Registrations Requiring Approval</h3>
        <a href="<?= e(url('/admin/staff?status=pending')) ?>" class="btn btn-outline btn-sm">Open Staff Queue</a>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Staff Name</th>
                    <th>Department &amp; Position</th>
                    <th>Email</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingStaffRecords as $ps): ?>
                    <tr>
                        <td><strong><?= e($ps['full_name']) ?></strong><div class="text-small text-muted">@<?= e($ps['username'] ?? '') ?></div></td>
                        <td><?= e($ps['department']) ?><div class="text-small text-muted"><?= e($ps['position']) ?></div></td>
                        <td><?= e($ps['email']) ?></td>
                        <td class="text-small"><?= e(format_datetime($ps['created_at'])) ?></td>
                        <td>
                            <div class="table-actions">
                                <form method="POST" action="<?= e(url('/admin/staff/' . $ps['staff_id'] . '/approve')) ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i> Approve</button>
                                </form>
                                <form method="POST" action="<?= e(url('/admin/staff/' . $ps['staff_id'] . '/reject')) ?>" data-confirm="Decline this staff registration request?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-ghost-danger btn-sm"><i class="fa-solid fa-xmark"></i> Reject</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="grid-2">
    <!-- Recent Recorded Donations -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-coins" style="color:var(--color-accent-blue);"></i> Recent Alumni Donations</h3>
            <a href="<?= e(url('/admin/donations')) ?>" class="btn btn-outline btn-sm">Manage All</a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Alumnus</th>
                        <th>Event</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentDonations as $d): ?>
                        <tr>
                            <td>
                                <strong><?= e($d['alumni_name']) ?></strong>
                                <div class="text-small text-muted">Class of <?= (int) $d['graduation_year'] ?></div>
                            </td>
                            <td class="text-small"><?= e($d['event_title']) ?></td>
                            <td class="fw-bold"><?= e(format_money((float) $d['amount'])) ?></td>
                            <td class="text-small"><?= e(format_date($d['donated_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent System Audit Trail -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-clipboard-list" style="color:var(--color-accent-blue);"></i> Latest Audit Trail Entries</h3>
            <a href="<?= e(url('/admin/logs')) ?>" class="btn btn-outline btn-sm">Full Audit Log</a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Actor</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentLogs as $l): ?>
                        <tr>
                            <td class="text-small fw-bold"><?= e($l['full_name'] ?? 'System') ?></td>
                            <td><span class="badge badge-navy"><?= e($l['module']) ?></span></td>
                            <td class="text-small"><?= e(mb_strimwidth((string) $l['description'], 0, 68, '...')) ?></td>
                            <td class="text-small text-muted" style="white-space:nowrap;"><?= e(format_datetime($l['created_at'], 'M j, H:i')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
