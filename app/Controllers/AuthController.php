<?php
class AuthController
{
    public function __construct(private AuthService $auth) {}

    public function login(): void
    {
        if (is_logged_in()) {
            redirect('/dashboard');
        }
        render('auth/login', ['title' => 'Login', 'errors' => [], 'old' => []]);
    }

    public function handleLogin(): void
    {
        $result = $this->auth->login($_POST['email'] ?? '', $_POST['password'] ?? '');
        if (!$result['success']) {
            render('auth/login', [
                'title' => 'Login',
                'errors' => $result['errors'],
                'old' => $result['old'],
            ]);
            return;
        }
        flash('success', 'Đăng nhập thành công. Session ID đã được regenerate sau login.');
        redirect('/dashboard');
    }

    public function logout(): void
    {
        logout_clean();
        session_name(app_config('session_name', 'CLINICLAB06SESSID'));
        session_start();
        flash('success', 'Đã đăng xuất sạch khỏi hệ thống.');
        redirect('/login');
    }
}
