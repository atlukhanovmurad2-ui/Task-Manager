<section class="stats" aria-label="Task status totals">
    <?php foreach ([
        'total'=>'Total tasks', 'pending'=>'Pending', 'in_progress'=>'In progress',
        'completed'=>'Completed', 'cancelled'=>'Cancelled',
    ] as $key=>$label): ?>
        <div class="stat stat-<?= e($key) ?>">
            <span><?= e($label) ?></span>
            <strong><?= e($summary[$key]) ?></strong>
        </div>
    <?php endforeach; ?>
</section>
<?php $completion = $summary['total'] ? round(100 * $summary['completed'] / $summary['total'], 1) : 0; ?>
<section class="insights panel" aria-label="Task progress and deadlines">
    <div class="completion">
        <div class="completion-label"><label for="completion">Completion rate</label><strong><?= e($completion) ?>%</strong></div>
        <progress id="completion" value="<?= e($completion) ?>" max="100"><?= e($completion) ?>%</progress>
        <small><?= e($summary['completed']) ?> of <?= e($summary['total']) ?> matching tasks completed</small>
    </div>
    <div class="deadline-metric"><span>Overdue</span><strong class="danger-text"><?= e($summary['overdue']) ?></strong><small>Open tasks past due</small></div>
    <div class="deadline-metric"><span>Upcoming</span><strong><?= e($summary['upcoming']) ?></strong><small>Open tasks due today–7 days</small></div>
</section>
