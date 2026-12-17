<section class="auth-wrapper">
    <div class="container">
        <div class="auth-card wide">
            <div class="auth-card-header">
                <div class="circle-icon blue" style="margin:0 auto 0.85rem; background:rgba(59,130,246,0.22); color:#FFFFFF;">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <h1>Register as Staff</h1>
                <p>For authorized school staff members - Subject to Administrator verification</p>
            </div>

            <div class="auth-card-body">
                <div class="alert alert-warning">
                    <div class="alert-content">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>
                            <strong>Verification Policy:</strong> Staff registrations create a <em>Pending</em> account. An Administrator will review your department and assign appropriate portal permissions before sign-in is enabled.
                        </div>
                    </div>
                </div>

                <form method="POST" action="<?= e(url('/register/staff')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control"
                                   value="<?= e(old('full_name')) ?>" placeholder="e.g. Jeanette Uwimana" required>
                            <?php if (!empty($errors['full_name'])): ?><span class="field-error"><?= e($errors['full_name']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="username">Username *</label>
                            <input type="text" id="username" name="username" class="form-control"
                                   value="<?= e(old('username')) ?>" placeholder="e.g. j_uwimana" required>
                            <?php if (!empty($errors['username'])): ?><span class="field-error"><?= e($errors['username']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Official Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="<?= e(old('email')) ?>" placeholder="staff.name@school.edu.rw" required>
                            <?php if (!empty($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number *</label>
                            <input type="text" id="phone" name="phone" class="form-control"
                                   value="<?= e(old('phone')) ?>" placeholder="+250 788 000 000" required>
                            <?php if (!empty($errors['phone'])): ?><span class="field-error"><?= e($errors['phone']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="department">Department *</label>
                            <input type="text" id="department" name="department" class="form-control"
                                   value="<?= e(old('department')) ?>" placeholder="e.g. Alumni Relations & Advancement" required>
                            <?php if (!empty($errors['department'])): ?><span class="field-error"><?= e($errors['department']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="position">Position / Title *</label>
                            <input type="text" id="position" name="position" class="form-control"
                                   value="<?= e(old('position')) ?>" placeholder="e.g. Alumni Outreach Coordinator" required>
                            <?php if (!empty($errors['position'])): ?><span class="field-error"><?= e($errors['position']) ?></span><?php endif; ?>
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

                    <button type="submit" class="btn btn-navy btn-lg btn-block">
                        <i class="fa-solid fa-paper-plane"></i> Submit Staff Registration Request
                    </button>
                </form>

                <div style="text-align:center; margin-top:1.25rem;" class="text-small">
                    Already approved? <a href="<?= e(url('/login')) ?>" class="fw-bold">Sign In</a>
                    &nbsp;·&nbsp; Former student? <a href="<?= e(url('/register/alumni')) ?>">Register as Alumni</a>
                </div>
            </div>
        </div>
    </div>
</section>
