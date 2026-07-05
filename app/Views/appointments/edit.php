<h1>Edit Appointment #<?= e((string)($appointment['id'] ?? '')) ?></h1>
<form method="POST" action="/appointments/update" class="panel">
    <input type="hidden" name="id" value="<?= e((string)($appointment['id'] ?? '')) ?>">

<div class="grid-form">
    <label>Mã lịch hẹn *
        <input name="appointment_code" value="<?= e(old('appointment_code', $old ?? [])) ?>" placeholder="APT-2026-0001">
        <?php if (!empty($errors['appointment_code'])): ?><small class="field-error"><?= e($errors['appointment_code']) ?></small><?php endif; ?>
    </label>
    <label>Patient ID nếu có
        <input name="patient_id" value="<?= e(old('patient_id', $old ?? [])) ?>" placeholder="1">
        <?php if (!empty($errors['patient_id'])): ?><small class="field-error"><?= e($errors['patient_id']) ?></small><?php endif; ?>
    </label>
    <label>Tên bệnh nhân *
        <input name="patient_name" value="<?= e(old('patient_name', $old ?? [])) ?>" placeholder="Nguyen Van A">
        <?php if (!empty($errors['patient_name'])): ?><small class="field-error"><?= e($errors['patient_name']) ?></small><?php endif; ?>
    </label>
    <label>Email bệnh nhân
        <input name="patient_email" value="<?= e(old('patient_email', $old ?? [])) ?>" placeholder="patient@example.com">
        <?php if (!empty($errors['patient_email'])): ?><small class="field-error"><?= e($errors['patient_email']) ?></small><?php endif; ?>
    </label>
    <label>Số điện thoại
        <input name="phone" value="<?= e(old('phone', $old ?? [])) ?>" placeholder="0901234567">
        <?php if (!empty($errors['phone'])): ?><small class="field-error"><?= e($errors['phone']) ?></small><?php endif; ?>
    </label>
    <label>Chuyên khoa
        <select name="specialty">
            <?php foreach (['general'=>'General Check-up','dental'=>'Dental Care','dermatology'=>'Dermatology','pediatrics'=>'Pediatrics','cardiology'=>'Cardiology','nutrition'=>'Nutrition'] as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= selected($key, old('specialty', $old ?? [], 'general')) ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['specialty'])): ?><small class="field-error"><?= e($errors['specialty']) ?></small><?php endif; ?>
    </label>
    <label>Ngày hẹn *
        <input type="date" name="appointment_date" value="<?= e(old('appointment_date', $old ?? [])) ?>">
        <?php if (!empty($errors['appointment_date'])): ?><small class="field-error"><?= e($errors['appointment_date']) ?></small><?php endif; ?>
    </label>
    <label>Trạng thái
        <select name="status">
            <?php foreach (['pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled','no_show'=>'No show'] as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= selected($key, old('status', $old ?? [], 'pending')) ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['status'])): ?><small class="field-error"><?= e($errors['status']) ?></small><?php endif; ?>
    </label>
    <label class="span-2">Ghi chú
        <textarea name="note"><?= e(old('note', $old ?? [])) ?></textarea>
        <?php if (!empty($errors['note'])): ?><small class="field-error"><?= e($errors['note']) ?></small><?php endif; ?>
    </label>
</div>
<?php if (!empty($errors['general'])): ?><div class="flash error"><?= e($errors['general']) ?></div><?php endif; ?>

    <button class="btn primary" type="submit">Update Appointment</button>
    <a class="btn" href="/appointments">Back</a>
</form>
<form method="POST" action="/appointments/delete" onsubmit="return confirm('Delete this appointment?')" class="delete-form">
    <input type="hidden" name="id" value="<?= e((string)($appointment['id'] ?? '')) ?>">
    <button class="btn danger" type="submit">Delete by POST</button>
</form>
