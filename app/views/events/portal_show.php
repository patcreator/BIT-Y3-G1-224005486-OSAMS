<div class="page-header-row">
    <div>
        <h1><?= e($event['title']) ?></h1>
        <p><i class="fa-solid fa-location-dot"></i> <?= e($event['venue']) ?> &nbsp;·&nbsp; <?= e(format_datetime($event['event_date'], 'l, F j, Y \a\t H:i')) ?></p>
    </div>
    <a href="<?= e(url('/portal/events')) ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> All Events</a>
</div>

<div class="grid-2" style="grid-template-columns: 1.6fr 0.9fr;">
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-align-left" style="color:var(--color-accent-blue);"></i> Event Details</h3>
            <span class="badge badge-<?= e($event['status']) ?>"><?= e($event['status']) ?></span>
        </div>
        <div class="card-body">
            <div style="white-space:pre-line; line-height:1.75;"><?= e($event['description']) ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-circle-info" style="color:var(--color-accent-blue);"></i> Schedule &amp; Impact</h3>
        </div>
        <div class="card-body">
            <p><strong>Date &amp; Time:</strong><br><?= e(format_datetime($event['event_date'], 'F j, Y · H:i')) ?></p>
            <p><strong>Venue:</strong><br><?= e($event['venue']) ?></p>
            <p class="mb-0"><strong>Recorded Alumni Support:</strong><br>
                <?= (int) ($event['donation_count'] ?? 0) ?> contribution(s) · <?= e(format_money((float) ($event['total_donations'] ?? 0))) ?>
            </p>
        </div>
    </div>
</div>
