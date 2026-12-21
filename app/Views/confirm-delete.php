<h1><?= e($title) ?></h1>
<form class="panel simple-form narrow" method="post" action="<?= e(url(['page'=>$page,'id'=>$id])) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete_<?= e($kind) ?>">
    <p>Are you sure you want to delete <strong><?= e($recordName) ?></strong>?</p>
    <p class="muted"><?= $kind === 'tag' ? 'The tag will be removed from every task. The tasks themselves will remain.' : 'The task and its tag assignments will be permanently removed. The reusable tags will remain.' ?></p>
    <div class="form-actions"><button class="button danger" type="submit">Delete <?= e($kind) ?></button><a class="button secondary" href="<?= e(url($kind === 'tag' ? ['page'=>'tags'] : [])) ?>">Cancel</a></div>
</form>
