<h1>Public Patient Registration</h1>
<p class="muted">Form công khai có honeypot field <code>website</code>, rate limit 5 giây theo session, validate server-side và PRG sau POST hợp lệ.</p>
<form method="POST" action="/public-patients" class="panel">
    <input class="hp" type="text" name="website" value="<?= e(old('website', $old ?? [])) ?>" tabindex="-1" autocomplete="off">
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
        <label>Chuyên khoa quan tâm
            <select name="specialty">
                <?php foreach (['general'=>'General Check-up','dental'=>'Dental Care','dermatology'=>'Dermatology','pediatrics'=>'Pediatrics','cardiology'=>'Cardiology','nutrition'=>'Nutrition'] as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= selected($key, old('specialty', $old ?? [], 'general')) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['specialty'])): ?><small class="field-error"><?= e($errors['specialty']) ?></small><?php endif; ?>
        </label>
        <label class="span-2">Nhu cầu tư vấn
            <textarea name="note" placeholder="Tôi muốn đặt lịch tư vấn..."><?= e(old('note', $old ?? [])) ?></textarea>
            <?php if (!empty($errors['note'])): ?><small class="field-error"><?= e($errors['note']) ?></small><?php endif; ?>
        </label>
    </div>
    <?php if (!empty($errors['general'])): ?><div class="flash error"><?= e($errors['general']) ?></div><?php endif; ?>
    <button class="btn primary" type="submit">Gửi thông tin</button>
</form>
