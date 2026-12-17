<div class="page-header-row">
    <div>
        <h1>Staff Workspace - <?= e($authUser['full_name'] ?? 'Staff Member') ?></h1>
        <p>
            <?php if (!empty($staffProfile)): ?>
                <?= e($staffProfile['position']) ?> &nbsp;·&nbsp; <?= e($staffProfile['department']) ?>
            <?php else: ?>
                Authorized Staff Portal
            <?php endif; ?>
        </p>
    </div>
    <div>
        <a href="<?= e(url('/portal/profile')) ?>" class="btn btn-outline"><i class="fa-solid fa-id-card"></i> My Profile</a>
    </div>
</div>

<!-- Staff Overview Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Alumni</div>
            <div class="stat-value"><?= number_format((int) ($systemOverview['total_alumni'] ?? 0)) ?></div>
            <div class="stat-meta">Institutional alumni records</div>
        </div>
        <div class="circle-icon blue"><i class="fa-solid fa-user-graduate"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Upcoming Events</div>
            <div class="stat-value"><?= number_format((int) ($systemOverview['upcoming_events'] ?? 0)) ?></div>
            <div class="stat-meta"><?= number_format((int) ($systemOverview['total_events'] ?? 0)) ?> total events</div>
        </div>
        <div class="circle-icon navy"><i class="fa-solid fa-calendar-days"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Recorded Donations</div>
            <div class="stat-value"><?= number_format((int) ($systemOverview['total_donations'] ?? 0)) ?></div>
            <div class="stat-meta"><?= e(format_money((float) ($systemOverview['donation_amount'] ?? 0))) ?></div>
        </div>
        <div class="circle-icon green"><i class="fa-solid fa-coins"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Granted Permissions</div>
            <div class="stat-value"><?= count($permissions ?? []) ?></div>
            <div class="stat-meta">Assigned by Administrator</div>
        </div>
        <div class="circle-icon amber"><i class="fa-solid fa-key"></i></div>
    </div>
</div>

<div class="grid-2">
    <!-- Assigned Staff Module Permissions -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-sliders" style="color:var(--color-accent-blue);"></i> Your Configured Module Permissions</h3>
        </div>
        <div class="card-body">
            <?php if (empty($permissions)): ?>
                <div class="alert alert-info mb-0">
                    <div class="alert-content">
                        <i class="fa-solid fa-circle-info"></i>
                        <div>Your staff account is active with standard portal viewing access. Contact the Administrator if you require Alumni, Event, Donation, or Report management permissions.</div>
                    </div>
                </div>
            <?php else: ?>
                <div style="display:flex; flex-direction:column; gap:0.75rem;">
                    <?php if (in_array('manage_alumni', $permissions, true)): ?>
                        <a href="<?= e(url('/portal/manage/alumni')) ?>" class="btn btn-outline" style="justify-content:space-between;">
                            <span><i class="fa-solid fa-user-graduate"></i> Manage Alumni Records</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (in_array('manage_events', $permissions, true)): ?>
                        <a href="<?= e(url('/portal/manage/events')) ?>" class="btn btn-outline" style="justify-content:space-between;">
                            <span><i class="fa-solid fa-calendar-check"></i> Manage School Events</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (in_array('manage_donations', $permissions, true)): ?>
                        <a href="<?= e(url('/portal/manage/donations')) ?>" class="btn btn-outline" style="justify-content:space-between;">
                            <span><i class="fa-solid fa-hand-holding-dollar"></i> Record &amp; View Donations</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (in_array('view_reports', $permissions, true)): ?>
                        <a href="<?= e(url('/portal/manage/reports')) ?>" class="btn btn-outline" style="justify-content:space-between;">
                            <span><i class="fa-solid fa-chart-column"></i> View Reports &amp; Exports</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (in_array('view_activity_logs', $permissions, true)): ?>
                        <a href="<?= e(url('/portal/manage/logs')) ?>" class="btn btn-outline" style="justify-content:space-between;">
                            <span><i class="fa-solid fa-clipboard-list"></i> View Relevant Activity Records</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-calendar-days" style="color:var(--color-accent-blue);"></i> Upcoming School Events</h3>
            <a href="<?= e(url('/portal/events')) ?>" class="btn btn-outline btn-sm">Browse Events</a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Venue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($upcomingEvents as $ev): ?>
                        <tr>
                            <td><a href="<?= e(url('/portal/events/' . $ev['event_id'])) ?>" class="fw-bold"><?= e($ev['title']) ?></a></td>
                            <td class="text-small"><?= e(format_date($ev['event_date'])) ?></td>
                            <td class="text-small text-muted"><?= e($ev['venue']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
