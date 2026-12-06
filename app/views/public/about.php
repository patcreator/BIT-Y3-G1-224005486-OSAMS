<?php $schoolName = $appSettings['school_name'] ?? 'Univerisity of RWANDA'; ?>
<section class="page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-building-columns"></i> About the Online School Alumni Management System</h1>
        <p>Institutional platform uniting alumni, faculty coordinators, and school leadership.</p>
    </div>
</section>

<section class="public-section">
    <div class="container">
        <div class="grid-2">
            <div class="card">
                <div class="card-body">
                    <h3><i class="fa-solid fa-bullseye" style="color:var(--color-accent-blue);"></i> Our Mission &amp; Vision</h3>
                    <p>
                        The <strong><?= e($appSettings['system_name'] ?? 'Online School Alumni Management System') ?></strong> provides <?= e($schoolName) ?> with a unified digital record of its graduating classes, career mentorship initiatives, school events, and institutional philanthropy.
                    </p>
                    <p class="mb-0">
                        Built with role-based security, audit logging, and strict privacy controls, the system empowers graduates to maintain lifelong engagement while giving administrators complete operational oversight.
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3><i class="fa-solid fa-layer-group" style="color:var(--color-accent-blue);"></i> Three Tailored Experiences</h3>
                    <ul style="padding-left:1.2rem; margin:0; color:var(--color-text-primary);">
                        <li class="mb-3"><strong>Public Website:</strong> Open directory of publicly permitted alumni profiles, upcoming published events, and dual signup pathways.</li>
                        <li class="mb-3"><strong>Registered User Portal:</strong> Shared workspace for Alumni and approved Staff with configurable departmental permissions.</li>
                        <li><strong>Administrator Portal:</strong> Comprehensive management console for records, approvals, donations, audit logs, and analytics.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Registered Alumni Records</div>
                    <div class="stat-value"><?= number_format((int) ($stats['alumni'] ?? 0)) ?></div>
                    <div class="stat-meta">Verified graduate profiles</div>
                </div>
                <div class="circle-icon blue"><i class="fa-solid fa-user-graduate"></i></div>
            </div>
            <div class="stat-card">
                <div>
                    <div class="stat-label">School Events</div>
                    <div class="stat-value"><?= number_format((int) ($stats['events'] ?? 0)) ?></div>
                    <div class="stat-meta">Convocations, summits &amp; reunions</div>
                </div>
                <div class="circle-icon navy"><i class="fa-solid fa-calendar-days"></i></div>
            </div>
            <div class="stat-card">
                <div>
                    <div class="stat-label">Recorded Contributions</div>
                    <div class="stat-value"><?= number_format((int) ($stats['donations'] ?? 0)) ?></div>
                    <div class="stat-meta">Transparent development support</div>
                </div>
                <div class="circle-icon green"><i class="fa-solid fa-hand-holding-heart"></i></div>
            </div>
        </div>
    </div>
</section>
