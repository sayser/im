<p class="lede">Admins maintain environment tabs, the dropdowns on an inventory record, and the label checkboxes. Adding an environment creates a new tab. OPs and view-only users can only pick from these values.</p>
<div class="panels">
  <?php foreach (['zone', 'client', 'environment', 'application', 'os', 'label'] as $kind): ?>
    <section class="card">
      <h2><?= e(lookup_kind_heading($kind)) ?></h2>
      <?php if ($kind === 'label'): ?>
        <p class="muted">Checkboxes on APP and DB VMs, such as a backup job or an agent. Retire a label to keep it on existing VMs and hide it from new ones.</p>
      <?php endif; ?>
      <form class="inline-add" method="post" action="<?= e(url('/lists')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="kind" value="<?= e($kind) ?>">
        <input name="name" maxlength="120" required placeholder="Add a <?= e(lookup_kind_label($kind)) ?>" aria-label="New <?= e(lookup_kind_label($kind)) ?>">
        <button class="btn small" type="submit">Add</button>
      </form>
      <?php if (!$groups[$kind]): ?>
        <p class="muted">None yet.</p>
      <?php else: ?>
        <ul class="option-list">
          <?php foreach ($groups[$kind] as $row): ?>
            <li>
              <form method="post" action="<?= e(url('/lists/' . (int)$row['id'])) ?>" data-confirm-delete="Delete this unused value?">
                <?= csrf_field() ?>
                <input name="name" maxlength="120" required value="<?= e($row['name']) ?>" aria-label="Name">
                <span class="muted"><?= (int)$row['used'] ?> in use</span>
                <?php if ((int)$row['active'] !== 1): ?><span class="badge decom">Retired</span><?php endif; ?>
                <button class="btn small ghost" name="action" value="rename" type="submit">Rename</button>
                <?php if ((int)$row['used'] === 0): ?>
                  <button class="btn small danger ghost" name="action" value="delete" type="submit">Delete</button>
                <?php elseif ((int)$row['active'] === 1): ?>
                  <button class="btn small ghost" name="action" value="retire" type="submit">Retire</button>
                <?php else: ?>
                  <button class="btn small ghost" name="action" value="restore" type="submit">Restore</button>
                <?php endif; ?>
              </form>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
  <section class="card">
    <h2>Mark colors</h2>
    <p class="muted">These swatches color a mark. Rename one to describe the work it highlights, or retire it so new marks cannot use it.</p>
    <ul class="option-list">
      <?php foreach ($markColors as $row): ?>
        <?php $class = mark_swatch_class((string)$row['swatch']); ?>
        <li>
          <form method="post" action="<?= e(url('/mark-colors')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="swatch" value="<?= e($row['swatch']) ?>">
            <span class="swatch-dot <?= e($class) ?>"></span>
            <input name="name" maxlength="120" required value="<?= e($row['name']) ?>" aria-label="Color name">
            <span class="muted"><?= (int)$row['used'] ?> in use</span>
            <?php if ((int)$row['active'] !== 1): ?><span class="badge decom">Retired</span><?php endif; ?>
            <button class="btn small ghost" name="action" value="rename" type="submit">Rename</button>
            <?php if ((int)$row['active'] === 1): ?>
              <button class="btn small ghost" name="action" value="retire" type="submit">Retire</button>
            <?php else: ?>
              <button class="btn small ghost" name="action" value="restore" type="submit">Restore</button>
            <?php endif; ?>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>
