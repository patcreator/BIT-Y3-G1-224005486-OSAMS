<?php
$flashes = get_flashes();
$icons = [
    'success' => 'fa-circle-check',
    'error'   => 'fa-circle-exclamation',
    'danger'  => 'fa-circle-exclamation',
    'warning' => 'fa-triangle-exclamation',
    'info'    => 'fa-circle-info',
];
foreach ($flashes as $type => $msg):
    $icon = $icons[$type] ?? 'fa-circle-info';
?>
<div class="alert alert-<?= e($type) ?>">
    <div class="alert-content">
        <i class="fa-solid <?= e($icon) ?>" style="margin-top:3px;"></i>
        <div><?= e($msg) ?></div>
    </div>
    <button type="button" class="alert-close" aria-label="Dismiss"><i class="fa-solid fa-xmark"></i></button>
</div>
<?php endforeach; ?>
