<div class="page-header-row">
    <div>
        <h1>Reports &amp; Institutional Analytics</h1>
        <p>Live MySQL aggregations across Alumni cohorts, Academic courses, Staff departments, School events, and Donations.</p>
    </div>
    <div style="display:flex; gap:0.65rem;" class="no-print">
        <button type="button" onclick="window.print()" class="btn btn-navy">
            <i class="fa-solid fa-print"></i> Print Full Report
        </button>
    </div>
</div>

<!-- Executive KPI Summary -->
<div class="stats-grid">
    <div class="stat-card">
        <div><div class="stat-label">Total Alumni</div><div class="stat-value"><?= number_format((int) $kpis['total_alumni']) ?></div></div>
        <div class="circle-icon blue"><i class="fa-solid fa-user-graduate"></i></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Total Staff</div><div class="stat-value"><?= number_format((int) $kpis['total_staff']) ?></div><div class="stat-meta"><?= (int) $kpis['pending_staff'] ?> pending</div></div>
        <div class="circle-icon navy"><i class="fa-solid fa-user-tie"></i></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">School Events</div><div class="stat-value"><?= number_format((int) $kpis['total_events']) ?></div><div class="stat-meta"><?= (int) $kpis['upcoming_events'] ?> upcoming · <?= (int) $kpis['completed_events'] ?> completed</div></div>
        <div class="circle-icon amber"><i class="fa-solid fa-calendar-days"></i></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Total Donations</div><div class="stat-value" style="font-size:1.35rem;"><?= e(format_money((float) $kpis['donation_total'])) ?></div><div class="stat-meta"><?= (int) $kpis['donation_count'] ?> contribution(s)</div></div>
        <div class="circle-icon green"><i class="fa-solid fa-coins"></i></div>
    </div>
</div>

