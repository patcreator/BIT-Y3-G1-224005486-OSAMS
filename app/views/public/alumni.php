<section class="page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-user-graduate"></i> Public Alumni Directory</h1>
        <p>Displaying verified alumni profiles approved for public visibility (private contact details are protected).</p>
    </div>
</section>

<section class="public-section">
    <div class="container">
        <div class="card">
            <form method="GET" action="<?= e(url('/alumni')) ?>" class="filter-bar">
                <div class="filter-item" style="flex:2;">
                    <label for="q">Search Name, Program, or Organization</label>
                    <input type="text" id="q" name="q" class="form-control" placeholder="e.g. Aline, Computer Science..." value="<?= e($filters['q'] ?? '') ?>">
                </div>
                <div class="filter-item">
                    <label for="graduation_year">Graduation Year</label>
                    <select id="graduation_year" name="graduation_year" class="form-control">
                        <option value="">All Years</option>
                        <?php foreach ($graduationYears as $yr): ?>
                            <option value="<?= (int) $yr ?>" <?= ((string) ($filters['graduation_year'] ?? '') === (string) $yr) ? 'selected' : '' ?>>
                                Class of <?= (int) $yr ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-item">
                    <label for="course">Course / Program</label>
                    <select id="course" name="course" class="form-control">
                        <option value="">All Programs</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= e($c) ?>" <?= (($filters['course'] ?? '') === $c) ? 'selected' : '' ?>><?= e($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display:flex; gap:0.5rem;">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
                    <a href="<?= e(url('/alumni')) ?>" class="btn btn-outline">Reset</a>
                </div>
            </form>

            <div class="card-body">
                <?php if (empty($alumniList)): ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-users-slash"></i>
                        <h4>No Matching Public Alumni Profiles Found</h4>
                        <p>Try broadening your search criteria or graduation cohort filter.</p>
                    </div>
                <?php else: ?>
                    <div class="cards-grid">
                        <?php foreach ($alumniList as $al): ?>
                            <div class="item-card">
                                <div>
                                    <div style="display:flex; align-items:center; gap:0.85rem; margin-bottom:0.9rem;">
                                        <div class="circle-icon blue" style="width:48px; height:48px;">
                                            <i class="fa-solid fa-user-graduate"></i>
                                        </div>
                                        <div>
                                            <h3 class="mb-0" style="font-size:1.05rem;"><?= e($al['full_name']) ?></h3>
                                            <span class="badge badge-navy">Class of <?= (int) $al['graduation_year'] ?></span>
                                        </div>
                                    </div>
                                    <div class="text-small fw-bold mb-2">
                                        <i class="fa-solid fa-book-open" style="color:var(--color-accent-blue);"></i> <?= e($al['course']) ?>
                                    </div>
                                    <?php if (!empty($al['job_title']) || !empty($al['current_organization'])): ?>
                                        <div class="text-small text-muted mb-2">
                                            <i class="fa-solid fa-briefcase"></i>
                                            <?= e(trim(($al['job_title'] ?? '') . (!empty($al['current_organization']) ? ' at ' . $al['current_organization'] : ''))) ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($al['bio'])): ?>
                                        <p class="text-small text-muted mb-0" style="margin-top:0.55rem;">
                                            <?= e(mb_strimwidth((string) $al['bio'], 0, 160, '...')) ?>
                                        </p>
                                    <?php endif; ?>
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
