<form class="filters panel" action="index.php" method="get" aria-label="Task filters">
    <?php if ($page === 'reports'): ?><input type="hidden" name="page" value="reports"><?php endif; ?>
    <div class="filter-grid">
        <div class="field search-field">
            <label for="q">Search tasks</label>
            <input type="search" id="q" name="q" maxlength="150" placeholder="Title, description or tag" value="<?= e($filter->values['q'] ?? '') ?>">
        </div>
        <?php foreach (['category'=>'Category','priority'=>'Priority','status'=>'Status','tag'=>'Tag'] as $key => $label): ?>
            <div class="field">
                <label for="filter-<?= e($key) ?>"><?= e($label) ?></label>
                <select id="filter-<?= e($key) ?>" name="<?= e($key) ?>">
                    <option value="">All</option>
                    <?php option_list($catalogs[$key], $filter->values[$key] ?? ''); ?>
                </select>
            </div>
        <?php endforeach; ?>
        <div class="field">
            <label for="from">Due from</label>
            <input type="date" name="from" id="from" value="<?= e($filter->values['from'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="to">Due through</label>
            <input type="date" name="to" id="to" value="<?= e($filter->values['to'] ?? '') ?>">
        </div>
        <?php if ($page === 'dashboard'): ?>
            <div class="field">
                <label for="sort">Sort by</label>
                <select id="sort" name="sort"><?php foreach (TaskFilter::SORT_LABELS as $key=>$label): ?>
                    <option value="<?= e($key) ?>"<?= selected($filter->values['sort'], $key) ?>><?= e($label) ?></option>
                <?php endforeach; ?></select>
            </div>
        <?php endif; ?>
    </div>
    <div class="filter-actions">
        <button class="button primary" type="submit">Apply filters</button>
        <a class="button secondary" href="<?= e(url($page === 'reports' ? ['page'=>'reports'] : [])) ?>">Clear filters</a>
    </div>
    <?php if ($filter->errors): ?>
        <div class="notice error" role="alert"><?php foreach ($filter->errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div>
    <?php endif; ?>
</form>
