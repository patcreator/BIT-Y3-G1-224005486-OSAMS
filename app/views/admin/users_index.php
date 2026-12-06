<div class="page-header-row">
    <div>
        <h1>User Accounts Management</h1>
        <p>Manage registered accounts, roles, approval states, account suspensions, and secure password reset links.</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="createUserModal">
        <i class="fa-solid fa-user-plus"></i> Create User Account
    </button>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div><div class="stat-label">Total Accounts</div><div class="stat-value"><?= (int) $summary['total_users'] ?></div></div>
        <div class="circle-icon navy"><i class="fa-solid fa-users"></i></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Active</div><div class="stat-value"><?= (int) $summary['active_accounts'] ?></div></div>
        <div class="circle-icon green"><i class="fa-solid fa-user-check"></i></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Pending Approval</div><div class="stat-value"><?= (int) $summary['pending_accounts'] ?></div></div>
        <div class="circle-icon amber"><i class="fa-solid fa-user-clock"></i></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Suspended</div><div class="stat-value"><?= (int) $summary['suspended_accounts'] ?></div></div>
        <div class="circle-icon red"><i class="fa-solid fa-user-lock"></i></div>
    </div>
</div>

<div class="card">
    <form method="GET" action="<?= e(url('/admin/users')) ?>" class="filter-bar">
        <div class="filter-item" style="flex:2;">
            <label>Search Users</label>
            <input type="text" name="q" class="form-control" placeholder="Full name, username, email, or phone..." value="<?= e($filters['q'] ?? '') ?>">
        </div>
        <div class="filter-item">
            <label>Account Role</label>
            <select name="role" class="form-control">
                <option value="">All Roles</option>
                <option value="admin" <?= (($filters['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Administrator</option>
                <option value="staff" <?= (($filters['role'] ?? '') === 'staff') ? 'selected' : '' ?>>Staff</option>
                <option value="alumni" <?= (($filters['role'] ?? '') === 'alumni') ? 'selected' : '' ?>>Alumni</option>
            </select>
        </div>
        <div class="filter-item">
            <label>Account Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="active" <?= (($filters['status'] ?? '') === 'active') ? 'selected' : '' ?>>Active</option>
                <option value="pending" <?= (($filters['status'] ?? '') === 'pending') ? 'selected' : '' ?>>Pending</option>
                <option value="suspended" <?= (($filters['status'] ?? '') === 'suspended') ? 'selected' : '' ?>>Suspended</option>
                <option value="rejected" <?= (($filters['status'] ?? '') === 'rejected') ? 'selected' : '' ?>>Rejected</option>
            </select>
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="<?= e(url('/admin/users')) ?>" class="btn btn-outline">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User &amp; Contact</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Last Login</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>#<?= (int) $u['user_id'] ?></td>
                        <td>
                            <strong><?= e($u['full_name']) ?></strong>
                            <div class="text-small text-muted">@<?= e($u['username']) ?> · <?= e($u['email']) ?></div>
                        </td>
                        <td><span class="badge badge-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
                        <td><span class="badge badge-<?= e($u['status']) ?>"><?= e($u['status']) ?></span></td>
                        <td class="text-small"><?= e(format_date($u['created_at'])) ?></td>
                        <td class="text-small text-muted"><?= e(format_datetime($u['last_login_at'])) ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?= e(url('/admin/users/' . $u['user_id'])) ?>" class="btn btn-outline btn-sm">
                                    <i class="fa-solid fa-user-gear"></i> Manage
                                </a>
                                <?php if ((int) $u['user_id'] !== (int) $authUser['user_id']): ?>
                                    <?php if ($u['status'] === 'pending'): ?>
                                        <form method="POST" action="<?= e(url('/admin/users/' . $u['user_id'] . '/status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="active">
                                            <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i> Approve</button>
                                        </form>
                                    <?php elseif ($u['status'] === 'active'): ?>
                                        <form method="POST" action="<?= e(url('/admin/users/' . $u['user_id'] . '/status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="suspended">
                                            <button type="submit" class="btn btn-outline btn-sm" title="Suspend"><i class="fa-solid fa-ban"></i></button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="<?= e(url('/admin/users/' . $u['user_id'] . '/status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="active">
                                            <button type="submit" class="btn btn-success btn-sm" title="Activate"><i class="fa-solid fa-check"></i> Activate</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
</div>

<!-- Create User Modal -->
<div class="modal-backdrop" id="createUserModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3><i class="fa-solid fa-user-plus"></i> Create Registered Account</h3>
            <button type="button" class="modal-close" data-modal-close><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="<?= e(url('/admin/users')) ?>">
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
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select name="role" id="userRoleSelect" class="form-control">
                            <option value="alumni">Alumni</option>
                            <option value="staff">Staff</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="pending">Pending</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Initial Password *</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 8 chars with letters & numbers" required>
                    </div>
                    <div class="form-group full-width" id="createAdminConfirmGroup" style="display:none;">
                        <label class="form-label" style="color:var(--color-danger);">Confirm Your Administrator Password to Grant Admin Role *</label>
                        <input type="password" name="admin_confirm_password" class="form-control" placeholder="Current Administrator password">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Create Account</button>
            </div>
        </form>
    </div>
</div>