<!-- 1 & 2: Alumni by Graduation Year & Alumni by Course -->
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-graduation-cap" style="color:var(--color-accent-blue);"></i> 1. Alumni by Graduation Year</h3>
            <a href="<?= e(url($exportBaseUrl . '?type=alumni_by_year')) ?>" class="btn btn-outline btn-sm no-print">
                <i class="fa-solid fa-download"></i> CSV
            </a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Class Year</th><th>Alumni</th><th>Portal Linked</th><th>Cohort Donations</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($alumniByYear as $row): ?>
                        <tr>
                            <td><strong>Class of <?= (int) $row['graduation_year'] ?></strong></td>
                            <td><?= (int) $row['alumni_count'] ?></td>
                            <td><?= (int) $row['registered_portal_count'] ?></td>
                            <td class="fw-bold"><?= e(format_money((float) $row['cohort_donations'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-book-open" style="color:var(--color-accent-blue);"></i> 2. Alumni by Course / Program</h3>
            <a href="<?= e(url($exportBaseUrl . '?type=alumni_by_course')) ?>" class="btn btn-outline btn-sm no-print">
                <i class="fa-solid fa-download"></i> CSV
            </a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Course / Program</th><th>Alumni</th><th>Span</th><th>Donations</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($alumniByCourse as $row): ?>
                        <tr>
                            <td><strong><?= e($row['course']) ?></strong></td>
                            <td><?= (int) $row['alumni_count'] ?></td>
                            <td class="text-small text-muted"><?= (int) $row['earliest_cohort'] ?>–<?= (int) $row['latest_cohort'] ?></td>
                            <td class="fw-bold"><?= e(format_money((float) $row['course_donations'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 3 & 6: Staff by Department & Donations by Date -->
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-sitemap" style="color:var(--color-accent-blue);"></i> 3. Staff by Department</h3>
            <a href="<?= e(url($exportBaseUrl . '?type=staff_by_department')) ?>" class="btn btn-outline btn-sm no-print">
                <i class="fa-solid fa-download"></i> CSV
            </a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Department</th><th>Total</th><th>Active</th><th>Pending</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($staffByDepartment as $row): ?>
                        <tr>
                            <td><strong><?= e($row['department']) ?></strong></td>
                            <td><?= (int) $row['staff_count'] ?></td>
                            <td><span class="badge badge-active"><?= (int) $row['active_count'] ?></span></td>
                            <td><span class="badge badge-pending"><?= (int) $row['pending_count'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-calendar-week" style="color:var(--color-accent-blue);"></i> 6. Donations by Date (Monthly)</h3>
            <a href="<?= e(url($exportBaseUrl . '?type=donations_by_date&date_from=' . urlencode($dateFrom) . '&date_to=' . urlencode($dateTo))) ?>" class="btn btn-outline btn-sm no-print">
                <i class="fa-solid fa-download"></i> CSV
            </a>
        </div>
        <form method="GET" action="<?= e(url($routePrefix)) ?>" class="filter-bar no-print">
            <div class="filter-item">
                <label>From Date</label>
                <input type="date" name="date_from" class="form-control" value="<?= e($dateFrom) ?>">
            </div>
            <div class="filter-item">
                <label>To Date</label>
                <input type="date" name="date_to" class="form-control" value="<?= e($dateTo) ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        </form>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Month</th><th>Donations</th><th>Donors</th><th>Total Amount</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($donationsByDate as $row): ?>
                        <tr>
                            <td><strong><?= e($row['donation_month']) ?></strong></td>
                            <td><?= (int) $row['donation_count'] ?></td>
                            <td><?= (int) $row['unique_donors'] ?></td>
                            <td class="fw-bold"><?= e(format_money((float) $row['total_amount'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 4: Donations by Event & 7: Event Statistics -->
<div class="card">
    <div class="card-header">
        <h3><i class="fa-solid fa-chart-bar" style="color:var(--color-accent-blue);"></i> 4 &amp; 7. Event Statistics &amp; Donations by Event</h3>
        <div style="display:flex; gap:0.5rem;" class="no-print">
            <a href="<?= e(url($exportBaseUrl . '?type=donations_by_event')) ?>" class="btn btn-outline btn-sm"><i class="fa-solid fa-download"></i> Donations by Event CSV</a>
            <a href="<?= e(url($exportBaseUrl . '?type=event_statistics')) ?>" class="btn btn-outline btn-sm"><i class="fa-solid fa-download"></i> Event Stats CSV</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Event Title</th>
                    <th>Event Date</th>
                    <th>Status</th>
                    <th>Donations</th>
                    <th>Unique Donors</th>
                    <th>Total Raised</th>
                    <th>Average Contribution</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donationsByEvent as $row): ?>
                    <tr>
                        <td><strong><?= e($row['title']) ?></strong></td>
                        <td class="text-small"><?= e(format_date($row['event_date'])) ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                        <td><?= (int) $row['donation_count'] ?></td>
                        <td><?= (int) $row['donor_count'] ?></td>
                        <td class="fw-bold"><?= e(format_money((float) $row['total_amount'])) ?></td>
                        <td class="text-small"><?= e(format_money((float) $row['average_amount'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 5: Donations by Alumni -->
<div class="card">
    <div class="card-header">
        <h3><i class="fa-solid fa-award" style="color:var(--color-accent-blue);"></i> 5. Top Alumni Contributors</h3>
        <a href="<?= e(url($exportBaseUrl . '?type=donations_by_alumni')) ?>" class="btn btn-outline btn-sm no-print">
            <i class="fa-solid fa-download"></i> Export CSV
        </a>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>Alumni Name</th><th>Class Year</th><th>Course</th><th>Contributions</th><th>Total Contributed</th><th>Latest Date</th></tr>
            </thead>
            <tbody>
                <?php foreach ($donationsByAlumni as $row): ?>
                    <tr>
                        <td><strong><?= e($row['full_name']) ?></strong><div class="text-small text-muted"><?= e($row['email']) ?></div></td>
                        <td>Class of <?= (int) $row['graduation_year'] ?></td>
                        <td class="text-small"><?= e($row['course']) ?></td>
                        <td><?= (int) $row['donation_count'] ?></td>
                        <td class="fw-bold"><?= e(format_money((float) $row['total_amount'])) ?></td>
                        <td class="text-small"><?= e(format_date($row['latest_donation'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
