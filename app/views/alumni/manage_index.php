<div class="page-header-row">
    <div>
        <h1>Alumni Management</h1>
        <p>Create, search, filter, link user accounts, and manage graduate records across all cohorts.</p>
    </div>
    <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
        <a href="<?= e(url($routePrefix . '/export?' . http_build_query($filters))) ?>" class="btn btn-outline">
            <i class="fa-solid fa-file-csv"></i> Export CSV
        </a>
        <button type="button" class="btn btn-primary" data-modal-open="createAlumniModal">
            <i class="fa-solid fa-user-plus"></i> Add Alumni Record
        </button>
    </div>
</div>

<div class="card">
    <form method="GET" action="<?= e(url($routePrefix)) ?>" class="filter-bar">
        <div class="filter-item" style="flex:2;">
            <label>Search Alumni</label>
            <input type="text" name="q" class="form-control" placeholder="Name, email, phone, username, or program..." value="<?= e($filters['q'] ?? '') ?>">
        </div>
        <div class="filter-item">
            <label>Graduation Year</label>
            <select name="graduation_year" class="form-control">
                <option value="">All Years</option>
                <?php foreach ($graduationYears as $yr): ?>
                    <option value="<?= (int) $yr ?>" <?= ((string) ($filters['graduation_year'] ?? '') === (string) $yr) ? 'selected' : '' ?>><?= (int) $yr ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-item">
            <label>Course / Program</label>
            <select name="course" class="form-control">
                <option value="">All Courses</option>
                <?php foreach ($courses as $c): ?>
                    <option value="<?= e($c) ?>" <?= (($filters['course'] ?? '') === $c) ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-item">
            <label>Account / Link Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="active" <?= (($filters['status'] ?? '') === 'active') ? 'selected' : '' ?>>Active</option>
                <option value="suspended" <?= (($filters['status'] ?? '') === 'suspended') ? 'selected' : '' ?>>Suspended</option>
                <option value="linked" <?= (($filters['status'] ?? '') === 'linked') ? 'selected' : '' ?>>Linked to User Account</option>
                <option value="unlinked" <?= (($filters['status'] ?? '') === 'unlinked') ? 'selected' : '' ?>>Unlinked Record</option>
            </select>
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="<?= e(url($routePrefix)) ?>" class="btn btn-outline">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <?php if (empty($alumniList)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-user-graduate"></i>
                <h4>No Alumni Records Found</h4>
                <p>Adjust your search filters or add a new alumni record.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name &amp; Contact</th>
                        <th>Cohort &amp; Course</th>
                        <th>Portal Account</th>
                        <th>Donations</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumniList as $a):
                        $effectiveStatus = $a['user_account_status'] ?? $a['record_status'];
                    ?>
                        <tr>
                            <td>#<?= (int) $a['alumni_id'] ?></td>
                            <td>
                                <strong><?= e($a['full_name']) ?></strong>
                                <div class="text-small text-muted"><?= e($a['email']) ?> <?= !empty($a['phone']) ? ' · ' . e($a['phone']) : '' ?></div>
                            </td>
                            <td>
                                <span class="badge badge-navy">Class of <?= (int) $a['graduation_year'] ?></span>
                                <div class="text-small mt-2"><?= e($a['course']) ?></div>
                            </td>
                            <td>
                                <?php if (!empty($a['user_id'])): ?>
                                    <span class="badge badge-info"><i class="fa-solid fa-link"></i> @<?= e($a['linked_username']) ?></span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Unlinked Record</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= e(format_money((float) $a['total_donated'])) ?></strong>
                                <div class="text-small text-muted"><?= (int) $a['donation_count'] ?> record(s)</div>
                            </td>
                            <td>
                                <span class="badge badge-<?= e($effectiveStatus) ?>"><?= e($effectiveStatus) ?></span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= e(url($routePrefix . '/' . $a['alumni_id'])) ?>" class="btn btn-outline btn-sm" title="View & Edit">
                                        <i class="fa-solid fa-pen-to-square"></i> Manage
                                    </a>
                                    <form method="POST" action="<?= e(url($routePrefix . '/' . $a['alumni_id'] . '/toggle-status')) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline btn-sm" title="Activate / Suspend">
                                            <i class="fa-solid <?= $effectiveStatus === 'active' ? 'fa-ban' : 'fa-check' ?>"></i>
                                        </button>
                                    </form>
                                    <?php if (is_admin()): ?>
                                        <form method="POST" action="<?= e(url($routePrefix . '/' . $a['alumni_id'] . '/delete')) ?>"
                                              data-confirm="Delete alumni record for <?= e($a['full_name']) ?>? Records with donations are protected.">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-ghost-danger btn-sm" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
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

<!-- Create Alumni Modal -->
<div class="modal-backdrop" id="createAlumniModal">
    <div class="modal-dialog" style="overflow:auto !important;">
        <div class="modal-header">
            <h3><i class="fa-solid fa-user-graduate"></i> Create Alumni Record</h3>
            <button type="button" class="modal-close" data-modal-close><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="<?= e(url($routePrefix)) ?>">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" value="<?= e(old('full_name')) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Graduation Year *</label>
                        <input type="number" name="graduation_year" class="form-control" min="1950" max="<?= (int) date('Y') + 1 ?>" value="<?= e(old('graduation_year', date('Y') - 1)) ?>" required>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Course / Program *</label>
                        <input type="text" name="course" class="form-control" value="<?= e(old('course')) ?>" placeholder="e.g. Information Systems & Data Analytics" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" value="<?= e(old('email')) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= e(old('phone')) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Current Organization</label>
                        <input type="text" name="current_organization" class="form-control" value="<?= e(old('current_organization')) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Job Title</label>
                        <input type="text" name="job_title" class="form-control" value="<?= e(old('job_title')) ?>">
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Link to Registered Alumni User Account (Optional)</label>
                        <select name="user_id" class="form-control">
                            <option value="">- Leave Unlinked (Alumni has not signed up yet) -</option>
                            <?php foreach ($unlinkedAlumniUsers as $uu): ?>
                                <option value="<?= (int) $uu['user_id'] ?>">
                                    <?= e($uu['full_name']) ?> (@<?= e($uu['username']) ?> · <?= e($uu['email']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Short Biography / Notes</label>
                        <textarea name="bio" class="form-control" rows="3"><?= e(old('bio')) ?></textarea>
                    </div>
                    <div class="form-group full-width">
                        <label class="checkbox-row">
                            <input type="checkbox" name="is_public" value="1" checked>
                            Display approved summary on the Public Alumni Directory
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Alumni Record</button>
            </div>
        </form>
    </div>
</div>
