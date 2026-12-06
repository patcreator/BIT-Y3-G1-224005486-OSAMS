<section class="auth-wrapper">
    <div class="container">
        <div class="auth-card">
            <div class="auth-card-header">
                <div class="circle-icon blue" style="margin:0 auto 0.85rem; background:rgba(59,130,246,0.22); color:#FFFFFF;">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h1>Account Password Recovery</h1>
                <p>Generate a secure, time-limited single-use password reset token</p>
            </div>

            <div class="auth-card-body">
                <?php if (!empty($resetLinkPreview)): ?>
                    <div class="alert alert-info" style="flex-direction:column; gap:0.5rem;">
                        <div><i class="fa-solid fa-envelope-circle-check"></i> <strong>Secure Reset Link Generated (Valid 60 Minutes):</strong></div>
                        <input type="text" id="generatedResetUrl" class="form-control text-small" value="<?= e($resetLinkPreview) ?>" readonly>
                        <div style="display:flex; gap:0.5rem;">
                            <a href="<?= e($resetLinkPreview) ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-arrow-up-right-from-square"></i> Open Reset Page</a>
                            <button type="button" class="btn btn-outline btn-sm js-copy-text" data-copy-target="#generatedResetUrl">
                                <i class="fa-regular fa-copy"></i> Copy Link
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= e(url('/forgot-password')) ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label" for="email">Registered Email Address</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?= e(old('email')) ?>" placeholder="Enter your registered email" required>
                        <?php if (!empty($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fa-solid fa-paper-plane"></i> Request Reset Token
                    </button>
                </form>

                <div style="text-align:center; margin-top:1.25rem;" class="text-small">
                    <a href="<?= e(url('/login')) ?>"><i class="fa-solid fa-arrow-left"></i> Return to Sign In</a>
                </div>
            </div>
        </div>
    </div>
</section>
