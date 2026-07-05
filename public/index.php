<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

$GLOBALS['appConfig'] = require BASE_PATH . '/config/app.php';
$dbConfig = require BASE_PATH . '/config/database.php';

require BASE_PATH . '/app/Core/helpers.php';

session_name(app_config('session_name', 'CLINICLAB06SESSID'));
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

spl_autoload_register(function (string $class): void {
    foreach (['Core', 'Controllers', 'Services', 'Repositories'] as $dir) {
        $file = BASE_PATH . '/app/' . $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

try {
    $db = Database::connect($dbConfig);

    $userRepository = new UserRepository($db);
    $patientRepository = new PatientRepository($db);
    $appointmentRepository = new AppointmentRepository($db);

    $authService = new AuthService($userRepository);
    $patientService = new PatientService($patientRepository);
    $publicPatientService = new PublicPatientService($patientService);
    $appointmentService = new AppointmentService($appointmentRepository);

    $container = [
        HomeController::class => new HomeController(),
        AuthController::class => new AuthController($authService),
        DashboardController::class => new DashboardController($patientService, $appointmentService),
        PublicPatientController::class => new PublicPatientController($publicPatientService),
        PatientController::class => new PatientController($patientService),
        AppointmentController::class => new AppointmentController($appointmentService),
        HealthController::class => new HealthController($db),
    ];

    $router = new Router();
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/login', [AuthController::class, 'login']);
    $router->post('/login', [AuthController::class, 'handleLogin']);
    $router->post('/logout', [AuthController::class, 'logout']);
    $router->get('/dashboard', [DashboardController::class, 'index']);

    $router->get('/public-patients/create', [PublicPatientController::class, 'create']);
    $router->post('/public-patients', [PublicPatientController::class, 'store']);

    $router->get('/patients', [PatientController::class, 'index']);
    $router->get('/patients/create', [PatientController::class, 'create']);
    $router->post('/patients/store', [PatientController::class, 'store']);
    $router->get('/patients/edit', [PatientController::class, 'edit']);
    $router->post('/patients/update', [PatientController::class, 'update']);
    $router->post('/patients/delete', [PatientController::class, 'delete']);

    $router->get('/appointments', [AppointmentController::class, 'index']);
    $router->get('/appointments/create', [AppointmentController::class, 'create']);
    $router->post('/appointments/store', [AppointmentController::class, 'store']);
    $router->get('/appointments/edit', [AppointmentController::class, 'edit']);
    $router->post('/appointments/update', [AppointmentController::class, 'update']);
    $router->post('/appointments/delete', [AppointmentController::class, 'delete']);

    $router->get('/health', [HealthController::class, 'index']);

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $router->dispatch($method, $path, $container);
} catch (Throwable $e) {
    log_error($e);
    http_response_code(500);
    if (app_config('debug', false)) {
        echo '<pre>' . e($e->getMessage()) . '</pre>';
        exit;
    }
    render('errors/500', ['title' => 'Internal Server Error']);
}
