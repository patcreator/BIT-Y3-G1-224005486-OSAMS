<div class="page-header-row">
    <div>
        <h1>Edit Donation - <?= e($donation['reference_code'] ?: '#' . $donation['donation_id']) ?></h1>
        <p>Recorded by <?= e($donation['recorded_by_name'] ?? 'System') ?> on <?= e(format_datetime($donation['created_at'])) ?></p>
    </div>
    <a href="<?= e(url($routePrefix)) ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Donations</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= e(url($routePrefix . '/' . $donation['donation_id'] . '/update')) ?>">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Alumnus *</label>
                    <select name="alumni_id" class="form-control" required>
                        <?php foreach ($alumniOptions as $ao): ?>
                            <option value="<?= (int) $ao['alumni_id'] ?>" <?= (int) $donation['alumni_id'] === (int) $ao['alumni_id'] ? 'selected' : '' ?>>
                                <?= e($ao['full_name']) ?> (Class of <?= (int) $ao['graduation_year'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">School Event *</label>
                    <select name="event_id" class="form-control" required>
                        <?php foreach ($eventOptions as $eo): ?>
                            <option value="<?= (int) $eo['event_id'] ?>" <?= (int) $donation['event_id'] === (int) $eo['event_id'] ? 'selected' : '' ?>>
                                <?= e($eo['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Amount (<?= e($appSettings['currency_symbol'] ?? 'RWF') ?>) *</label>
                    <input type="number" step="0.01" min="1" name="amount" class="form-control" value="<?= e($donation['amount']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Donation Date *</label>
                    <input type="date" name="donated_at" class="form-control" value="<?= e($donation['donated_at']) ?>" required>
                </div>
                <div class="form-group full-width">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3"><?= e($donation['notes'] ?? '') ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Donation Changes</button>
        </form>
    </div>
</div>
