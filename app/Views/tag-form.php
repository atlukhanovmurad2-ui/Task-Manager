<div class="page-heading"><h1><?= e($title) ?></h1><a class="button secondary" href="<?= e(url(['page'=>'tags'])) ?>">Back to tags</a></div>
<form class="panel simple-form narrow" method="post" action="<?= e(url(['page'=>'tag_edit','id'=>$id])) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="rename_tag">
    <?php require __DIR__ . '/errors.php'; ?>
    <div class="field"><label for="name">New tag name *</label><input id="name" name="name" maxlength="50" required value="<?= e($name) ?>"></div>
    <p class="muted">Renaming a tag updates its label on every associated task.</p>
    <div class="form-actions"><button class="button primary" type="submit">Save name</button><a class="button secondary" href="<?= e(url(['page'=>'tags'])) ?>">Cancel</a></div>
</form>
