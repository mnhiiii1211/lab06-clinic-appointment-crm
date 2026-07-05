<?php
class HealthController
{
    public function __construct(private PDO $db) {}

    public function index(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $dbStatus = 'down';
        try {
            $this->db->query('SELECT 1');
            $dbStatus = 'connected';
        } catch (Throwable $e) {
            log_error($e);
        }
        echo json_encode([
            'app' => 'Clinic Appointment CRM',
            'status' => 'ok',
            'database' => $dbStatus,
            'session_name' => session_name(),
            'debug' => (bool)app_config('debug', false),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
