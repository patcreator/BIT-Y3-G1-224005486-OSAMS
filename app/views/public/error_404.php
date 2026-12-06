<section class="public-section">
    <div class="container">
        <div class="card" style="max-width:580px; margin:0 auto;">
            <div class="empty-state">
                <i class="fa-solid fa-compass" style="color:var(--color-accent-blue);"></i>
                <h2 style="margin-bottom:0.5rem;">404 — Page Not Found</h2>
                <p>The page or resource you requested does not exist or may have been moved.</p>
                <div style="margin-top:1.5rem; display:flex; justify-content:center; gap:0.75rem;">
                    <a href="<?= e(url('/')) ?>" class="btn btn-primary"><i class="fa-solid fa-house"></i> Return Home</a>
                    <a href="<?= e(url('/events')) ?>" class="btn btn-outline"><i class="fa-solid fa-calendar-days"></i> Browse Events</a>
                </div>
            </div>
        </div>
    </div>
</section>
