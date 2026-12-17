<div class="page-header-row">
    <div>
        <h1><?= e($alumni['full_name']) ?></h1>
        <p>Alumni Record #<?= (int) $alumni['alumni_id'] ?> · Class of <?= (int) $alumni['graduation_year'] ?> · <?= e($alumni['course']) ?></p>
    </div>
    <div>
        <a href="<?= e(url($routePrefix)) ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Alumni List</a>
    </div>
</div>

<div class="grid-2" style="grid-template-columns: 1.45fr 1fr;">
    <!-- Edit Alumni Form -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-user-pen" style="color:var(--color-accent-blue);"></i> Edit Alumni Information</h3>
            <span class="badge badge-<?= e($alumni['record_status']) ?>"><?= e($alumni['record_status']) ?></span>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= e(url($routePrefix . '/' . $alumni['alumni_id'] . '/update')) ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" value="<?= e($alumni['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Graduation Year *</label>
                        <input type="number" name="graduation_year" class="form-control" value="<?= (int) $alumni['graduation_year'] ?>" required>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Course / Program *</label>
                        <input type="text" name="course" class="form-control" value="<?= e($alumni['course']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" value="<?= e($alumni['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= e($alumni['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Current Organization</label>
                        <input type="text" name="current_organization" class="form-control" value="<?= e($alumni['current_organization'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Job Title</label>
                        <input type="text" name="job_title" class="form-control" value="<?= e($alumni['job_title'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Record Status</label>
                        <select name="record_status" class="form-control">
                            <option value="active" <?= $alumni['record_status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="suspended" <?= $alumni['record_status'] === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                        </select>
                    </div>
                    <div class="form-group" style="display:flex; align-items:flex-end;">
                        <label class="checkbox-row">
                            <input type="checkbox" name="is_public" value="1" <?= (int) $alumni['is_public'] === 1 ? 'checked' : '' ?>>
                            Visible in Public Directory
                        </label>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Biography / Profile Summary</label>
                        <textarea name="bio" class="form-control" rows="3"><?= e($alumni['bio'] ?? '') ?></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Account Linking & Donation Summary -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3><i class="fa-solid fa-link" style="color:var(--color-accent-blue);"></i> Portal User Account Link</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($alumni['user_id'])): ?>
                    <p class="mb-3">
                        Linked to user <strong>@<?= e($alumni['linked_username']) ?></strong>
                        (<span class="badge badge-<?= e($alumni['account_status']) ?>"><?= e($alumni['account_status']) ?></span>)
                    </p>
                <?php else: ?>
                    <p class="text-small text-muted">This alumni record is currently not linked to a portal user account.</p>
                <?php endif; ?>

                <form method="POST" action="<?= e(url($routePrefix . '/' . $alumni['alumni_id'] . '/link')) ?>">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label">Assign / Change Linked Alumni User</label>
                        <select name="user_id" class="form-control">
                            <option value="">- Unlink Account -</option>
                            <?php if (!empty($alumni['user_id'])): ?>
                                <option value="<?= (int) $alumni['user_id'] ?>" selected>
                                    Current: @<?= e($alumni['linked_username']) ?>
                                </option>
                            <?php endif; ?>
                            <?php foreach ($unlinkedUsers as $u): ?>
                                <option value="<?= (int) $u['user_id'] ?>">
                                    <?= e($u['full_name']) ?> (@<?= e($u['username']) ?> · <?= e($u['email']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-navy btn-sm"><i class="fa-solid fa-link"></i> Update Account Link</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fa-solid fa-hand-holding-heart" style="color:var(--color-accent-blue);"></i> Contribution History</h3>
                <span class="badge badge-success"><?= e(format_money((float) $alumni['total_donated'])) ?></span>
            </div>
            <div class="table-responsive">
                <?php if (empty($donations)): ?>
                    <div class="empty-state" style="padding:1.5rem;"><p class="mb-0">No donations recorded for this alumnus.</p></div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr><th>Ref</th><th>Event</th><th>Amount</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $d): ?>
                                <tr>
                                    <td><code><?= e($d['reference_code'] ?? '#' . $d['donation_id']) ?></code></td>
                                    <td class="text-small"><?= e($d['event_title']) ?></td>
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
</div>
