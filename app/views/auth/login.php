<section class="auth-wrapper">
    <div class="container">
        <div class="auth-card">
            <div class="auth-card-header">
                <div class="circle-icon blue" style="margin:0 auto 0.85rem; background:rgba(59,130,246,0.22); color:#FFFFFF;">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </div>
                <h1>Portal Sign In</h1>
                <p>Access your Alumni, Staff, or Administrator Portal</p>
            </div>

            <div class="auth-card-body">
                <?php if (!empty($needsInitialAdmin)): ?>
                    <div class="alert alert-info">
                        <div class="alert-content">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            <div>
                                <strong>First-Time Installation Detected:</strong> No Administrator account exists yet.
                                <a href="<?= e(url('/setup-admin')) ?>" class="fw-bold">Run Initial Administrator Setup</a>.
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= e(url('/login')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label" for="identifier">
                            <i class="fa-solid fa-user"></i> Username or Email Address
                        </label>
                        <input type="text" id="identifier" name="identifier" class="form-control"
                               value="<?= e(old('identifier')) ?>" placeholder="Enter your username or email" required autofocus>
                        <?php if (!empty($errors['identifier'])): ?>
                            <span class="field-error"><?= e($errors['identifier']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <label class="form-label" for="password"><i class="fa-solid fa-lock"></i> Password</label>
                            <a href="<?= e(url('/forgot-password')) ?>" class="text-small">Forgot Password?</a>
                        </div>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Enter your password" required>
                        <?php if (!empty($errors['password'])): ?>
                            <span class="field-error"><?= e($errors['password']) ?></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign In Securely
                    </button>
                </form>

                <hr style="border:none; border-top:1px solid var(--color-border); margin:1.5rem 0;">

                <div style="text-align:center;" class="text-small">
                    <p class="text-muted mb-3">Don't have a registered account yet?</p>
                    <div style="display:flex; gap:0.6rem; justify-content:center; flex-wrap:wrap;">
                        <a href="<?= e(url('/register/alumni')) ?>" class="btn btn-outline btn-sm">
                            <i class="fa-solid fa-user-graduate"></i> Register as Alumni
                        </a>
                        <a href="<?= e(url('/register/staff')) ?>" class="btn btn-outline btn-sm">
                            <i class="fa-solid fa-chalkboard-user"></i> Register as Staff
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
