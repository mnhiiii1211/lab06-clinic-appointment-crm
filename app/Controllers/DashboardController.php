<?php
class DashboardController
{
    public function __construct(private PatientService $patients, private AppointmentService $appointments) {}

    public function index(): void
    {
        require_login();
        $patientStats = $this->patients->getStats();
        $appointmentStats = $this->appointments->getStats();
        render('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => $patientStats + $appointmentStats,
        ]);
    }
}
