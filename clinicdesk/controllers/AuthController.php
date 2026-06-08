<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController extends BaseController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    /**
     * عرض صفحة تسجيل الدخول الموحدة
     */
    public function showLogin() {
        // إذا كان المستخدم مسجلاً دخوله بالفعل، نقوم بتوجيهه للوحة تحكمه مباشرة
        if (Auth::check()) {
            $this->redirectToDashboard(Auth::user()['role']);
        }

        // عرض صفحة الدخول دون تضمينLayout لوحة التحكم الثابتة (بدون هيدر وسايدبار العيادة)
        $this->view('auth/login', ['title' => 'تسجيل الدخول - ClinicDesk'], false);
    }

    /**
     * معالجة البيانات القادمة من نموذج تسجيل الدخول (POST)
     */
    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        // 1. التحقق الصارم من توكين الـ CSRF لحماية الطلب من التزوير عبر المواقع
        if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
            http_response_code(403);
            die("خطأ أمني: طلب غير مصرح به (CSRF Token Invalid).");
        }

        // 2. تعقيم وتنظيف المدخلات ضد هجمات الـ XSS
        $inputs = $this->sanitize($_POST);
        $email = $inputs['email'] ?? '';
        $password = $inputs['password'] ?? '';
        $errors = [];

        // 3. التحقق الأولي من الحقول
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "يرجى إدخال بريد إلكتروني صحيح.";
        }
        if (empty($password)) {
            $errors[] = "يرجى إدخال كلمة المرور.";
        }

        if (empty($errors)) {
            // 4. البحث عن المستخدم في قاعدة البيانات
            $user = $this->userModel->findByEmail($email);

            if ($user) {
                // 5. فحص حالة الحساب (هل تم تعطيله من قبل المسؤول؟)
                if ((int)$user['is_active'] !== 1) {
                    $errors[] = "هذا الحساب معطل حالياً. يرجى مراجعة إدارة العيادة.";
                } 
                // 6. التحقق الآمن من تطابق كلمة المرور المشفرة
                elseif (password_verify($password, $user['password'])) {
                    
                    // تسجيل الدخول الآمن وتجديد معرف الجلسة
                    Auth::login($user);
                    
                    // التوجيه التلقائي بحسب الدور للوحة التحكم المناسبة
                    $this->redirectToDashboard($user['role']);
                } else {
                    $errors[] = "بيانات الاعتماد المدخلة غير صحيحة.";
                }
            } else {
                $errors[] = "بيانات الاعتماد المدخلة غير صحيحة.";
            }
        }

        // في حال وجود أخطاء، نعيد العرض لصفحة تسجيل الدخول مع تمرير الأخطاء للمستخدم
        $this->view('auth/login', [
            'title' => 'تسجيل الدخول - ClinicDesk',
            'errors' => $errors,
            'old_email' => $email
        ], false);
    }

    /**
     * تسجيل الخروج الآمن وتدمير الجلسة
     */
    public function handleLogout() {
        Auth::logout();
        $this->redirect('login');
    }

    /**
     * دالة مساعدة لتوجيه المستخدمين بحسب أدوارهم بعد الدخول
     */
    private function redirectToDashboard(string $role) {
        switch ($role) {
            case 'admin':
                $this->redirect('admin/dashboard');
                break;
            case 'doctor':
                $this->redirect('doctor/dashboard');
                break;
            case 'patient':
                $this->redirect('patient/dashboard');
                break;
            default:
                $this->redirect('login');
                break;
        }
    }
}