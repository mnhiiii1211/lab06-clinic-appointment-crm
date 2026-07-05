<?php
class AppointmentService
{
    private array $statuses = ['pending', 'confirmed', 'completed', 'cancelled', 'no_show'];
    private array $specialties = ['general', 'dental', 'dermatology', 'pediatrics', 'cardiology', 'nutrition'];

    public function __construct(private AppointmentRepository $repo) {}

    public function getAppointmentList(array $query): array
    {
        $keyword = trim($query['q'] ?? '');
        $page = max(1, (int)($query['page'] ?? 1));
        $sort = trim($query['sort'] ?? 'created_at');
        $direction = strtolower(trim($query['direction'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';
        $perPage = 10;
        $totalItems = $this->repo->countAll($keyword);
        $totalPages = max(1, (int)ceil($totalItems / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        return [
            'appointments' => $this->repo->getPaginated($keyword, $perPage, $offset, $sort, $direction),
            'keyword' => $keyword,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'sort' => $sort,
            'direction' => $direction,
        ];
    }

    public function createAppointment(array $input): array
    {
        $validation = $this->validateAppointmentData($input);
        if ($validation['errors']) {
            return ['success' => false, 'errors' => $validation['errors'], 'values' => $validation['values']];
        }
        try {
            $this->repo->create($validation['values']);
            return ['success' => true, 'errors' => [], 'values' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['appointment_code' => 'Mã lịch hẹn đã tồn tại.'], 'values' => $validation['values']];
        }
    }

    public function updateAppointment(int $id, array $input): array
    {
        if (!$this->repo->findById($id)) {
            return ['success' => false, 'errors' => ['general' => 'Lịch hẹn không tồn tại.'], 'values' => $input];
        }
        $validation = $this->validateAppointmentData($input);
        if ($validation['errors']) {
            return ['success' => false, 'errors' => $validation['errors'], 'values' => $validation['values']];
        }
        try {
            $this->repo->update($id, $validation['values']);
            return ['success' => true, 'errors' => [], 'values' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['appointment_code' => 'Mã lịch hẹn đã tồn tại.'], 'values' => $validation['values']];
        }
    }

    public function deleteAppointment(int $id): array
    {
        if ($id <= 0) {
            return ['success' => false, 'errors' => ['general' => 'ID không hợp lệ.']];
        }
        $this->repo->delete($id);
        return ['success' => true, 'errors' => []];
    }

    public function findAppointment(int $id): ?array
    {
        return $this->repo->findById($id);
    }

    public function getStats(): array
    {
        return [
            'pendingAppointments' => $this->repo->countByStatus('pending'),
            'confirmedAppointments' => $this->repo->countByStatus('confirmed'),
        ];
    }

    private function validateAppointmentData(array $input): array
    {
        $errors = [];
        $appointment_code = strtoupper(trim($input['appointment_code'] ?? ''));
        $patient_id_raw = trim((string)($input['patient_id'] ?? ''));
        $patient_id = $patient_id_raw === '' ? null : (int)$patient_id_raw;
        $patient_name = trim($input['patient_name'] ?? '');
        $patient_email = trim($input['patient_email'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $specialty = trim($input['specialty'] ?? 'general');
        $appointment_date = trim($input['appointment_date'] ?? '');
        $status = trim($input['status'] ?? 'pending');
        $note = trim($input['note'] ?? '');

        if ($appointment_code === '') {
            $errors['appointment_code'] = 'Mã lịch hẹn không được để trống.';
        } elseif (!preg_match('/^APT-[0-9]{4}-[0-9]{4}$/', $appointment_code)) {
            $errors['appointment_code'] = 'Mã lịch hẹn phải theo định dạng APT-2026-0001.';
        }
        if ($patient_id !== null && $patient_id <= 0) {
            $errors['patient_id'] = 'Patient ID phải là số dương hoặc để trống.';
        }
        if ($patient_name === '' || mb_strlen($patient_name) < 2) {
            $errors['patient_name'] = 'Tên bệnh nhân phải có ít nhất 2 ký tự.';
        }
        if ($patient_email !== '' && !filter_var($patient_email, FILTER_VALIDATE_EMAIL)) {
            $errors['patient_email'] = 'Email bệnh nhân không đúng định dạng.';
        }
        if ($phone !== '' && !preg_match('/^[0-9+\-\s]{8,20}$/', $phone)) {
            $errors['phone'] = 'Số điện thoại không hợp lệ.';
        }
        if (!in_array($specialty, $this->specialties, true)) {
            $errors['specialty'] = 'Chuyên khoa không hợp lệ.';
        }
        if ($appointment_date === '') {
            $errors['appointment_date'] = 'Ngày hẹn không được để trống.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $appointment_date)) {
            $errors['appointment_date'] = 'Ngày hẹn phải theo định dạng YYYY-MM-DD.';
        }
        if (!in_array($status, $this->statuses, true)) {
            $errors['status'] = 'Trạng thái lịch hẹn không hợp lệ.';
        }
        if (mb_strlen($note) > 500) {
            $errors['note'] = 'Ghi chú tối đa 500 ký tự.';
        }

        return [
            'errors' => $errors,
            'values' => compact('appointment_code', 'patient_id', 'patient_name', 'patient_email', 'phone', 'specialty', 'appointment_date', 'status', 'note'),
        ];
    }
}
