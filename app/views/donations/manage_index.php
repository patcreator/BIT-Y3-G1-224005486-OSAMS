<div class="page-header-row">
    <div>
        <h1>Donation Management</h1>
        <p>Record official alumni contributions linked to school events (manual institutional ledger - no external payment gateway processing).</p>
    </div>
    <div style="display:flex; gap:0.65rem;">
        <a href="<?= e(url($routePrefix . '/export?' . http_build_query($filters))) ?>" class="btn btn-outline">
            <i class="fa-solid fa-file-csv"></i> Export CSV
        </a>
        <button type="button" class="btn btn-primary" data-modal-open="recordDonationModal">
            <i class="fa-solid fa-plus"></i> Record Donation
        </button>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">All-Time Donations</div>
            <div class="stat-value"><?= number_format((int) ($globalSummary['total_donations'] ?? 0)) ?></div>
            <div class="stat-meta"><?= (int) ($globalSummary['unique_donors'] ?? 0) ?> unique alumni donors</div>
        </div>
        <div class="circle-icon blue"><i class="fa-solid fa-receipt"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Recorded Value</div>
            <div class="stat-value" style="font-size:1.45rem;"><?= e(format_money((float) ($globalSummary['total_amount'] ?? 0))) ?></div>
            <div class="stat-meta">Institutional ledger total</div>
        </div>
        <div class="circle-icon green"><i class="fa-solid fa-coins"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Filtered Selection Total</div>
            <div class="stat-value" style="font-size:1.45rem;"><?= e(format_money((float) ($filteredSum ?? 0))) ?></div>
            <div class="stat-meta"><?= (int) ($meta['total'] ?? 0) ?> matching record(s)</div>
        </div>
        <div class="circle-icon navy"><i class="fa-solid fa-filter-circle-dollar"></i></div>
    </div>
</div>

<div class="card">
    <form method="GET" action="<?= e(url($routePrefix)) ?>" class="filter-bar">
        <div class="filter-item">
            <label>Search</label>
            <input type="text" name="q" class="form-control" placeholder="Ref code, alumni, event, notes..." value="<?= e($filters['q'] ?? '') ?>">
        </div>
        <div class="filter-item">
            <label>Filter by Alumni</label>
            <select name="alumni_id" class="form-control">
                <option value="">All Alumni</option>
                <?php foreach ($alumniOptions as $ao): ?>
                    <option value="<?= (int) $ao['alumni_id'] ?>" <?= ((string) ($filters['alumni_id'] ?? '') === (string) $ao['alumni_id']) ? 'selected' : '' ?>>
                        <?= e($ao['full_name']) ?> (<?= (int) $ao['graduation_year'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-item">
            <label>Filter by Event</label>
            <select name="event_id" class="form-control">
                <option value="">All Events</option>
                <?php foreach ($eventOptions as $eo): ?>
                    <option value="<?= (int) $eo['event_id'] ?>" <?= ((string) ($filters['event_id'] ?? '') === (string) $eo['event_id']) ? 'selected' : '' ?>>
                        <?= e($eo['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-item" style="min-width:135px;">
            <label>From Date</label>
            <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from'] ?? '') ?>">
        </div>
        <div class="filter-item" style="min-width:135px;">
            <label>To Date</label>
            <input type="date" name="date_to" class="form-control" value="<?= e($filters['date_to'] ?? '') ?>">
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="<?= e(url($routePrefix)) ?>" class="btn btn-outline">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <?php if (empty($donations)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-coins"></i>
                <h4>No Donation Records Match Your Filter</h4>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Alumnus</th>
                        <th>School Event</th>
                        <th>Amount</th>
                        <th>Donated Date</th>
                        <th>Recorded By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($donations as $d): ?>
                        <tr>
                            <td><code><?= e($d['reference_code'] ?? '#' . $d['donation_id']) ?></code></td>
                            <td>
                                <strong><?= e($d['alumni_name']) ?></strong>
                                <div class="text-small text-muted">Class of <?= (int) $d['graduation_year'] ?></div>
                            </td>
                            <td class="text-small"><?= e($d['event_title']) ?></td>
                            <td class="fw-bold"><?= e(format_money((float) $d['amount'])) ?></td>
                            <td class="text-small"><?= e(format_date($d['donated_at'])) ?></td>
                            <td class="text-small text-muted"><?= e($d['recorded_by_name'] ?? 'System') ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= e(url($routePrefix . '/' . $d['donation_id'])) ?>" class="btn btn-outline btn-sm">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>
                                    <?php if (is_admin()): ?>
                                        <button type="button" class="btn btn-ghost-danger btn-sm js-delete-donation-btn"
                                                data-action="<?= e(url($routePrefix . '/' . $d['donation_id'] . '/delete')) ?>"
                                                data-ref="<?= e($d['reference_code'] ?? '#' . $d['donation_id']) ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
</div>

<!-- Record Donation Modal -->
<div class="modal-backdrop" id="recordDonationModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3><i class="fa-solid fa-hand-holding-dollar"></i> Record Official Alumni Donation</h3>
            <button type="button" class="modal-close" data-modal-close><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="<?= e(url($routePrefix)) ?>">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Select Alumnus *</label>
                    <select name="alumni_id" class="form-control" required>
                        <option value="">- Choose Alumnus -</option>
                        <?php foreach ($alumniOptions as $ao): ?>
                            <option value="<?= (int) $ao['alumni_id'] ?>">
                                <?= e($ao['full_name']) ?> - Class of <?= (int) $ao['graduation_year'] ?> (<?= e($ao['course']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Select Linked School Event *</label>
                    <select name="event_id" class="form-control" required>
                        <option value="">- Choose Event -</option>
                        <?php foreach ($eventOptions as $eo): ?>
                            <option value="<?= (int) $eo['event_id'] ?>">
                                <?= e($eo['title']) ?> (<?= e(format_date($eo['event_date'])) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Amount (<?= e($appSettings['currency_symbol'] ?? 'RWF') ?>) *</label>
                        <input type="number" step="0.01" min="1" name="amount" class="form-control" placeholder="e.g. 250000.00" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date Received *</label>
                        <input type="date" name="donated_at" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Notes / Purpose / Receipt Reference</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Optional details regarding pledge allocation or physical receipt..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Donation Record</button>
            </div>
        </form>
    </div>
</div>

<?php if (is_admin()): ?>
<!-- Authorized Financial Record Deletion Modal -->
<div class="modal-backdrop" id="deleteDonationModal">
    <div class="modal-dialog" style="max-width:460px;">
        <div class="modal-header" style="background:var(--color-danger);">
            <h3><i class="fa-solid fa-shield-halved"></i> Authorize Financial Deletion</h3>
            <button type="button" class="modal-close" data-modal-close><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" id="deleteDonationForm" action="">
            <?= csrf_field() ?>
            <div class="modal-body">
                <p>You are about to permanently delete donation record <strong id="deleteDonationRef"></strong>. This action will be permanently recorded in the audit log.</p>
                <div class="form-group mb-0">
                    <label class="form-label">Confirm Your Administrator Password *</label>
                    <input type="password" name="admin_password" class="form-control" placeholder="Enter your current password" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i> Authorize &amp; Delete</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
