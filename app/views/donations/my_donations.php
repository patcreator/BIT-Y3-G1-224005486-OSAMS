<div class="page-header-row">
    <div>
        <h1>My Donation History &amp; Summary</h1>
        <p>Official contribution records verified and recorded by the school advancement office on your alumni profile.</p>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-outline no-print">
        <i class="fa-solid fa-print"></i> Print Statement
    </button>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Recorded Donations</div>
            <div class="stat-value"><?= (int) ($summary['donation_count'] ?? 0) ?></div>
        </div>
        <div class="circle-icon blue"><i class="fa-solid fa-receipt"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Cumulative Contribution</div>
            <div class="stat-value" style="font-size:1.4rem;"><?= e(format_money((float) ($summary['total_amount'] ?? 0))) ?></div>
        </div>
        <div class="circle-icon green"><i class="fa-solid fa-hand-holding-heart"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">School Events Supported</div>
            <div class="stat-value"><?= (int) ($summary['events_supported'] ?? 0) ?></div>
        </div>
        <div class="circle-icon navy"><i class="fa-solid fa-calendar-check"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Most Recent Contribution</div>
            <div class="stat-value" style="font-size:1.2rem;"><?= e(format_date($summary['last_donation_date'] ?? null)) ?></div>
        </div>
        <div class="circle-icon amber"><i class="fa-regular fa-clock"></i></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fa-solid fa-list-check" style="color:var(--color-accent-blue);"></i> Personal Contribution Ledger</h3>
    </div>
    <div class="table-responsive">
        <?php if (empty($donations)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-hand-holding-heart"></i>
                <h4>No Recorded Donations Yet</h4>
                <p>Contributions recorded by the Alumni Advancement Office against your profile will appear here automatically.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Reference Code</th>
                        <th>School Event</th>
                        <th>Donated Date</th>
                        <th>Amount</th>
                        <th>Notes / Allocation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($donations as $d): ?>
                        <tr>
                            <td><code><?= e($d['reference_code'] ?? '#' . $d['donation_id']) ?></code></td>
                            <td>
                                <strong><?= e($d['event_title']) ?></strong>
                                <div class="text-small text-muted"><?= e($d['venue']) ?></div>
                            </td>
                            <td><?= e(format_date($d['donated_at'])) ?></td>
                            <td class="fw-bold"><?= e(format_money((float) $d['amount'])) ?></td>
                            <td class="text-small text-muted"><?= e($d['notes'] ?: 'General event support') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
