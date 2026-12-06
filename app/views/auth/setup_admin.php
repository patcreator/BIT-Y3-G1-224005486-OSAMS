<section class="auth-wrapper">
    <div class="container">
        <div class="auth-card wide">
            <div class="auth-card-header">
                <div class="circle-icon blue" style="margin:0 auto 0.85rem; background:rgba(59,130,246,0.22); color:#FFFFFF;">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h1>Initial Administrator Setup</h1>
                <p>One-time secure bootstrap for creating the primary System Administrator account</p>
            </div>

            <div class="auth-card-body">
                <form method="POST" action="<?= e(url('/setup-admin')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label" for="setup_key">Environment Setup Authorization Key (INITIAL_SETUP_KEY) *</label>
                        <input type="password" id="setup_key" name="setup_key" class="form-control" placeholder="Enter INITIAL_SETUP_KEY from .env" required>
                        <?php if (!empty($errors['setup_key'])): ?><span class="field-error"><?= e($errors['setup_key']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="full_name">Administrator Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" value="<?= e(old('full_name', 'Nshimiyimana Patrick')) ?>" required>
                            <?php if (!empty($errors['full_name'])): ?><span class="field-error"><?= e($errors['full_name']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="username">Username *</label>
                            <input type="text" id="username" name="username" class="form-control" value="<?= e(old('username', 'patrick_admin')) ?>" required>
                            <?php if (!empty($errors['username'])): ?><span class="field-error"><?= e($errors['username']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= e(old('email')) ?>" required>
                            <?php if (!empty($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="<?= e(old('phone')) ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password">Strong Password *</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                            <?php if (!empty($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm Password *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                            <?php if (!empty($errors['password_confirmation'])): ?><span class="field-error"><?= e($errors['password_confirmation']) ?></span><?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fa-solid fa-shield-check"></i> Initialize Primary Administrator
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
