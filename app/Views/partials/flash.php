<?php if ($message = get_flash('success')): ?>
    <div class="flash success"><?= e($message) ?></div>
<?php endif; ?>
<?php if ($message = get_flash('error')): ?>
    <div class="flash error"><?= e($message) ?></div>
<?php endif; ?>
