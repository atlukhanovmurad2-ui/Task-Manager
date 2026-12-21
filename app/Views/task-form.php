<div class="page-heading"><div><h1><?= e($title) ?></h1><p class="muted">Fields marked * are required.</p></div><a class="button secondary" href="index.php">Back to tasks</a></div>
<div class="form-layout">
    <form class="panel task-form" method="post" action="<?= e(url(['page'=>$page] + ($page === 'edit' ? ['id'=>$id] : []))) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_task">
        <?php require __DIR__ . '/errors.php'; ?>
        <div class="field">
            <label for="title">Task title *</label>
            <input id="title" name="title" maxlength="150" required placeholder="e.g. Complete database assignment" value="<?= e($task['title'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" maxlength="5000" placeholder="Add notes or details"><?= e($task['description'] ?? '') ?></textarea>
        </div>
        <div class="form-grid">
            <?php foreach (['category'=>'Category','priority'=>'Priority','status'=>'Status','difficulty'=>'Difficulty','period'=>'Estimated duration'] as $key=>$label): ?>
                <?php $required = in_array($key, ['category','priority','status'], true); ?>
                <div class="field">
                    <label for="<?= e($key) ?>"><?= e($label) ?><?= $required ? ' *' : '' ?></label>
                    <select id="<?= e($key) ?>" name="<?= e($key) ?>_id"<?= $required ? ' required' : '' ?>>
                        <option value=""><?= $required ? 'Choose ' . e(strtolower($label)) : 'Not specified' ?></option>
                        <?php option_list($catalogs[$key], $task[$key . '_id'] ?? ''); ?>
                    </select>
                </div>
            <?php endforeach; ?>
            <div class="field">
                <label for="due-date">Due date</label>
                <input type="date" id="due-date" name="due_date" value="<?= e($task['due_date'] ?? '') ?>">
            </div>
        </div>
        <fieldset class="tag-picker">
            <legend>Tags</legend>
            <p class="muted">Choose any number of tags to classify this task.</p>
            <?php if (!$catalogs['tag']): ?><p>No tags yet. <a href="<?= e(url(['page'=>'tags'])) ?>">Create a tag</a> before selecting it.</p><?php endif; ?>
            <div class="tag-options">
                <?php foreach ($catalogs['tag'] as $tag): ?>
                    <label class="tag-option">
                        <input type="checkbox" name="tag_ids[]" value="<?= e($tag['id']) ?>"<?= in_array((int) $tag['id'], array_map('intval', $task['tag_ids'] ?? []), true) ? ' checked' : '' ?>>
                        <?= e($tag['name']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <div class="form-actions">
            <button class="button primary" type="submit"><?= $page === 'edit' ? 'Save changes' : 'Create task' ?></button>
            <a class="button secondary" href="index.php">Cancel</a>
        </div>
    </form>
    <aside class="panel form-aside">
        <h2>Organization</h2>
        <p>Choose one category, then add reusable tags for topics that cross categories.</p>
        <p>Estimated duration describes how long the work may take; due date is the deadline.</p>
        <a href="<?= e(url(['page'=>'tags'])) ?>">Manage tags</a>
        <?php if (isset($task['created_at'])): ?>
            <hr><small>Created: <?= e($task['created_at']) ?><br>Last updated: <?= e($task['updated_at']) ?></small>
        <?php endif; ?>
    </aside>
</div>
