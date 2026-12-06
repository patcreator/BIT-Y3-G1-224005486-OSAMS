<section class="page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-calendar-days"></i> School &amp; Alumni Events</h1>
        <p>Browse upcoming convocations, mentorship summits, reunions, and completed community gatherings.</p>
    </div>
</section>

<section class="public-section">
    <div class="container">
        <div class="card">
            <form method="GET" action="<?= e(url('/events')) ?>" class="filter-bar">
                <div class="filter-item" style="flex:2;">
                    <label for="q">Search Events</label>
                    <input type="text" id="q" name="q" class="form-control" placeholder="Search title, venue, or description..." value="<?= e($filters['q'] ?? '') ?>">
                </div>
                <div class="filter-item">
                    <label for="timeframe">Schedule</label>
                    <select id="timeframe" name="timeframe" class="form-control">
                        <option value="upcoming" <?= (($filters['timeframe'] ?? '') === 'upcoming') ? 'selected' : '' ?>>Upcoming Events</option>
                        <option value="past" <?= (($filters['timeframe'] ?? '') === 'past') ? 'selected' : '' ?>>Past &amp; Completed</option>
                        <option value="all" <?= (($filters['timeframe'] ?? '') === '') ? 'selected' : '' ?>>All Published Events</option>
                    </select>
                </div>
                <div class="filter-item">
                    <label for="date_from">From Date</label>
                    <input type="date" id="date_from" name="date_from" class="form-control" value="<?= e($filters['date_from'] ?? '') ?>">
                </div>
                <div style="display:flex; gap:0.5rem;">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Apply</button>
                    <a href="<?= e(url('/events?timeframe=all')) ?>" class="btn btn-outline">Show All</a>
                </div>
            </form>

            <div class="card-body">
                <?php if (empty($events)): ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-calendar-xmark"></i>
                        <h4>No Events Match Your Filter</h4>
                        <p>Try switching Schedule to "All Published Events" to see past and upcoming gatherings.</p>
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
                                    <h3 style="font-size:1.12rem;"><?= e($ev['title']) ?></h3>
                                    <p class="text-small text-muted mb-3">
                                        <i class="fa-solid fa-location-dot" style="color:var(--color-accent-blue);"></i> <?= e($ev['venue']) ?>
                                    </p>
                                    <p class="text-muted text-small">
                                        <?= e(mb_strimwidth((string) $ev['description'], 0, 175, '...')) ?>
                                    </p>
                                </div>
                                <div class="mt-2">
                                    <a href="<?= e(url('/events/' . $ev['event_id'])) ?>" class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-eye"></i> View Full Details
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
        </div>
    </div>
</section>
