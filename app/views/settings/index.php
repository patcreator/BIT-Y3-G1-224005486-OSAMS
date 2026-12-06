<div class="page-header-row">
    <div>
        <h1>System Settings &amp; Operational Diagnostics</h1>
        <p>Configure school branding, contact information, public registration policies, theme accent, and inspect MySQL operational health.</p>
    </div>
</div>

<div class="grid-2" style="grid-template-columns: 1.35fr 1fr;">
    <!-- System Configuration Form -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-sliders" style="color:var(--color-accent-blue);"></i> Application &amp; Policy Settings</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= e(url('/admin/settings')) ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">School / Institution Name *</label>
                        <input type="text" name="school_name" class="form-control" value="<?= e($settings['school_name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">System Name *</label>
                        <input type="text" name="system_name" class="form-control" value="<?= e($settings['system_name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Welcome Hero Tagline</label>
                        <input type="text" name="system_tagline" class="form-control" value="<?= e($settings['system_tagline'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Logo Emblem Initials (Fallback)</label>
                        <input type="text" name="logo_text" maxlength="4" class="form-control" value="<?= e($settings['logo_text'] ?? 'SP') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Custom Logo Image URL (Optional)</label>
                        <input type="text" name="logo_url" class="form-control" value="<?= e($settings['logo_url'] ?? '') ?>" placeholder="https://... or /assets/images/logo.png">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Currency Code</label>
                        <input type="text" name="currency_symbol" maxlength="8" class="form-control" value="<?= e($settings['currency_symbol'] ?? 'RWF') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Theme Accent Color</label>
                        <input type="color" name="theme_accent_blue" class="form-control" style="height:42px; padding:4px;" value="<?= e($settings['theme_accent_blue'] ?? '#3B82F6') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Official Contact Email *</label>
                        <input type="email" name="contact_email" class="form-control" value="<?= e($settings['contact_email'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Official Contact Phone *</label>
                        <input type="text" name="contact_phone" class="form-control" value="<?= e($settings['contact_phone'] ?? '') ?>" required>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Campus Address</label>
                        <input type="text" name="contact_address" class="form-control" value="<?= e($settings['contact_address'] ?? '') ?>">
                    </div>
                </div>

                <div style="background:var(--color-surface-subtle); padding:1rem; border-radius:var(--radius-sm); border:1px solid var(--color-border); margin-bottom:1.25rem;">
                    <strong class="text-small" style="display:block; margin-bottom:0.65rem; text-transform:uppercase;">Public Registration Policies</strong>
                    <div style="display:flex; flex-direction:column; gap:0.55rem;">
                        <label class="checkbox-row">
                            <input type="checkbox" name="allow_alumni_registration" value="1" <?= (($settings['allow_alumni_registration'] ?? '1') === '1') ? 'checked' : '' ?>>
                            Allow Public Alumni Self-Registration
                        </label>
                        <label class="checkbox-row">
                            <input type="checkbox" name="alumni_auto_approve" value="1" <?= (($settings['alumni_auto_approve'] ?? '1') === '1') ? 'checked' : '' ?>>
                            Activate Alumni Accounts Immediately Upon Registration (Uncheck to require Admin approval)
                        </label>
                        <label class="checkbox-row">
                            <input type="checkbox" name="allow_staff_registration" value="1" <?= (($settings['allow_staff_registration'] ?? '1') === '1') ? 'checked' : '' ?>>
                            Allow Public Staff Registration Requests (Always held as Pending for Admin approval)
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save System Settings</button>
            </form>
        </div>
    </div>

    <!-- Database & Runtime Operational Information -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3><i class="fa-solid fa-database" style="color:var(--color-accent-blue);"></i> Database &amp; Server Diagnostics</h3>
            </div>
            <div class="card-body">
                <table class="data-table">
                    <tr><th>Database Name</th><td><code><?= e($dbInfo['db_name']) ?></code></td></tr>
                    <tr><th>MySQL / Engine Version</th><td><?= e($dbInfo['db_version']) ?></td></tr>
                    <tr><th>PHP Runtime</th><td>PHP <?= e($dbInfo['php_version']) ?> (PDO <?= e($dbInfo['pdo_driver']) ?>)</td></tr>
                    <tr><th>Total Footprint</th><td><?= e((string) $dbInfo['total_size_kb']) ?> KB</td></tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fa-solid fa-table-list" style="color:var(--color-accent-blue);"></i> InnoDB Schema Tables</h3>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>Table</th><th>Engine</th><th>Est. Rows</th><th>Size</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dbInfo['tables'] as $tbl): ?>
                            <tr>
                                <td><code><?= e($tbl['name']) ?></code></td>
                                <td class="text-small"><?= e($tbl['engine']) ?></td>
                                <td><?= (int) $tbl['rows'] ?></td>
                                <td class="text-small text-muted"><?= e((string) $tbl['size_kb']) ?> KB</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
