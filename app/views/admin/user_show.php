<div class="page-header-row">
    <div>
        <h1><?= e($targetUser['full_name']) ?> (@<?= e($targetUser['username']) ?>)</h1>
        <p>User ID #<?= (int) $targetUser['user_id'] ?> · Created <?= e(format_datetime($targetUser['created_at'])) ?> · Last Login: <?= e(format_datetime($targetUser['last_login_at'])) ?></p>
    </div>
    <a href="<?= e(url('/admin/users')) ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> All Users</a>
</div>

<?php if (!empty($generatedResetLink)): ?>
<div class="alert alert-info" style="flex-direction:column; gap:0.55rem;">
    <div>
        <i class="fa-solid fa-key"></i>
        <strong>Single-Use Password Reset Link Generated for @<?= e($generatedResetLink['username']) ?></strong>
        (Expires in <?= e($generatedResetLink['expires']) ?>):
    </div>
    <input type="text" id="adminResetUrlInput" class="form-control text-small" value="<?= e($generatedResetLink['url']) ?>" readonly>
    <div>
        <button type="button" class="btn btn-primary btn-sm js-copy-text" data-copy-target="#adminResetUrlInput">
            <i class="fa-regular fa-copy"></i> Copy Secure Recovery Link
        </button>
    </div>
</div>
<?php endif; ?>

<div class="grid-2" style="grid-template-columns: 1.45fr 1fr;">
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-user-pen" style="color:var(--color-accent-blue);"></i> Account Details &amp; Authorized Role Controls</h3>
            <span class="badge badge-<?= e($targetUser['status']) ?>"><?= e($targetUser['status']) ?></span>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= e(url('/admin/users/' . $targetUser['user_id'] . '/update')) ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" value="<?= e($targetUser['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-control" value="<?= e($targetUser['username']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" value="<?= e($targetUser['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= e($targetUser['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Role *</label>
                        <select name="role" id="userRoleSelect" data-original-role="<?= e($targetUser['role']) ?>" class="form-control">
                            <option value="alumni" <?= $targetUser['role'] === 'alumni' ? 'selected' : '' ?>>Alumni</option>
                            <option value="staff" <?= $targetUser['role'] === 'staff' ? 'selected' : '' ?>>Staff</option>
                            <option value="admin" <?= $targetUser['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Status *</label>
                        <select name="status" class="form-control">
                            <option value="active" <?= $targetUser['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="pending" <?= $targetUser['status'] === 'pending' ? 'selected' : '' ?>>Pending Approval</option>
                            <option value="suspended" <?= $targetUser['status'] === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                            <option value="rejected" <?= $targetUser['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>

                    <div class="form-group full-width" id="roleConfirmGroup" style="display:none;">
                        <label class="form-label" style="color:var(--color-danger);">
                            <i class="fa-solid fa-shield-halved"></i> Confirm Your Administrator Password to Authorize Role Change *
                        </label>
                        <input type="password" name="admin_confirm_password" class="form-control" placeholder="Enter your current password">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Account Changes</button>
            </form>
        </div>
    </div>

    <div>
        <!-- Secure Password Reset Initiation -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fa-solid fa-key" style="color:var(--color-accent-blue);"></i> Secure Password Reset</h3>
            </div>
            <div class="card-body">
                <p class="text-small text-muted">
                    Existing passwords are protected with one-way bcrypt hashing and are never viewable. You can issue a secure, time-limited single-use recovery token for this user.
                </p>
                <form method="POST" action="<?= e(url('/admin/users/' . $targetUser['user_id'] . '/reset-password')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-navy btn-block">
                        <i class="fa-solid fa-envelope-circle-check"></i> Generate Secure Password Reset Token
                    </button>
                </form>
            </div>
        </div>

        <!-- Linked Entity Card -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fa-solid fa-id-card-clip" style="color:var(--color-accent-blue);"></i> Linked Profile Record</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($alumniProfile)): ?>
                    <p class="mb-2"><strong>Alumni Profile #<?= (int) $alumniProfile['alumni_id'] ?></strong></p>
                    <p class="text-small text-muted">Class of <?= (int) $alumniProfile['graduation_year'] ?> · <?= e($alumniProfile['course']) ?></p>
                    <a href="<?= e(url('/admin/alumni/' . $alumniProfile['alumni_id'])) ?>" class="btn btn-outline btn-sm">Open Alumni Record &rarr;</a>
                <?php elseif (!empty($staffProfile)): ?>
                    <p class="mb-2"><strong>Staff Profile #<?= (int) $staffProfile['staff_id'] ?></strong></p>
                    <p class="text-small text-muted"><?= e($staffProfile['position']) ?> · <?= e($staffProfile['department']) ?></p>
                    <a href="<?= e(url('/admin/staff/' . $staffProfile['staff_id'])) ?>" class="btn btn-outline btn-sm">Open Staff &amp; Permissions &rarr;</a>
                <?php else: ?>
                    <p class="text-small text-muted mb-0">No separate Alumni or Staff profile linked to this account.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
