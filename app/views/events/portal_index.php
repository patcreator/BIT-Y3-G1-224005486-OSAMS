<div class="page-header-row">
    <div>
        <h1>School Events</h1>
        <p>Browse upcoming published gatherings, career mentorship summits, and completed reunions.</p>
    </div>
</div>

<div class="card">
    <form method="GET" action="<?= e(url('/portal/events')) ?>" class="filter-bar">
        <div class="filter-item" style="flex:2;">
            <label>Search Events</label>
            <input type="text" name="q" class="form-control" placeholder="Title, venue, or description..." value="<?= e($filters['q'] ?? '') ?>">
        </div>
        <div class="filter-item">
            <label>Timeframe</label>
            <select name="timeframe" class="form-control">
                <option value="all" <?= (($filters['timeframe'] ?? 'all') === 'all') ? 'selected' : '' ?>>All Events</option>
                <option value="upcoming" <?= (($filters['timeframe'] ?? '') === 'upcoming') ? 'selected' : '' ?>>Upcoming Only</option>
                <option value="past" <?= (($filters['timeframe'] ?? '') === 'past') ? 'selected' : '' ?>>Past &amp; Completed</option>
            </select>
        </div>
        <div class="filter-item">
            <label>From Date</label>
            <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from'] ?? '') ?>">
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="<?= e(url('/portal/events')) ?>" class="btn btn-outline">Reset</a>
        </div>
    </form>

    <div class="card-body">
        <?php if (empty($events)): ?>
            <div class="empty-state">
                <i class="fa-regular fa-calendar-xmark"></i>
                <h4>No Published Events Found</h4>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($events as $ev): ?>
                    <div class="item-card">
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
                                <span class="badge badge-<?= e($ev['status']) ?>"><?= e($ev['status']) ?></span>
                                <span class="text-small fw-bold"><i class="fa-regular fa-calendar"></i> <?= e(format_datetime($ev['event_date'])) ?></span>
                            </div>
                            <h3 style="font-size:1.08rem;"><?= e($ev['title']) ?></h3>
                            <p class="text-small text-muted mb-2"><i class="fa-solid fa-location-dot" style="color:var(--color-accent-blue);"></i> <?= e($ev['venue']) ?></p>
                            <p class="text-small text-muted"><?= e(mb_strimwidth((string) $ev['description'], 0, 150, '...')) ?></p>
                        </div>
                        <div class="mt-2">
                            <a href="<?= e(url('/portal/events/' . $ev['event_id'])) ?>" class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-circle-info"></i> View Event Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
</div>
