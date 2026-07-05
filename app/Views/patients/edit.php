<h1>Edit Patient #<?= e((string)($patient['id'] ?? '')) ?></h1>
<form method="POST" action="/patients/update" class="panel">
    <input type="hidden" name="id" value="<?= e((string)($patient['id'] ?? '')) ?>">

<div class="grid-form">
    <label>Họ tên bệnh nhân *
        <input name="name" value="<?= e(old('name', $old ?? [])) ?>" placeholder="Nguyen Van A">
        <?php if (!empty($errors['name'])): ?><small class="field-error"><?= e($errors['name']) ?></small><?php endif; ?>
    </label>
    <label>Email *
        <input name="email" value="<?= e(old('email', $old ?? [])) ?>" placeholder="patient@example.com">
        <?php if (!empty($errors['email'])): ?><small class="field-error"><?= e($errors['email']) ?></small><?php endif; ?>
    </label>
    <label>Số điện thoại
        <input name="phone" value="<?= e(old('phone', $old ?? [])) ?>" placeholder="0901234567">
        <?php if (!empty($errors['phone'])): ?><small class="field-error"><?= e($errors['phone']) ?></small><?php endif; ?>
    </label>
    <label>Chuyên khoa *
        <select name="specialty">
            <?php foreach (['general'=>'General Check-up','dental'=>'Dental Care','dermatology'=>'Dermatology','pediatrics'=>'Pediatrics','cardiology'=>'Cardiology','nutrition'=>'Nutrition'] as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= selected($key, old('specialty', $old ?? [], 'general')) ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['specialty'])): ?><small class="field-error"><?= e($errors['specialty']) ?></small><?php endif; ?>
    </label>
    <label>Trạng thái
        <select name="status">
            <?php foreach (['new'=>'New','contacted'=>'Contacted','booked'=>'Booked','inactive'=>'Inactive'] as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= selected($key, old('status', $old ?? [], 'new')) ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['status'])): ?><small class="field-error"><?= e($errors['status']) ?></small><?php endif; ?>
    </label>
    <label class="span-2">Ghi chú
        <textarea name="note" placeholder="Nhu cầu tư vấn, triệu chứng, thời gian liên hệ..."><?= e(old('note', $old ?? [])) ?></textarea>
        <?php if (!empty($errors['note'])): ?><small class="field-error"><?= e($errors['note']) ?></small><?php endif; ?>
    </label>
</div>
<?php if (!empty($errors['general'])): ?><div class="flash error"><?= e($errors['general']) ?></div><?php endif; ?>

    <button class="btn primary" type="submit">Update Patient</button>
    <a class="btn" href="/patients">Back</a>
</form>
<form method="POST" action="/patients/delete" onsubmit="return confirm('Delete this patient?')" class="delete-form">
    <input type="hidden" name="id" value="<?= e((string)($patient['id'] ?? '')) ?>">
    <button class="btn danger" type="submit">Delete by POST</button>
</form>
