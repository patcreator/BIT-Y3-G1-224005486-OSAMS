<?php
$schoolName = $appSettings['school_name'] ?? 'Univerisity of RWANDA';
$tagline = $appSettings['system_tagline'] ?? 'Connecting Generations of Excellence, Leadership, and Community Impact';
$allowAlumniReg = ($appSettings['allow_alumni_registration'] ?? '1') === '1';
$allowStaffReg = ($appSettings['allow_staff_registration'] ?? '1') === '1';
?>
<!-- Hero Section -->
<section class="hero-section">
    <div class="container hero-grid">
        <div>
            <div class="hero-badge">
                <i class="fa-solid fa-award"></i> Official School Alumni &amp; Advancement Platform
            </div>
            <h1 class="hero-title">Strengthening Lifelong Bonds Across Every Graduating Cohort</h1>
            <p class="hero-lead">
                <?= e($tagline) ?>. Stay connected with classmates, participate in career mentorship summits, track school events, and review verified institutional contributions.
            </p>
            <div class="hero-cta-group">
                <a href="<?= e(url('/register/alumni')) ?>" class="btn btn-primary btn-lg">
                    <i class="fa-solid fa-user-graduate"></i> Register as Alumni
                </a>
                <a href="<?= e(url('/events')) ?>" class="btn btn-outline-light btn-lg">
                    <i class="fa-solid fa-calendar-days"></i> Upcoming Events
                </a>
                <a href="<?= e(url('/login')) ?>" class="btn btn-outline-light btn-lg">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In
                </a>
            </div>
        </div>

        <div class="hero-stats-panel">
            <div class="hero-stat-box">
                <div class="stat-num"><?= number_format((int) ($publicStats['total_alumni'] ?? 0)) ?></div>
                <div class="stat-lbl"><i class="fa-solid fa-user-graduate"></i> Verified Alumni Records</div>
            </div>
            <div class="hero-stat-box">
                <div class="stat-num"><?= number_format((int) ($publicStats['upcoming_events'] ?? 0)) ?></div>
                <div class="stat-lbl"><i class="fa-solid fa-calendar-check"></i> Upcoming School Events</div>
            </div>
            <div class="hero-stat-box">
                <div class="stat-num"><?= number_format((int) ($publicStats['active_staff'] ?? 0)) ?></div>
                <div class="stat-lbl"><i class="fa-solid fa-user-tie"></i> Advancement Staff</div>
            </div>
            <div class="hero-stat-box">
                <div class="stat-num" style="font-size:1.3rem;"><?= e(format_money((float) ($publicStats['total_donated'] ?? 0))) ?></div>
                <div class="stat-lbl"><i class="fa-solid fa-hand-holding-heart"></i> Recorded Alumni Support</div>
            </div>
        </div>
    </div>
</section>

<!-- Two Prominent Registration Cards -->
<section class="registration-cards-section">
    <div class="container">
        <div class="dual-reg-grid">
            <!-- Card 1: Alumni Registration -->
            <div class="reg-option-card">
                <div>
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem;">
                        <div class="circle-icon blue">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <span class="badge badge-info">Former Students &amp; Graduates</span>
                    </div>
                    <h3>Alumni Registration</h3>
                    <p class="text-muted">
                        Graduated from <?= e($schoolName) ?>? Create your alumni portal account to maintain your professional directory profile, receive reunion invitations, and access your personal contribution history.
                    </p>
                </div>
                <div class="mt-2">
                    <?php if ($allowAlumniReg): ?>
                        <a href="<?= e(url('/register/alumni')) ?>" class="btn btn-primary">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i> Register as an Alumni
                        </a>
                    <?php else: ?>
                        <span class="badge badge-warning"><i class="fa-solid fa-lock"></i> Registration Currently Closed</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Card 2: Staff Registration -->
            <div class="reg-option-card">
                <div>
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem;">
                        <div class="circle-icon navy">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <span class="badge badge-warning">Requires Admin Approval</span>
                    </div>
                    <h3>Staff Registration</h3>
                    <p class="text-muted">
                        Authorized school staff and faculty coordinators can request portal access to collaborate on alumni outreach, school events, donation recording, and departmental reporting once approved by the Administrator.
                    </p>
                </div>
                <div class="mt-2">
                    <?php if ($allowStaffReg): ?>
                        <a href="<?= e(url('/register/staff')) ?>" class="btn btn-navy">
                            <i class="fa-solid fa-user-shield"></i> Register as Staff
                        </a>
                    <?php else: ?>
                        <span class="badge badge-warning"><i class="fa-solid fa-lock"></i> Registration Currently Closed</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Public Events -->
