<div class="page-header-row">
    <div>
        <h1><?= e($staff['full_name']) ?></h1>
        <p>Staff ID #<?= (int) $staff['staff_id'] ?> · <?= e($staff['position']) ?> (<?= e($staff['department']) ?>)</p>
    </div>
    <div style="display:flex; gap:0.6rem;">
        <?php if ($staff['status'] === 'pending'): ?>
            <form method="POST" action="<?= e(url('/admin/staff/' . $staff['staff_id'] . '/approve')) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-success"><i class="fa-solid fa-check"></i> Approve Registration</button>
            </form>
        <?php endif; ?>
        <a href="<?= e(url('/admin/staff')) ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Staff List</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fa-solid fa-sliders" style="color:var(--color-accent-blue);"></i> Staff Assignment &amp; Granular Module Permissions</h3>
        <span class="badge badge-<?= e($staff['status']) ?>"><?= e($staff['status']) ?></span>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= e(url('/admin/staff/' . $staff['staff_id'] . '/update')) ?>">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" value="<?= e($staff['full_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control" value="<?= e($staff['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Department *</label>
                    <input type="text" name="department" class="form-control" value="<?= e($staff['department']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Position *</label>
                    <input type="text" name="position" class="form-control" value="<?= e($staff['position']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="<?= e($staff['phone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Account &amp; Staff Status</label>
                    <select name="status" class="form-control">
                        <option value="active" <?= $staff['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="pending" <?= $staff['status'] === 'pending' ? 'selected' : '' ?>>Pending Approval</option>
                        <option value="suspended" <?= $staff['status'] === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                        <option value="rejected" <?= $staff['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>
            </div>

            <div class="form-group mt-4">
                <label class="form-label"><i class="fa-solid fa-key"></i> Assigned Staff Portal Permissions</label>
                <p class="form-hint mb-3">Staff members never automatically receive Administrator privileges. Select only the modules this staff member is authorized to manage.</p>
                <div style="background:var(--color-surface-subtle); padding:1.1rem; border-radius:var(--radius-sm); border:1px solid var(--color-border); display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:0.75rem;">
                    <?php foreach ($availablePerms as $pKey => $pDesc): ?>
                        <label class="checkbox-row">
                            <input type="checkbox" name="permissions[]" value="<?= e($pKey) ?>"
                                <?= in_array($pKey, $assignedPerms, true) ? 'checked' : '' ?>>
                            <span><strong><?= e($pDesc) ?></strong></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Staff Details &amp; Permissions</button>
        </form>
    </div>
</div>
