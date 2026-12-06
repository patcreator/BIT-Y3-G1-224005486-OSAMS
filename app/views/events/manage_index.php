<div class="page-header-row">
    <div>
        <h1>Event Management</h1>
        <p>Create, publish, unpublish, complete, or cancel school and alumni events.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-modal-open="createEventModal">
            <i class="fa-solid fa-calendar-plus"></i> Create Event
        </button>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Events</div>
            <div class="stat-value"><?= (int) ($summary['total_events'] ?? 0) ?></div>
        </div>
        <div class="circle-icon navy"><i class="fa-solid fa-calendar-days"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Upcoming Published</div>
            <div class="stat-value"><?= (int) ($summary['upcoming_events'] ?? 0) ?></div>
        </div>
        <div class="circle-icon blue"><i class="fa-solid fa-calendar-check"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Completed Events</div>
            <div class="stat-value"><?= (int) ($summary['completed_events'] ?? 0) ?></div>
        </div>
        <div class="circle-icon green"><i class="fa-solid fa-flag-checkered"></i></div>
    </div>
</div>

<div class="card">
    <form method="GET" action="<?= e(url($routePrefix)) ?>" class="filter-bar">
        <div class="filter-item" style="flex:2;">
            <label>Search Events</label>
            <input type="text" name="q" class="form-control" placeholder="Title, venue, or description..." value="<?= e($filters['q'] ?? '') ?>">
        </div>
        <div class="filter-item">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="published" <?= (($filters['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option>
                <option value="draft" <?= (($filters['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft (Unpublished)</option>
                <option value="completed" <?= (($filters['status'] ?? '') === 'completed') ? 'selected' : '' ?>>Completed</option>
                <option value="cancelled" <?= (($filters['status'] ?? '') === 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>
        <div class="filter-item">
            <label>Timeframe</label>
            <select name="timeframe" class="form-control">
                <option value="">All Dates</option>
                <option value="upcoming" <?= (($filters['timeframe'] ?? '') === 'upcoming') ? 'selected' : '' ?>>Upcoming</option>
                <option value="past" <?= (($filters['timeframe'] ?? '') === 'past') ? 'selected' : '' ?>>Past</option>
            </select>
        </div>
        <div class="filter-item">
            <label>From Date</label>
            <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from'] ?? '') ?>">
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="<?= e(url($routePrefix)) ?>" class="btn btn-outline">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <?php if (empty($events)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-calendar-xmark"></i>
                <h4>No Events Match Your Filter</h4>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Event Title &amp; Venue</th>
                        <th>Date &amp; Time</th>
                        <th>Donations</th>
                        <th>Status</th>
                        <th>Quick Status / Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $ev): ?>
                        <tr>
                            <td>
                                <strong><?= e($ev['title']) ?></strong>
                                <div class="text-small text-muted"><i class="fa-solid fa-location-dot"></i> <?= e($ev['venue']) ?></div>
                            </td>
                            <td class="text-small"><?= e(format_datetime($ev['event_date'])) ?></td>
                            <td>
                                <strong><?= e(format_money((float) $ev['total_donations'])) ?></strong>
                                <div class="text-small text-muted"><?= (int) $ev['donation_count'] ?> record(s)</div>
                            </td>
                            <td><span class="badge badge-<?= e($ev['status']) ?>"><?= e($ev['status']) ?></span></td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= e(url($routePrefix . '/' . $ev['event_id'])) ?>" class="btn btn-outline btn-sm">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    <?php if ($ev['status'] === 'draft'): ?>
                                        <form method="POST" action="<?= e(url($routePrefix . '/' . $ev['event_id'] . '/status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="published">
                                            <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-bullhorn"></i> Publish</button>
                                        </form>
                                    <?php elseif ($ev['status'] === 'published'): ?>
                                        <form method="POST" action="<?= e(url($routePrefix . '/' . $ev['event_id'] . '/status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="draft">
                                            <button type="submit" class="btn btn-outline btn-sm">Unpublish</button>
                                        </form>
                                        <form method="POST" action="<?= e(url($routePrefix . '/' . $ev['event_id'] . '/status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-outline btn-sm" title="Mark Completed"><i class="fa-solid fa-check-double"></i></button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (is_admin()): ?>
                                        <form method="POST" action="<?= e(url($routePrefix . '/' . $ev['event_id'] . '/delete')) ?>"
                                              data-confirm="Delete event '<?= e($ev['title']) ?>'? Events with financial records cannot be deleted.">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-ghost-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <?php \App\Core\View::partial('layouts/partials_pagination', ['meta' => $meta]); ?>
</div>

<!-- Create Event Modal -->
<div class="modal-backdrop" id="createEventModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3><i class="fa-solid fa-calendar-plus"></i> Create School / Alumni Event</h3>
            <button type="button" class="modal-close" data-modal-close><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="<?= e(url($routePrefix)) ?>">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Event Title *</label>
                    <input type="text" name="title" class="form-control" value="<?= e(old('title')) ?>" required>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Event Date &amp; Time *</label>
                        <input type="datetime-local" name="event_date" class="form-control" value="<?= e(old('event_date')) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Publication Status</label>
                        <select name="status" class="form-control">
                            <option value="published">Published (Visible Immediately)</option>
                            <option value="draft">Draft (Unpublished)</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Venue / Location *</label>
                    <input type="text" name="venue" class="form-control" value="<?= e(old('venue')) ?>" placeholder="e.g. Main School Campus — Innovation Hall" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Full Description *</label>
                    <textarea name="description" class="form-control" rows="4" required><?= e(old('description')) ?></textarea>
                </div>
                <label class="checkbox-row">
                    <input type="checkbox" name="notify_community" value="1" checked>
                    Send internal portal notification to active members if published
                </label>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Create Event</button>
            </div>
        </form>
    </div>
</div>
