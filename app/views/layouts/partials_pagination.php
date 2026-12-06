<?php
/** @var array $meta */
if (empty($meta) || ($meta['total_pages'] ?? 1) <= 1) {
    return;
}
$queryParams = $_GET;
unset($queryParams['page']);
$buildPageUrl = static function (int $p) use ($queryParams): string {
    $q = array_merge($queryParams, ['page' => $p]);
    return current_path() . '?' . http_build_query($q);
};
?>
<div class="pagination-bar no-print">
    <div>
        Showing page <strong><?= (int) $meta['page'] ?></strong> of <strong><?= (int) $meta['total_pages'] ?></strong>
        (<?= (int) $meta['total'] ?> total records)
    </div>
    <div class="pagination-links">
        <?php if ($meta['page'] > 1): ?>
            <a class="page-link" href="<?= e(url($buildPageUrl($meta['page'] - 1))) ?>">
                <i class="fa-solid fa-chevron-left"></i> Prev
            </a>
        <?php endif; ?>

        <?php
        $start = max(1, $meta['page'] - 2);
        $end = min($meta['total_pages'], $meta['page'] + 2);
        for ($i = $start; $i <= $end; $i++):
        ?>
            <a class="page-link <?= $i === (int) $meta['page'] ? 'active' : '' ?>" href="<?= e(url($buildPageUrl($i))) ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($meta['page'] < $meta['total_pages']): ?>
            <a class="page-link" href="<?= e(url($buildPageUrl($meta['page'] + 1))) ?>">
                Next <i class="fa-solid fa-chevron-right"></i>
            </a>
        <?php endif; ?>
    </div>
</div>
