<h1>Dashboard phòng khám</h1>
<p class="muted">Trang này yêu cầu session hợp lệ. Sau login, session_regenerate_id(true), flash message và timeout được bật.</p>
<section class="cards">
    <div class="card"><b><?= e($stats['newPatients'] ?? 0) ?></b><h3>New Patients</h3><p>Bệnh nhân mới từ public form hoặc admin.</p></div>
    <div class="card"><b><?= e($stats['bookedPatients'] ?? 0) ?></b><h3>Booked Patients</h3><p>Bệnh nhân đã đặt lịch.</p></div>
    <div class="card"><b><?= e($stats['pendingAppointments'] ?? 0) ?></b><h3>Pending Appointments</h3><p>Lịch hẹn đang chờ xác nhận.</p></div>
    <div class="card"><b><?= e($stats['confirmedAppointments'] ?? 0) ?></b><h3>Confirmed</h3><p>Lịch hẹn đã xác nhận.</p></div>
</section>
<section class="panel">
    <h2>Session Status</h2>
    <p>User: <?= e($_SESSION['user_name'] ?? '') ?> - Role: <?= e($_SESSION['user_role'] ?? '') ?></p>
    <p>Login at: <?= e($_SESSION['login_at'] ?? '') ?></p>
    <p>HttpOnly: on - SameSite: Lax - Timeout: <?= e(app_config('idle_timeout', 900)) ?>s</p>
    <a class="btn" href="/health">Check /health JSON</a>
</section>
