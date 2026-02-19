<?php
// controllers/AuthController.php
// Placeholder for authentication-related controller actions
class AuthController {
    public static function logout()
    {
        // bootstrap should have started the session
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
