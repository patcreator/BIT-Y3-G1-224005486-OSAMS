<div class="page-header-row">
    <div>
        <h1>Change Account Password</h1>
        <p>For your security, you must verify your current password before setting a new password.</p>
    </div>
</div>

<div class="card" style="max-width:580px;">
    <div class="card-header">
        <h3><i class="fa-solid fa-lock" style="color:var(--color-accent-blue);"></i> Update Password</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= e(url($formAction)) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label">Current Password *</label>
                <input type="password" name="current_password" class="form-control" placeholder="Enter your current password" required>
                <?php if (!empty($errors['current_password'])): ?><span class="field-error"><?= e($errors['current_password']) ?></span><?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label">New Password *</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 8 chars with letters & numbers" required>
                <?php if (!empty($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm New Password *</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter new password" required>
                <?php if (!empty($errors['password_confirmation'])): ?><span class="field-error"><?= e($errors['password_confirmation']) ?></span><?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-key"></i> Update Password</button>
        </form>
    </div>
</div>
