<div class="page-head">
    <div><h1>Patient Management</h1><p class="muted">List + search + pagination + safe sort whitelist.</p></div>
    <a class="btn primary" href="/patients/create">+ Create Patient</a>
</div>
<form method="GET" action="/patients" class="filter">
    <input name="q" value="<?= e($keyword ?? '') ?>" placeholder="Search name, email, phone, specialty">
    <select name="sort">
        <?php foreach (['created_at'=>'Created at','name'=>'Name','email'=>'Email','status'=>'Status','specialty'=>'Specialty'] as $key => $label): ?>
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
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Specialty</th><th>Status</th><th>Created</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($patients as $patient): ?>
        <tr>
            <td><?= e($patient['id']) ?></td>
            <td><?= e($patient['name']) ?></td>
            <td><?= e($patient['email']) ?></td>
            <td><?= e($patient['phone']) ?></td>
            <td><?= e($patient['specialty']) ?></td>
            <td><span class="badge"><?= e($patient['status']) ?></span></td>
            <td><?= e($patient['created_at']) ?></td>
            <td><a href="/patients/edit?id=<?= e($patient['id']) ?>">Edit</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<p class="muted">Showing page <?= e($page) ?> / <?= e($totalPages) ?> - total <?= e($totalItems) ?> patients.</p>
<div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a class="<?= $i === $page ? 'active' : '' ?>" href="/patients?<?= e(build_query(['q'=>$keyword,'sort'=>$sort,'direction'=>$direction,'page'=>$i])) ?>"><?= e($i) ?></a>
    <?php endfor; ?>
</div>
