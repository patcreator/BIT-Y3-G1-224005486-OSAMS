<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Notice - Online School Alumni Management System</title>
    <link rel="stylesheet" href="<?= e(asset('css/fontawesome.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body style="display:flex; align-items:center; justify-content:center; min-height:100vh; padding:2rem;">
    <div class="card" style="max-width:540px; width:100%; margin:0;">
        <div class="empty-state">
            <i class="fa-solid fa-triangle-exclamation" style="color:var(--color-warning);"></i>
            <h2>Something Went Wrong</h2>
            <p>We encountered an unexpected issue while completing your request. The technical details have been safely logged for the administrator.</p>
            <?php if (!empty($errorDetail)): ?>
                <div class="alert alert-danger" style="text-align:left; margin-top:1rem;"><?= e($errorDetail) ?></div>
            <?php endif; ?>
            <div class="mt-4">
                <a href="<?= e(url('/')) ?>" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> Return to Home Page</a>
            </div>
        </div>
    </div>
</body>
</html>
