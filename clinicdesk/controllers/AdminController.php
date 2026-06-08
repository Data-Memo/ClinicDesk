<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/SpecializationModel.php';

class AdminController extends BaseController {
    private $db;

    public function __construct() {
        // تأكيد أن المستخدم الحالي مسؤول (Admin) قبل تنفيذ أي دالة داخل الكلاس
        Auth::requireRole('admin');
        $this->db = Database::getInstance();
    }

    /**
     * عرض الصفحة الرئيسية للوحة تحكم المسؤول (Dashboard) - المرحلة 9
     */
    public function index() {
        $stats = [
            'total_users'     => $this->getRecordCount('users'),
            'total_doctors'   => $this->getRecordCount('doctors'),
            'total_patients'  => $this->getRecordCount('users', "WHERE role = 'patient'"),
            'total_appts'     => $this->getRecordCount('appointments'),
            'pending_appts'   => $this->getRecordCount('appointments', "WHERE status = 'pending'"),
            'completed_appts' => $this->getRecordCount('appointments', "WHERE status = 'completed'")
        ];

        $this->view('admin/dashboard', [
            'title' => 'لوحة الإحصائيات العامة - ClinicDesk',
            'stats' => $stats
        ]);
    }

    /**
     * عرض قائمة المستخدمين مع ميزة تقسيم الصفحات (Pagination) - المرحلة 10
     */
    public function usersList() {
        $userModel = new UserModel();
        $totalRecords = $userModel->countAll();
        $paginator = new Paginator($totalRecords, ITEMS_PER_PAGE);
        $users = $userModel->getPaginatedUsers($paginator->getOffset(), $paginator->getLimit());

        $this->view('admin/users', [
            'title' => 'إدارة المستخدمين - ClinicDesk',
            'users' => $users,
            'paginator' => $paginator
        ]);
    }

    /**
     * دالة تفعيل أو تعطيل حساب المستخدم (Toggle Status) - المرحلة 10
     */
    public function toggleUserStatus() {
        $userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $currentStatus = isset($_GET['status']) ? (int)$_GET['status'] : 1;

        if ($userId === (int)Auth::user()['id']) {
            $this->redirect('admin/users?error=self_deactivation');
        }

        if ($userId > 0) {
            $userModel = new UserModel();
            $newStatus = ($currentStatus === 1) ? 0 : 1;
            $userModel->toggleStatus($userId, $newStatus);
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $this->redirect('admin/users?page=' . $page);
    }

    /**
     * إدارة التخصصات الطبية (استعرض، إضافة، تعديل) - المرحلة 11
     */
    public function specializationsIndex() {
        $specModel = new SpecializationModel();
        $errors = [];
        $editData = null;

        if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
            $editData = $specModel->find((int)$_GET['id']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
                http_response_code(403);
                die("خطأ أمني: طلب غير مصرح به (CSRF Token Invalid).");
            }

            $inputs = $this->sanitize($_POST);
            $name = $inputs['name'] ?? '';
            $id = isset($inputs['id']) ? (int)$inputs['id'] : 0;

            if (empty($name)) {
                $errors[] = "اسم التخصص الطبي مطلوب ولا يمكن تركه فارغاً.";
            }

            if (empty($errors)) {
                if ($id > 0) {
                    if ($specModel->update($id, $name)) {
                        $this->redirect('admin/specializations?success=updated');
                    } else {
                        $errors[] = "حدث خطأ أو أن اسم التخصص موجود مسبقاً.";
                    }
                } else {
                    if ($specModel->create($name)) {
                        $this->redirect('admin/specializations?success=created');
                    } else {
                        $errors[] = "اسم التخصص الطبي مسجل في النظام مسبقاً.";
                    }
                }
            }
        }

        $specializations = $specModel->all();

        $this->view('admin/specializations', [
            'title' => 'إدارة التخصصات الطبية - ClinicDesk',
            'specializations' => $specializations,
            'errors' => $errors,
            'editData' => $editData
        ]);
    }

    /**
     * حذف تخصص طبي مع الالتزام بقيود قاعدة البيانات - المرحلة 11
     */
    public function deleteSpecialization() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $specModel = new SpecializationModel();
            if ($specModel->delete($id)) {
                $this->redirect('admin/specializations?success=deleted');
            } else {
                $this->redirect('admin/specializations?error=has_doctors');
            }
        }
        $this->redirect('admin/specializations');
    }

    /**
     * استعراض كافة مواعيد العيادة للمسؤول مع الـ Pagination - المرحلة 12 (جديد)
     */
    public function appointmentsList() {
        $apptModel = new AppointmentModel();
        
        // جلب الدور والمعرف من الجلسة (لأنه كلاس موديل عام، نمرر له 'admin' ومعرف الآدمن)
        $role = Auth::user()['role'];
        $userId = (int)Auth::user()['id'];

        // 1. حساب إجمالي المواعيد المتاحة في جدول النظام
        $totalRecords = $apptModel->countAppointments($role, $userId);

        // 2. إنشاء كائن الـ Paginator وتحديد الحد الأقصى للصفحة
        $paginator = new Paginator($totalRecords, ITEMS_PER_PAGE);

        // 3. جلب بيانات المواعيد المخصصة للصفحة الحالية من قاعدة البيانات
        $appointments = $apptModel->getPaginatedAppointments($role, $userId, $paginator->getOffset(), $paginator->getLimit());

        // 4. عرض واجهة المواعيد وتمرير المصفوفات لها
        $this->view('admin/appointments', [
            'title' => 'سجل المواعيد العام - ClinicDesk',
            'appointments' => $appointments,
            'paginator' => $paginator
        ]);
    }

    /**
     * دالة مساعدة لجلب عدد السجلات بشكل آمن
     */
    private function getRecordCount(string $table, string $condition = ""): int {
        $sql = "SELECT COUNT(*) as total FROM " . $table . " " . $condition;
        $result = $this->db->query($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return (int)$row['total'];
        }
        return 0;
    }
}