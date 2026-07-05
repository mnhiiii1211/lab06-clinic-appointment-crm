<nav class="navbar">
    <div class="brand">Clinic Lab06 CRM</div>
    <div class="navlinks">
        <a href="/">Home</a>
        <a href="/public-patients/create">Public Form</a>
        <?php if (is_logged_in()): ?>
            <a href="/dashboard">Dashboard</a>
            <a href="/patients">Patients</a>
            <a href="/patients/create">Create Patient</a>
            <a href="/appointments">Appointments</a>
            <a href="/appointments/create">Create Appointment</a>
            <form class="inline" method="POST" action="/logout"><button type="submit">Logout</button></form>
        <?php else: ?>
            <a href="/login">Login</a>
        <?php endif; ?>
    </div>
</nav>
