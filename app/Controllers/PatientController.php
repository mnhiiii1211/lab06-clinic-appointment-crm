<?php
class PatientController
{
    public function __construct(private PatientService $service) {}

    public function index(): void
    {
        require_login();
        $data = $this->service->getPatientList($_GET);
        render('patients/index', ['title' => 'Patient Management'] + $data);
    }

    public function create(): void
    {
        require_login();
        render('patients/create', ['title' => 'Create Patient', 'errors' => [], 'old' => []]);
    }

    public function store(): void
    {
        require_login();
        $result = $this->service->createPatient($_POST);
        if (!$result['success']) {
            render('patients/create', [
                'title' => 'Create Patient',
                'errors' => $result['errors'],
                'old' => $result['values'] ?? $_POST,
            ]);
            return;
        }
        flash('success', 'Bệnh nhân đã được tạo thành công.');
        redirect('/patients');
    }

    public function edit(): void
    {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $patient = $this->service->findPatient($id);
        if (!$patient) {
            http_response_code(404);
            render('errors/404', ['title' => 'Patient Not Found']);
            return;
        }
        render('patients/edit', ['title' => 'Edit Patient', 'patient' => $patient, 'errors' => [], 'old' => $patient]);
    }

    public function update(): void
    {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->updatePatient($id, $_POST);
        if (!$result['success']) {
            render('patients/edit', [
                'title' => 'Edit Patient',
                'patient' => ['id' => $id] + ($_POST ?? []),
                'errors' => $result['errors'],
                'old' => $result['values'] ?? $_POST,
            ]);
            return;
        }
        flash('success', 'Thông tin bệnh nhân đã được cập nhật.');
        redirect('/patients');
    }

    public function delete(): void
    {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->deletePatient($id);
        flash($result['success'] ? 'success' : 'error', $result['success'] ? 'Đã xóa bệnh nhân bằng POST.' : 'Không thể xóa bệnh nhân.');
        redirect('/patients');
    }
}
