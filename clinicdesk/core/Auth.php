<?php
/**
 * كلاس إدارة الجلسات، المصادقة والصلاحيات (Role-Based Access Control)
 */
class Auth {
    
    // التحقق هل المستخدم قام بتسجيل الدخول أم لا
    public static function check(): bool {
        return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
    }

    // إرجاع بيانات المستخدم الحالي المخزنة في الجلسة
    public static function user() {
        if (self::check()) {
            return [
                'id'    => $_SESSION['user_id'],
                'name'  => $_SESSION['user_name'],
                'email' => $_SESSION['user_email'],
                'role'  => $_SESSION['user_role']
            ];
        }
        return null;
    }

    // فرض حظر على الضيوف وتحويلهم لصفحة الدخول
    public static function guest() {
        if (!self::check()) {
            header('Location: ' . BASE_URL . 'login');
            exit;
        }
    }

    // التحقق من دور المستخدم وحماية الروابط بحسب الأدوار المطلوبة
    public static function requireRole(string $role) {
        // أولاً تأكيد تسجيل الدخول
        self::guest();

        // ثانياً تأكيد تطابق الدور أو حظره بـ 403 Forbidden
        if ($_SESSION['user_role'] !== $role) {
            http_response_code(403);
            die("<h1>403 Forbidden - ليس لديك صلاحية للوصول إلى هذه الصفحة.</h1>");
        }
    }

    // دالة إنشاء الجلسة بأمان بعد نجاح تسجيل الدخول
    public static function login(array $user): bool {
        // حماية ضد ثغرة Session Fixation عن طريق تجديد معرف الجلسة بالكامل
        session_regenerate_id(true);

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role'];
        
        return true;
    }

    // تسجيل الخروج وتدمير الجلسة بالكامل وتنظيف الكوكيز
    public static function logout() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }
}