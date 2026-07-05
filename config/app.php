<?php
return [
    'name' => 'Clinic Appointment CRM',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),
    'base_url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
    'session_name' => 'CLINICLAB06SESSID',
    'idle_timeout' => (int)($_ENV['APP_IDLE_TIMEOUT'] ?? 900),
    'rate_limit_seconds' => 5,
];
