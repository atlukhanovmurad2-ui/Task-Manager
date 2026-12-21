<div class="page-heading">
    <div><h1>Tasks</h1><p class="muted">Manage your tasks, deadlines and priorities.</p></div>
</div>
<?php if (array_diff_key($filter->query(), ['sort'=>true])): ?>
    <p class="muted">Counts and results reflect the active filters.</p>
<?php endif; ?>
<?php require __DIR__ . '/summary.php'; ?>
<?php require __DIR__ . '/filters.php'; ?>
<section class="panel task-panel">
    <div class="section-heading">
        <h2>Task summary <span class="count"><?= count($rows) ?></span></h2>
        <a class="button secondary" href="<?= e(url(['page'=>'export'] + $filter->query())) ?>">Export CSV</a>
    </div>
    <?php if (!$rows): ?>
        <div class="empty"><h3>No tasks found</h3><p>Try clearing filters or create a new task.</p><a class="button primary" href="<?= e(url(['page'=>'new'])) ?>">Create task</a></div>
    <?php else: ?>
    <div class="table-scroll" tabindex="0" role="region" aria-label="Task summary table">
        <table class="task-table">
            <thead><tr>
                <th scope="col">Task</th><th scope="col">Category &amp; tags</th>
                <th scope="col">Priority</th><th scope="col">Difficulty / duration</th>
                <th scope="col">Due date</th><th scope="col">Status</th><th scope="col">Actions</th>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <?php $overdue = $row['due_date'] !== null && $row['due_date'] < date('Y-m-d') && in_array($row['status_code'], ['pending','in_progress'], true); ?>
                <tr>
                    <th scope="row" data-label="Task" class="task-title">
                        <a href="<?= e(url(['page'=>'edit','id'=>$row['id']])) ?>"><?= e($row['title']) ?></a>
                        <?php if ($row['description']): ?><div class="description"><?= nl2br(e($row['description'])) ?></div><?php endif; ?>
                    </th>
                    <td data-label="Category &amp; tags">
                        <span><?= e($row['category']) ?></span>
                        <div class="tags">
                            <?php foreach ($row['tags'] as $tag): ?>
                                <a class="tag" href="<?= e(url(array_replace($filter->query(), ['tag'=>$tag['id']])) ) ?>"><?= e($tag['name']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </td>
                    <td data-label="Priority"><span class="priority priority-<?= e($row['rank_order']) ?>"><?= e($row['priority']) ?></span></td>
                    <td data-label="Difficulty / duration"><?= e($row['difficulty'] ?? '—') ?><br><small><?= e($row['period'] ?? 'No estimate') ?></small></td>
                    <td data-label="Due date" class="date-cell"><?= e($row['due_date'] ?? 'No deadline') ?>
                        <?php if ($overdue): ?><small class="danger-text block">Overdue</small><?php endif; ?>
                    </td>
                    <td data-label="Status">
                        <span class="status status-<?= e($row['status_code']) ?>"><?= e($row['status']) ?></span>
                        <form class="status-form" method="post" action="<?= e(url($filter->query())) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="task_id" value="<?= e($row['id']) ?>">
                            <select name="status_id" aria-label="<?= e('Change status of ' . $row['title']) ?>">
                                <?php option_list($catalogs['status'], $row['status_id']); ?>
                            </select>
                            <button type="submit" class="button small secondary">Update</button>
                        </form>
                    </td>
                    <td data-label="Actions">
                        <div class="row-actions">
                            <a href="<?= e(url(['page'=>'edit','id'=>$row['id']])) ?>">Edit<span class="sr-only"> <?= e($row['title']) ?></span></a>
                            <a class="danger-text" href="<?= e(url(['page'=>'delete','id'=>$row['id']])) ?>">Delete<span class="sr-only"> <?= e($row['title']) ?></span></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
