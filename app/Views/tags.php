<div class="page-heading"><div><h1>Tags</h1><p class="muted">Reusable labels that can be assigned to multiple tasks.</p></div></div>
<div class="form-layout tags-layout">
    <section class="panel">
        <div class="section-heading"><h2>All tags <span class="count"><?= count($tagRows) ?></span></h2></div>
        <?php if (!$tagRows): ?><p class="empty">No tags yet. Create your first tag.</p><?php else: ?>
        <div class="table-scroll"><table class="tag-table">
            <thead><tr><th scope="col">Name</th><th scope="col">Tasks</th><th scope="col">Actions</th></tr></thead>
            <tbody><?php foreach ($tagRows as $row): ?>
                <tr><th scope="row"><a class="tag" href="<?= e(url(['tag'=>$row['id']])) ?>"><?= e($row['name']) ?></a></th>
                    <td><?= e($row['task_count']) ?></td>
                    <td><div class="row-actions"><a href="<?= e(url(['page'=>'tag_edit','id'=>$row['id']])) ?>">Rename<span class="sr-only"> <?= e($row['name']) ?></span></a>
                        <a class="danger-text" href="<?= e(url(['page'=>'tag_delete','id'=>$row['id']])) ?>">Delete<span class="sr-only"> <?= e($row['name']) ?></span></a></div></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
        <?php endif; ?>
    </section>
    <form class="panel simple-form" method="post" action="<?= e(url(['page'=>'tags'])) ?>">
        <h2>Create a tag</h2>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_tag">
        <?php require __DIR__ . '/errors.php'; ?>
        <div class="field"><label for="name">Tag name *</label><input id="name" name="name" maxlength="50" required value="<?= e($name) ?>" placeholder="e.g. Python"></div>
        <button class="button primary" type="submit">Create tag</button>
    </form>
</div>
