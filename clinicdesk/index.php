<?php
/**
 * ClinicDesk - Front Controller (الملف الموحد والمحدث بالكامل)
 * نقطة الانطلاق المركزية لجميع طلبات ومسارات النظام
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 0,
        'cookie_secure'   => false,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict'
    ]);
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Paginator.php';

$route = isset($_GET['route']) ? rtrim($_GET['route'], '/') : '';

switch ($route) {

    // ==========================================
    // أولاً: مسارات نظام تسجيل الدخول والمصادقة
    // ==========================================
    case '':
    case 'login':
        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->handleLogin();
        } else {
            $authController->showLogin();
        }
        break;

    case 'logout':
        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        $authController->handleLogout();
        break;

    // ==========================================
    // ثانياً: مسارات لوحة تحكم المسؤول (Admin)
    // ==========================================
    case 'admin/dashboard':
        require_once __DIR__ . '/controllers/AdminController.php';
        $adminController = new AdminController();
        $adminController->index();
        break;

    case 'admin/users':
        Auth::requireRole('admin');
        require_once __DIR__ . '/controllers/AdminController.php';
        $adminController = new AdminController();
        if (isset($_GET['action']) && $_GET['action'] === 'toggle') {
            $adminController->toggleUserStatus();
        } else {
            $adminController->usersList();
        }
        break;

    case 'admin/specializations':
        Auth::requireRole('admin');
        require_once __DIR__ . '/controllers/AdminController.php';
        $adminController = new AdminController();
        if (isset($_GET['action']) && $_GET['action'] === 'delete') {
            $adminController->deleteSpecialization();
        } else {
            $adminController->specializationsIndex();
        }
        break;

    case 'admin/appointments':
        Auth::requireRole('admin');
        require_once __DIR__ . '/controllers/AdminController.php';
        $adminController = new AdminController();
        $adminController->appointmentsList();
        break;

    // ==========================================
    // ثالثاً: مسارات لوحة تحكم الطبيب (Doctor)
    // ==========================================
    case 'doctor/dashboard':
        Auth::requireRole('doctor');
        require_once __DIR__ . '/controllers/DoctorController.php';
        $doctorController = new DoctorController();
        $doctorController->index();
        break;

    case 'doctor/appointments/update':
        Auth::requireRole('doctor');
        require_once __DIR__ . '/controllers/DoctorController.php';
        $doctorController = new DoctorController();
        $doctorController->updateStatus();
        break;

    case 'doctor/prescriptions/add':
        Auth::requireRole('doctor');
        require_once __DIR__ . '/controllers/DoctorController.php';
        $doctorController = new DoctorController();
        $doctorController->addPrescription();
        break;

    // ==========================================
    // رابعاً: مسارات لوحة تحكم المريض (Patient)
    // ==========================================
    case 'patient/dashboard':
        Auth::requireRole('patient');
        require_once __DIR__ . '/controllers/PatientController.php';
        $patientController = new PatientController();
        $patientController->index();
        break;

    case 'patient/prescriptions/download':
        Auth::requireRole('patient');
        require_once __DIR__ . '/controllers/PatientController.php';
        $patientController = new PatientController();
        $patientController->downloadPrescription();
        break;

    case 'patient/appointments/book':
        Auth::requireRole('patient');
        require_once __DIR__ . '/controllers/PatientController.php';
        $patientController = new PatientController();
        $patientController->bookAppointment();
        break;

    // ==========================================
    // خامساً: معالجة الأخطاء (404 Not Found)
    // ==========================================
    default:
        http_response_code(404);
        echo "<div style='text-align:center; margin-top:100px; font-family:sans-serif;'>";
        echo "<h1 style='font-size: 50px; color: #dc3545;'>404</h1>";
        echo "<h2>الصفحة المطلوبة غير موجودة!</h2>";
        echo "<p>يرجى التأكد من الرابط أو العودة إلى <a href='" . BASE_URL . "login'>صفحة الدخول</a>.</p>";
        echo "</div>";
        break;
}