<section class="public-section" style="padding-top:1.5rem;">
    <div class="container">
        <div class="section-heading">
            <div>
                <h2><i class="fa-solid fa-calendar-days" style="color:var(--color-accent-blue);"></i> Upcoming School &amp; Alumni Events</h2>
                <p>Reunions, career mentorship forums, and institutional gatherings open to our alumni network.</p>
            </div>
            <a href="<?= e(url('/events')) ?>" class="btn btn-outline">
                View All Events <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <?php if (empty($upcomingEvents)): ?>
            <div class="card"><div class="empty-state">
                <i class="fa-solid fa-calendar-xmark"></i>
                <h4>No Upcoming Published Events</h4>
                <p>Check back soon for new school and alumni gatherings.</p>
            </div></div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($upcomingEvents as $ev): ?>
                    <div class="item-card">
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.85rem;">
                                <span class="badge badge-published"><i class="fa-solid fa-calendar"></i> <?= e(format_date($ev['event_date'])) ?></span>
                                <span class="text-small text-muted"><i class="fa-regular fa-clock"></i> <?= e(format_datetime($ev['event_date'], 'H:i')) ?></span>
                            </div>
                            <h3 style="font-size:1.12rem;"><?= e($ev['title']) ?></h3>
                            <p class="text-small text-muted mb-3">
                                <i class="fa-solid fa-location-dot" style="color:var(--color-accent-blue);"></i> <?= e($ev['venue']) ?>
                            </p>
                            <p class="text-muted" style="font-size:0.9rem;">
                                <?= e(mb_strimwidth((string) $ev['description'], 0, 145, '...')) ?>
                            </p>
                        </div>
                        <div class="mt-2">
                            <a href="<?= e(url('/events/' . $ev['event_id'])) ?>" class="btn btn-outline btn-sm">
                                <i class="fa-solid fa-circle-info"></i> Event Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Featured Public Alumni Directory -->
<section class="public-section" style="background:var(--color-surface); border-top:1px solid var(--color-border);">
    <div class="container">
        <div class="section-heading">
            <div>
                <h2><i class="fa-solid fa-users" style="color:var(--color-accent-blue);"></i> Featured Alumni Community</h2>
                <p>Publicly shared profiles from verified graduates making an impact across industries.</p>
            </div>
            <a href="<?= e(url('/alumni')) ?>" class="btn btn-outline">
                Explore Directory <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <?php if (empty($featuredAlumni)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-user-graduate"></i>
                <h4>No Public Alumni Profiles Listed Yet</h4>
            </div>
        <?php else: ?>
            <div class="stats-grid">
                <?php foreach ($featuredAlumni as $al): ?>
                    <div class="item-card">
                        <div>
                            <div style="display:flex; align-items:center; gap:0.85rem; margin-bottom:0.85rem;">
                                <div class="circle-icon blue" style="width:46px; height:46px; font-size:1.1rem;">
                                    <i class="fa-solid fa-user-graduate"></i>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="font-size:1rem;"><?= e($al['full_name']) ?></h4>
                                    <span class="badge badge-navy">Class of <?= (int) $al['graduation_year'] ?></span>
                                </div>
                            </div>
                            <p class="text-small fw-bold mb-0"><?= e($al['course']) ?></p>
                            <?php if (!empty($al['job_title']) || !empty($al['current_organization'])): ?>
                                <p class="text-small text-muted mt-2 mb-0">
                                    <i class="fa-solid fa-briefcase"></i>
                                    <?= e(trim(($al['job_title'] ?? '') . (!empty($al['current_organization']) ? ' · ' . $al['current_organization'] : ''))) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
