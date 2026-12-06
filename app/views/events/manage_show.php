<div class="page-header-row">
    <div>
        <h1>Edit Event — <?= e($event['title']) ?></h1>
        <p>Event ID #<?= (int) $event['event_id'] ?> · Created <?= e(format_date($event['created_at'])) ?></p>
    </div>
    <a href="<?= e(url($routePrefix)) ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Events</a>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fa-solid fa-pen-to-square" style="color:var(--color-accent-blue);"></i> Update Event Details</h3>
        <span class="badge badge-<?= e($event['status']) ?>"><?= e($event['status']) ?></span>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= e(url($routePrefix . '/' . $event['event_id'] . '/update')) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label">Event Title *</label>
                <input type="text" name="title" class="form-control" value="<?= e($event['title']) ?>" required>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Event Date &amp; Time *</label>
                    <input type="datetime-local" name="event_date" class="form-control"
                           value="<?= e(date('Y-m-d\TH:i', strtotime($event['event_date']))) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="published" <?= $event['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= $event['status'] === 'draft' ? 'selected' : '' ?>>Draft (Unpublished)</option>
                        <option value="completed" <?= $event['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= $event['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Venue *</label>
                <input type="text" name="venue" class="form-control" value="<?= e($event['venue']) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control" rows="5" required><?= e($event['description']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Event Changes</button>
        </form>
    </div>
</div>
