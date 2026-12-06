<section class="page-banner">
    <div class="container">
        <a href="<?= e(url('/events')) ?>" style="color:#93C5FD; font-size:0.88rem; display:inline-block; margin-bottom:0.65rem;">
            <i class="fa-solid fa-arrow-left"></i> Back to Events
        </a>
        <h1><?= e($event['title']) ?></h1>
        <p><i class="fa-solid fa-location-dot"></i> <?= e($event['venue']) ?> &nbsp;·&nbsp; <i class="fa-regular fa-clock"></i> <?= e(format_datetime($event['event_date'])) ?></p>
    </div>
</section>

<section class="public-section">
    <div class="container">
        <div class="grid-2" style="grid-template-columns: 1.6fr 0.9fr;">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-align-left" style="color:var(--color-accent-blue);"></i> Event Overview</h3>
                    <span class="badge badge-<?= e($event['status']) ?>"><?= e($event['status']) ?></span>
                </div>
                <div class="card-body">
                    <div style="white-space:pre-line; line-height:1.75;"><?= e($event['description']) ?></div>
                </div>
            </div>

            <div>
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-circle-info" style="color:var(--color-accent-blue);"></i> Event Logistics</h3>
                    </div>
                    <div class="card-body">
                        <p><strong><i class="fa-regular fa-calendar"></i> Date &amp; Time:</strong><br><?= e(format_datetime($event['event_date'], 'l, F j, Y \a\t H:i')) ?></p>
                        <p><strong><i class="fa-solid fa-location-dot"></i> Venue:</strong><br><?= e($event['venue']) ?></p>
                        <p class="mb-0"><strong><i class="fa-solid fa-hand-holding-heart"></i> Recorded Contributions:</strong><br>
                            <?= (int) ($event['donation_count'] ?? 0) ?> contribution(s) · <?= e(format_money((float) ($event['total_donations'] ?? 0))) ?>
                        </p>
                    </div>
                </div>

                <?php if (empty($authUser)): ?>
                    <div class="card">
                        <div class="card-body">
                            <h4>Are You an Alumnus?</h4>
                            <p class="text-small text-muted">Sign in to your Alumni Portal to receive event updates and view your contribution records.</p>
                            <a href="<?= e(url('/login')) ?>" class="btn btn-primary btn-block"><i class="fa-solid fa-right-to-bracket"></i> Sign In to Portal</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
