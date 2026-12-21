<?php
class Auth
{
    public static function csrf()
    {
        return $_SESSION["csrf"] ?? ($_SESSION["csrf"] = bin2hex(random_bytes(32)));
    }

    public static function csrfField()
    {
        return '<input type="hidden" name="csrf" value="' . self::csrf() . '">';
    }

    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /lab10_php_oop/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>
