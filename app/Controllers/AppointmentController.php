<?php
class AppointmentController
{
    public function __construct(private AppointmentService $service) {}

    public function index(): void
    {
        require_login();
        $data = $this->service->getAppointmentList($_GET);
        render('appointments/index', ['title' => 'Appointment Management'] + $data);
    }

    public function create(): void
    {
        require_login();
        render('appointments/create', ['title' => 'Create Appointment', 'errors' => [], 'old' => ['appointment_code' => 'APT-' . date('Y') . '-0001']]);
    }

    public function store(): void
    {
        require_login();
        $result = $this->service->createAppointment($_POST);
        if (!$result['success']) {
            render('appointments/create', [
                'title' => 'Create Appointment',
                'errors' => $result['errors'],
                'old' => $result['values'] ?? $_POST,
            ]);
            return;
        }
        flash('success', 'Lịch hẹn đã được tạo thành công.');
        redirect('/appointments');
    }

    public function edit(): void
    {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $appointment = $this->service->findAppointment($id);
        if (!$appointment) {
            http_response_code(404);
            render('errors/404', ['title' => 'Appointment Not Found']);
            return;
        }
        render('appointments/edit', ['title' => 'Edit Appointment', 'appointment' => $appointment, 'errors' => [], 'old' => $appointment]);
    }

    public function update(): void
    {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->updateAppointment($id, $_POST);
        if (!$result['success']) {
            render('appointments/edit', [
                'title' => 'Edit Appointment',
                'appointment' => ['id' => $id] + ($_POST ?? []),
                'errors' => $result['errors'],
                'old' => $result['values'] ?? $_POST,
            ]);
            return;
        }
        flash('success', 'Lịch hẹn đã được cập nhật.');
        redirect('/appointments');
    }

    public function delete(): void
    {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->deleteAppointment($id);
        flash($result['success'] ? 'success' : 'error', $result['success'] ? 'Đã xóa lịch hẹn bằng POST.' : 'Không thể xóa lịch hẹn.');
        redirect('/appointments');
    }
}
