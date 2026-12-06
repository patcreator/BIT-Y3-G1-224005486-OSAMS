<section class="page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-user-plus"></i> Create Your Portal Account</h1>
        <p>Select the registration pathway that matches your affiliation with the school.</p>
    </div>
</section>

<section class="public-section">
    <div class="container">
        <div class="dual-reg-grid">
            <div class="reg-option-card">
                <div>
                    <div class="circle-icon blue mb-3"><i class="fa-solid fa-user-graduate"></i></div>
                    <h3>Register as an Alumni</h3>
                    <p class="text-muted">For former students who graduated from the school. Connect with your cohort, browse school events, and view your personal contribution history.</p>
                </div>
                <a href="<?= e(url('/register/alumni')) ?>" class="btn btn-primary btn-lg">
                    <i class="fa-solid fa-user-graduate"></i> Continue to Alumni Signup
                </a>
            </div>

            <div class="reg-option-card">
                <div>
                    <div class="circle-icon navy mb-3"><i class="fa-solid fa-chalkboard-user"></i></div>
                    <h3>Register as Staff</h3>
                    <p class="text-muted">For authorized school staff members. Staff registrations create a pending account requiring administrator approval and permission assignment.</p>
                </div>
                <a href="<?= e(url('/register/staff')) ?>" class="btn btn-navy btn-lg">
                    <i class="fa-solid fa-user-shield"></i> Continue to Staff Signup
                </a>
            </div>
        </div>
    </div>
</section>
