<div class="page-header-row">
    <div>
        <h1>My Profile</h1>
        <p>View your account credentials and update your personal &amp; contact details.</p>
    </div>
    <a href="<?= e(url($user['role'] === 'admin' ? '/admin/change-password' : '/portal/change-password')) ?>" class="btn btn-outline">
        <i class="fa-solid fa-key"></i> Change Password
    </a>
</div>

<div class="grid-2" style="grid-template-columns: 1.45fr 1fr;">
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-user-pen" style="color:var(--color-accent-blue);"></i> Update Profile Details</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= e(url($formAction)) ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-control" value="<?= e($user['username']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>">
                    </div>

                    <?php if ($user['role'] === 'alumni'): ?>
                        <div class="form-group">
                            <label class="form-label">Graduation Year *</label>
                            <input type="number" name="graduation_year" class="form-control"
                                   value="<?= e($alumniProfile['graduation_year'] ?? date('Y')) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Course / Program *</label>
                            <input type="text" name="course" class="form-control"
                                   value="<?= e($alumniProfile['course'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Current Organization</label>
                            <input type="text" name="current_organization" class="form-control"
                                   value="<?= e($alumniProfile['current_organization'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Job Title</label>
                            <input type="text" name="job_title" class="form-control"
                                   value="<?= e($alumniProfile['job_title'] ?? '') ?>">
                        </div>
                        <div class="form-group full-width">
                            <label class="form-label">Professional Bio</label>
                            <textarea name="bio" class="form-control" rows="3"><?= e($alumniProfile['bio'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label class="checkbox-row">
                                <input type="checkbox" name="is_public" value="1"
                                    <?= ((int) ($alumniProfile['is_public'] ?? 1) === 1) ? 'checked' : '' ?>>
                                Permit my name, graduation cohort, course, and bio to appear in the Public Alumni Directory
                            </label>
                        </div>
                    <?php elseif ($user['role'] === 'staff' && !empty($staffProfile)): ?>
                        <div class="form-group">
                            <label class="form-label">Department *</label>
                            <input type="text" name="department" class="form-control" value="<?= e($staffProfile['department']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Position *</label>
                            <input type="text" name="position" class="form-control" value="<?= e($staffProfile['position']) ?>" required>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Profile</button>
            </form>
        </div>
    </div>

    <!-- Account Information Summary -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-shield-check" style="color:var(--color-accent-blue);"></i> Account Information</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <tr><th>Account ID</th><td>#<?= (int) $user['user_id'] ?></td></tr>
                <tr><th>Role</th><td><span class="badge badge-<?= e($user['role']) ?>"><?= e($user['role']) ?></span></td></tr>
                <tr><th>Status</th><td><span class="badge badge-<?= e($user['status']) ?>"><?= e($user['status']) ?></span></td></tr>
                <tr><th>Member Since</th><td><?= e(format_date($user['created_at'])) ?></td></tr>
                <tr><th>Last Sign-In</th><td><?= e(format_datetime($user['last_login_at'])) ?></td></tr>
            </table>
        </div>
    </div>
</div>
