<div class="page-heading">
    <div><h1>Reports</h1><p class="muted">Statistics for the tasks matching your filters.</p></div>
    <a class="button secondary" href="<?= e(url(['page'=>'export'] + $filter->query())) ?>">Export CSV</a>
</div>
<?php require __DIR__ . '/filters.php'; ?>
<?php require __DIR__ . '/summary.php'; ?>
<div class="reports-grid">
    <?php foreach (['status'=>'Tasks by status','priority'=>'Tasks by priority','category'=>'Tasks by category','tag'=>'Tasks by tag'] as $key=>$label): ?>
        <section class="panel chart-panel">
            <h2><?= e($label) ?></h2>
            <?php if ($key === 'tag'): ?>
                <p class="muted">A task may belong to multiple tags. Counts are not mutually exclusive.</p>
            <?php endif; ?>
            <?php if (array_sum(array_column($distributions[$key], 'count')) > 0): ?>
                <div class="chart-frame" hidden>
                    <canvas role="img" aria-label="<?= e($label) ?>" data-chart="<?= e(json_encode($distributions[$key], JSON_THROW_ON_ERROR)) ?>" data-kind="<?= e($key) ?>"></canvas>
                </div>
            <?php endif; ?>
            <?php if (!$distributions[$key]): ?><p class="muted">No tags defined.</p><?php else: ?>
            <table class="report-table">
                <caption class="sr-only"><?= e($label) ?> data</caption>
                <thead><tr><th scope="col"><?= e(ucfirst($key)) ?></th><th scope="col">Tasks</th></tr></thead>
                <tbody><?php foreach ($distributions[$key] as $item): ?>
                    <tr><th scope="row"><?= e($item['name']) ?></th><td><?= e($item['count']) ?></td></tr>
                <?php endforeach; ?></tbody>
            </table>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</div>
<!-- Chart.js is optional at runtime: tables and all counts work without it. -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js" defer></script>
<script src="assets/charts.js" defer></script>
