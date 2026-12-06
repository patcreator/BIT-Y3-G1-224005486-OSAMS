<?php
$schoolName = $appSettings['school_name'] ?? 'Univerisity of RWANDA';
$contactEmail = $appSettings['contact_email'] ?? 'alumni.office@schoolalumni.edu.rw';
$contactPhone = $appSettings['contact_phone'] ?? '+250 788 304 510';
$contactAddress = $appSettings['contact_address'] ?? 'KN 5 Rd, Kacyiru, Kigali, Rwanda';
?>
<section class="page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-envelope-open-text"></i> Contact the Alumni Relations Office</h1>
        <p>Reach out regarding cohort verification, staff access approvals, school events, or official donation records.</p>
    </div>
</section>

<section class="public-section">
    <div class="container">
        <div class="grid-3">
            <div class="card">
                <div class="card-body">
                    <div class="circle-icon blue mb-3"><i class="fa-solid fa-location-dot"></i></div>
                    <h3>Campus Office</h3>
                    <p class="text-muted mb-0"><?= e($schoolName) ?><br><?= e($contactAddress) ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="circle-icon navy mb-3"><i class="fa-solid fa-phone-volume"></i></div>
                    <h3>Telephone &amp; Desk</h3>
                    <p class="text-muted mb-0"><?= e($contactPhone) ?><br>Monday – Friday · 08:00 – 17:00 CAT</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="circle-icon green mb-3"><i class="fa-solid fa-at"></i></div>
                    <h3>Official Email</h3>
                    <p class="text-muted mb-0"><?= e($contactEmail) ?><br>Advancement &amp; Alumni Support</p>
                </div>
            </div>
        </div>
    </div>
</section>
