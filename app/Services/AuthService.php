<?php
class AuthService
{
    public function __construct(private UserRepository $users) {}

    public function login(string $email, string $password): array
    {
        $email = trim($email);
        $errors = [];
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email đăng nhập không hợp lệ.';
        }
        if ($password === '') {
            $errors['password'] = 'Vui lòng nhập mật khẩu.';
        }
        if ($errors) {
            return ['success' => false, 'errors' => $errors, 'old' => ['email' => $email]];
        }

        $user = $this->users->findActiveByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return [
                'success' => false,
                'errors' => ['general' => 'Email hoặc mật khẩu không đúng.'],
                'old' => ['email' => $email],
            ];
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['login_at'] = date('Y-m-d H:i:s');
        $_SESSION['last_activity'] = time();

        return ['success' => true, 'errors' => [], 'old' => []];
    }
}
