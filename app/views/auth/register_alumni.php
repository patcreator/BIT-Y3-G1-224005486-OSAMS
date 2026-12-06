<section class="auth-wrapper">
    <div class="container">
        <div class="auth-card wide">
            <div class="auth-card-header">
                <div class="circle-icon blue" style="margin:0 auto 0.85rem; background:rgba(59,130,246,0.22); color:#FFFFFF;">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <h1>Register as an Alumni</h1>
                <p>For former students who graduated from <?= e($appSettings['school_name'] ?? 'our school') ?></p>
            </div>

            <div class="auth-card-body">
                <form method="POST" action="<?= e(url('/register/alumni')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control"
                                   value="<?= e(old('full_name')) ?>" placeholder="e.g. Aline Mukamana" required>
                            <?php if (!empty($errors['full_name'])): ?><span class="field-error"><?= e($errors['full_name']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="username">Username *</label>
                            <input type="text" id="username" name="username" class="form-control"
                                   value="<?= e(old('username')) ?>" placeholder="e.g. aline_m" required>
                            <?php if (!empty($errors['username'])): ?><span class="field-error"><?= e($errors['username']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="<?= e(old('email')) ?>" placeholder="name@example.com" required>
                            <?php if (!empty($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number *</label>
                            <input type="text" id="phone" name="phone" class="form-control"
                                   value="<?= e(old('phone')) ?>" placeholder="+250 788 000 000" required>
                            <?php if (!empty($errors['phone'])): ?><span class="field-error"><?= e($errors['phone']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="graduation_year">Graduation Year *</label>
                            <input type="number" id="graduation_year" name="graduation_year" class="form-control"
                                   min="1950" max="<?= (int) date('Y') + 1 ?>" value="<?= e(old('graduation_year', date('Y') - 2)) ?>" required>
                            <?php if (!empty($errors['graduation_year'])): ?><span class="field-error"><?= e($errors['graduation_year']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="course">Course / Program *</label>
                            <input type="text" id="course" name="course" class="form-control"
                                   value="<?= e(old('course')) ?>" placeholder="e.g. Computer Science & Software Engineering" required>
                            <?php if (!empty($errors['course'])): ?><span class="field-error"><?= e($errors['course']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password">Password *</label>
                            <input type="password" id="password" name="password" class="form-control"
                                   placeholder="Min. 8 chars with letters & numbers" required>
                            <?php if (!empty($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm Password *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                                   placeholder="Re-enter password" required>
                            <?php if (!empty($errors['password_confirmation'])): ?><span class="field-error"><?= e($errors['password_confirmation']) ?></span><?php endif; ?>
                        </div>
                    </div>

                    <p class="form-hint mb-4">
                        <i class="fa-solid fa-circle-check" style="color:var(--color-accent-blue);"></i>
                        If the school administration already pre-registered an alumni record with your email address, your new account will automatically link to your existing alumni history without creating duplicates.
                    </p>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fa-solid fa-user-check"></i> Complete Alumni Registration
                    </button>
                </form>

                <div style="text-align:center; margin-top:1.25rem;" class="text-small">
                    Already registered? <a href="<?= e(url('/login')) ?>" class="fw-bold">Sign In</a>
                    &nbsp;·&nbsp; Staff member? <a href="<?= e(url('/register/staff')) ?>">Register as Staff</a>
                </div>
            </div>
        </div>
    </div>
</section>
