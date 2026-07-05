<?php
class PublicPatientService
{
    public function __construct(private PatientService $patients) {}

    public function storePublicLead(array $input): array
    {
        if (!empty(trim($input['website'] ?? ''))) {
            return ['success' => false, 'errors' => ['general' => 'Request bị từ chối vì phát hiện honeypot spam.'], 'values' => $input];
        }

        $last = (int)($_SESSION['last_public_patient_submit_at'] ?? 0);
        $limit = (int)app_config('rate_limit_seconds', 5);
        if ($last > 0 && time() - $last < $limit) {
            return ['success' => false, 'errors' => ['general' => "Bạn gửi form quá nhanh. Vui lòng thử lại sau {$limit} giây."], 'values' => $input];
        }

        $input['status'] = 'new';
        $result = $this->patients->createPatient($input);
        if ($result['success']) {
            $_SESSION['last_public_patient_submit_at'] = time();
        }
        return $result;
    }
}
