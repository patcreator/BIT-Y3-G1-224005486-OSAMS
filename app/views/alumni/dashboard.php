<div class="page-header-row">
    <div>
        <h1>Welcome, <?= e($authUser['full_name'] ?? 'Alumnus') ?></h1>
        <p>
            <?php if (!empty($alumniProfile)): ?>
                Class of <?= (int) $alumniProfile['graduation_year'] ?> &nbsp;·&nbsp; <?= e($alumniProfile['course']) ?>
            <?php else: ?>
                Registered Alumni Member Workspace
            <?php endif; ?>
        </p>
    </div>
    <div style="display:flex; gap:0.65rem;">
        <a href="<?= e(url('/portal/profile')) ?>" class="btn btn-outline"><i class="fa-solid fa-user-pen"></i> Edit Profile</a>
        <a href="<?= e(url('/portal/events')) ?>" class="btn btn-primary"><i class="fa-solid fa-calendar-days"></i> School Events</a>
    </div>
</div>

<!-- Alumni Personal KPI Summary -->
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Account Status</div>
            <div class="stat-value" style="font-size:1.35rem; color:var(--color-success);">Active &amp; Verified</div>
            <div class="stat-meta">Last login: <?= e(format_datetime($authUser['last_login_at'] ?? null)) ?></div>
        </div>
        <div class="circle-icon green"><i class="fa-solid fa-user-check"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Personal Donations</div>
            <div class="stat-value"><?= (int) ($donationSummary['donation_count'] ?? 0) ?></div>
            <div class="stat-meta"><?= (int) ($donationSummary['events_supported'] ?? 0) ?> school event(s) supported</div>
        </div>
        <div class="circle-icon blue"><i class="fa-solid fa-hand-holding-heart"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Total Contributed</div>
            <div class="stat-value" style="font-size:1.35rem;"><?= e(format_money((float) ($donationSummary['total_amount'] ?? 0))) ?></div>
            <div class="stat-meta">Latest: <?= e(format_date($donationSummary['last_donation_date'] ?? null)) ?></div>
        </div>
        <div class="circle-icon navy"><i class="fa-solid fa-coins"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Upcoming Events</div>
            <div class="stat-value"><?= count($upcomingEvents ?? []) ?></div>
            <div class="stat-meta">Published gatherings</div>
        </div>
        <div class="circle-icon amber"><i class="fa-solid fa-calendar-check"></i></div>
    </div>
</div>

<div class="grid-2">
    <!-- Upcoming School Events -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-calendar-days" style="color:var(--color-accent-blue);"></i> Upcoming School Events</h3>
            <a href="<?= e(url('/portal/events')) ?>" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="table-responsive">
            <?php if (empty($upcomingEvents)): ?>
                <div class="empty-state"><i class="fa-regular fa-calendar"></i><p>No upcoming events scheduled.</p></div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($upcomingEvents as $ev): ?>
                            <tr>
                                <td>
                                    <strong><?= e($ev['title']) ?></strong>
                                    <div class="text-small text-muted"><i class="fa-solid fa-location-dot"></i> <?= e($ev['venue']) ?></div>
                                </td>
                                <td class="text-small"><?= e(format_date($ev['event_date'])) ?></td>
                                <td><a href="<?= e(url('/portal/events/' . $ev['event_id'])) ?>" class="btn btn-outline btn-sm">Details</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Personal Recent Donations -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-receipt" style="color:var(--color-accent-blue);"></i> My Recent Contributions</h3>
            <a href="<?= e(url('/portal/donations')) ?>" class="btn btn-outline btn-sm">Full History</a>
        </div>
        <div class="table-responsive">
            <?php if (empty($recentDonations)): ?>
                <div class="empty-state"><i class="fa-solid fa-hand-holding-heart"></i><p>No donation records linked to your profile yet.</p></div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>Event</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentDonations as $d): ?>
                            <tr>
                                <td><code><?= e($d['reference_code'] ?? '#' . $d['donation_id']) ?></code></td>
                                <td><?= e($d['event_title']) ?></td>
                                <td class="fw-bold"><?= e(format_money((float) $d['amount'])) ?></td>
                                <td class="text-small"><?= e(format_date($d['donated_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Notifications & Personal Activity -->
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-bell" style="color:var(--color-accent-blue);"></i> Recent Notifications</h3>
            <a href="<?= e(url('/portal/notifications')) ?>" class="btn btn-outline btn-sm">All Notifications</a>
        </div>
        <div class="card-body">
            <?php if (empty($recentNotifications)): ?>
                <p class="text-muted mb-0">No notifications yet.</p>
            <?php else: ?>
                <?php foreach ($recentNotifications as $n): ?>
                    <div style="padding:0.65rem 0; border-bottom:1px solid var(--color-border);">
                        <div style="display:flex; justify-content:space-between;">
                            <strong class="text-small"><?= e($n['title']) ?></strong>
                            <span class="text-small text-muted"><?= e(format_datetime($n['created_at'], 'M j')) ?></span>
                        </div>
                        <div class="text-small text-muted"><?= e($n['message']) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-clock-rotate-left" style="color:var(--color-accent-blue);"></i> Recent Account Activity</h3>
            <a href="<?= e(url('/portal/activity')) ?>" class="btn btn-outline btn-sm">Activity History</a>
        </div>
        <div class="card-body">
            <?php foreach ($recentLogs as $log): ?>
                <div style="padding:0.6rem 0; border-bottom:1px solid var(--color-border); display:flex; justify-content:space-between; gap:1rem;">
                    <div>
                        <span class="badge badge-navy"><?= e($log['module']) ?></span>
                        <span class="text-small"><?= e($log['description']) ?></span>
                    </div>
                    <span class="text-small text-muted" style="white-space:nowrap;"><?= e(format_datetime($log['created_at'], 'M j, H:i')) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
