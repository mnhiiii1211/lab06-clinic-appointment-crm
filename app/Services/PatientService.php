<?php
class PatientService
{
    private array $statuses = ['new', 'contacted', 'booked', 'inactive'];
    private array $specialties = ['general', 'dental', 'dermatology', 'pediatrics', 'cardiology', 'nutrition'];

    public function __construct(private PatientRepository $repo) {}

    public function getPatientList(array $query): array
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
            'patients' => $this->repo->getPaginated($keyword, $perPage, $offset, $sort, $direction),
            'keyword' => $keyword,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'sort' => $sort,
            'direction' => $direction,
        ];
    }

    public function createPatient(array $input): array
    {
        $validation = $this->validatePatientData($input);
        if ($validation['errors']) {
            return ['success' => false, 'errors' => $validation['errors'], 'values' => $validation['values']];
        }
        try {
            $this->repo->create($validation['values']);
            return ['success' => true, 'errors' => [], 'values' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['email' => 'Email bệnh nhân đã tồn tại trong hệ thống.'], 'values' => $validation['values']];
        }
    }

    public function updatePatient(int $id, array $input): array
    {
        if (!$this->repo->findById($id)) {
            return ['success' => false, 'errors' => ['general' => 'Bệnh nhân không tồn tại.'], 'values' => $input];
        }
        $validation = $this->validatePatientData($input);
        if ($validation['errors']) {
            return ['success' => false, 'errors' => $validation['errors'], 'values' => $validation['values']];
        }
        try {
            $this->repo->update($id, $validation['values']);
            return ['success' => true, 'errors' => [], 'values' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['email' => 'Email bệnh nhân đã tồn tại trong hệ thống.'], 'values' => $validation['values']];
        }
    }

    public function deletePatient(int $id): array
    {
        if ($id <= 0) {
            return ['success' => false, 'errors' => ['general' => 'ID không hợp lệ.']];
        }
        $this->repo->delete($id);
        return ['success' => true, 'errors' => []];
    }

    public function findPatient(int $id): ?array
    {
        return $this->repo->findById($id);
    }

    public function getStats(): array
    {
        return [
            'newPatients' => $this->repo->countByStatus('new'),
            'bookedPatients' => $this->repo->countByStatus('booked'),
        ];
    }

    public function validatePatientData(array $input): array
    {
        $errors = [];
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $specialty = trim($input['specialty'] ?? 'general');
        $status = trim($input['status'] ?? 'new');
        $note = trim($input['note'] ?? '');

        if ($name === '' || mb_strlen($name) < 2) {
            $errors['name'] = 'Họ tên bệnh nhân phải có ít nhất 2 ký tự.';
        }
        if ($email === '') {
            $errors['email'] = 'Email không được để trống.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }
        if ($phone !== '' && !preg_match('/^[0-9+\-\s]{8,20}$/', $phone)) {
            $errors['phone'] = 'Số điện thoại chỉ gồm số, dấu +, dấu - và khoảng trắng.';
        }
        if (!in_array($specialty, $this->specialties, true)) {
            $errors['specialty'] = 'Chuyên khoa không hợp lệ.';
        }
        if (!in_array($status, $this->statuses, true)) {
            $errors['status'] = 'Trạng thái bệnh nhân không hợp lệ.';
        }
        if (mb_strlen($note) > 500) {
            $errors['note'] = 'Ghi chú tối đa 500 ký tự.';
        }

        return [
            'errors' => $errors,
            'values' => compact('name', 'email', 'phone', 'specialty', 'status', 'note'),
        ];
    }
}
