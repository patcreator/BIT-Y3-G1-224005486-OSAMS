<section class="auth-wrapper">
    <div class="container">
        <div class="auth-card">
            <div class="auth-card-header">
                <h1>Set New Password</h1>
                <p>Account: <strong><?= e($resetUser['full_name'] ?? '') ?></strong> (@<?= e($resetUser['username'] ?? '') ?>)</p>
            </div>

            <div class="auth-card-body">
                <form method="POST" action="<?= e(url('/reset-password')) ?>" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= e($token) ?>">

                    <div class="form-group">
                        <label class="form-label" for="password">New Password *</label>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Min. 8 chars with letters & numbers" required>
                        <?php if (!empty($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm New Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                               placeholder="Re-enter new password" required>
                        <?php if (!empty($errors['password_confirmation'])): ?><span class="field-error"><?= e($errors['password_confirmation']) ?></span><?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fa-solid fa-check-double"></i> Save New Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
