<div class="page-header-row">
    <div>
        <h1>Staff Management</h1>
        <p>Approve pending staff registrations, manage departments &amp; positions, and assign granular module permissions.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-modal-open="createStaffModal">
            <i class="fa-solid fa-user-plus"></i> Add Staff Member
        </button>
    </div>
</div>

<div class="card">
    <form method="GET" action="<?= e(url('/admin/staff')) ?>" class="filter-bar">
        <div class="filter-item" style="flex:2;">
            <label>Search Staff</label>
            <input type="text" name="q" class="form-control" placeholder="Name, email, username, department, or position..." value="<?= e($filters['q'] ?? '') ?>">
        </div>
        <div class="filter-item">
            <label>Department</label>
            <select name="department" class="form-control">
                <option value="">All Departments</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?= e($dept) ?>" <?= (($filters['department'] ?? '') === $dept) ? 'selected' : '' ?>><?= e($dept) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-item">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="pending" <?= (($filters['status'] ?? '') === 'pending') ? 'selected' : '' ?>>Pending Approval</option>
                <option value="active" <?= (($filters['status'] ?? '') === 'active') ? 'selected' : '' ?>>Active</option>
                <option value="suspended" <?= (($filters['status'] ?? '') === 'suspended') ? 'selected' : '' ?>>Suspended</option>
                <option value="rejected" <?= (($filters['status'] ?? '') === 'rejected') ? 'selected' : '' ?>>Rejected</option>
            </select>
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="<?= e(url('/admin/staff')) ?>" class="btn btn-outline">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <?php if (empty($staffList)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-user-tie"></i>
                <h4>No Staff Members Match Your Criteria</h4>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Staff Member</th>
                        <th>Department &amp; Position</th>
                        <th>Granted Permissions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staffList as $s):
                        $perms = !empty($s['permission_list']) ? explode(',', (string) $s['permission_list']) : [];
                    ?>
                        <tr>
                            <td>
                                <strong><?= e($s['full_name']) ?></strong>
                                <div class="text-small text-muted">
                                    <?= !empty($s['username']) ? '@' . e($s['username']) . ' · ' : '' ?><?= e($s['email']) ?>
                                </div>
                            </td>
                            <td>
                                <strong><?= e($s['department']) ?></strong>
                                <div class="text-small text-muted"><?= e($s['position']) ?></div>
                            </td>
                            <td>
                                <?php if (empty($perms)): ?>
                                    <span class="text-small text-muted">Standard portal view only</span>
                                <?php else: ?>
                                    <div style="display:flex; flex-wrap:wrap; gap:0.3rem;">
                                        <?php foreach ($perms as $pk): ?>
                                            <span class="badge badge-info"><?= e(str_replace('_', ' ', $pk)) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-<?= e($s['status']) ?>"><?= e($s['status']) ?></span></td>
                            <td>
                                <div class="table-actions">
                                    <?php if ($s['status'] === 'pending'): ?>
                                        <form method="POST" action="<?= e(url('/admin/staff/' . $s['staff_id'] . '/approve')) ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i> Approve</button>
                                        </form>
                                        <form method="POST" action="<?= e(url('/admin/staff/' . $s['staff_id'] . '/reject')) ?>" data-confirm="Reject this staff registration?">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-ghost-danger btn-sm"><i class="fa-solid fa-xmark"></i> Reject</button>
                                        </form>
                                    <?php endif; ?>

                                    <a href="<?= e(url('/admin/staff/' . $s['staff_id'])) ?>" class="btn btn-outline btn-sm">
                                        <i class="fa-solid fa-sliders"></i> Permissions &amp; Edit
                                    </a>

                                    <?php if ($s['status'] !== 'pending'): ?>
                                        <form method="POST" action="<?= e(url('/admin/staff/' . $s['staff_id'] . '/toggle-status')) ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline btn-sm" title="Toggle Active/Suspended">
                                                <i class="fa-solid <?= $s['status'] === 'active' ? 'fa-ban' : 'fa-check' ?>"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <form method="POST" action="<?= e(url('/admin/staff/' . $s['staff_id'] . '/delete')) ?>"
                                          data-confirm="Delete staff record for <?= e($s['full_name']) ?>?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-ghost-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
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

<!-- Create Staff Modal -->
<div class="modal-backdrop" id="createStaffModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3><i class="fa-solid fa-user-tie"></i> Create Staff Member &amp; Permissions</h3>
            <button type="button" class="modal-close" data-modal-close><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="<?= e(url('/admin/staff')) ?>">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Department *</label>
                        <input type="text" name="department" class="form-control" placeholder="e.g. Alumni Relations" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Position *</label>
                        <input type="text" name="position" class="form-control" placeholder="e.g. Coordinator" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Initial Password *</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 8 chars with letters & numbers" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Initial Status</label>
                        <select name="status" class="form-control">
                            <option value="active">Active (Approved)</option>
                            <option value="pending">Pending Approval</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mt-2">
                    <label class="form-label">Configurable Staff Permissions</label>
                    <div style="background:var(--color-surface-subtle); padding:0.9rem; border-radius:var(--radius-sm); border:1px solid var(--color-border); display:flex; flex-direction:column; gap:0.55rem;">
                        <?php foreach ($availablePerms as $pKey => $pDesc): ?>
                            <label class="checkbox-row">
                                <input type="checkbox" name="permissions[]" value="<?= e($pKey) ?>">
                                <span><?= e($pDesc) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Create Staff Account</button>
            </div>
        </form>
    </div>
</div>
