<div class="page-head">
    <div><h1>Appointment Management</h1><p class="muted">List + search + pagination + safe sort whitelist.</p></div>
    <a class="btn primary" href="/appointments/create">+ Create Appointment</a>
</div>
<form method="GET" action="/appointments" class="filter">
    <input name="q" value="<?= e($keyword ?? '') ?>" placeholder="Search code, name, email, phone">
    <select name="sort">
        <?php foreach (['created_at'=>'Created at','appointment_code'=>'Code','patient_name'=>'Patient','appointment_date'=>'Date','status'=>'Status'] as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= selected($key, $sort ?? 'created_at') ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="direction">
        <option value="desc" <?= selected('desc', $direction ?? 'desc') ?>>DESC</option>
        <option value="asc" <?= selected('asc', $direction ?? 'desc') ?>>ASC</option>
    </select>
    <button class="btn" type="submit">Filter</button>
</form>
<div class="table-wrap"><table>
    <thead><tr><th>ID</th><th>Code</th><th>Patient</th><th>Email</th><th>Specialty</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($appointments as $appointment): ?>
        <tr>
            <td><?= e($appointment['id']) ?></td>
            <td><?= e($appointment['appointment_code']) ?></td>
            <td><?= e($appointment['patient_name']) ?></td>
            <td><?= e($appointment['patient_email']) ?></td>
            <td><?= e($appointment['specialty']) ?></td>
            <td><?= e($appointment['appointment_date']) ?></td>
            <td><span class="badge"><?= e($appointment['status']) ?></span></td>
            <td><a href="/appointments/edit?id=<?= e($appointment['id']) ?>">Edit</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<p class="muted">Showing page <?= e($page) ?> / <?= e($totalPages) ?> - total <?= e($totalItems) ?> appointments.</p>
<div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a class="<?= $i === $page ? 'active' : '' ?>" href="/appointments?<?= e(build_query(['q'=>$keyword,'sort'=>$sort,'direction'=>$direction,'page'=>$i])) ?>"><?= e($i) ?></a>
    <?php endfor; ?>
</div>
