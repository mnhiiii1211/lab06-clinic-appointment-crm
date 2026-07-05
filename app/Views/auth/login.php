<h1>Đăng nhập nhân viên phòng khám</h1>
<p class="muted">Tài khoản demo: <b>admin@clinic.test</b> / <b>123456</b>. Remember me chỉ để thảo luận rủi ro, không lưu password trong cookie.</p>
<form method="POST" action="/login" class="panel narrow">
    <?php if (!empty($errors['general'])): ?><div class="flash error"><?= e($errors['general']) ?></div><?php endif; ?>
    <label>Email
        <input name="email" value="<?= e(old('email', $old ?? [])) ?>" placeholder="admin@clinic.test">
        <?php if (!empty($errors['email'])): ?><small class="field-error"><?= e($errors['email']) ?></small><?php endif; ?>
    </label>
    <label>Password
        <input type="password" name="password" placeholder="123456">
        <?php if (!empty($errors['password'])): ?><small class="field-error"><?= e($errors['password']) ?></small><?php endif; ?>
    </label>
    <label class="checkbox"><input type="checkbox" name="remember" value="1"> Remember me</label>
    <small class="muted">Không lưu password trong cookie; nếu làm thật phải dùng token ngẫu nhiên có hash ở server.</small>
    <button class="btn primary" type="submit">Login</button>
</form>
