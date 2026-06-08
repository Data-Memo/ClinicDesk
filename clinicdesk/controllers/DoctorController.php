<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/AppointmentModel.php';

class DoctorController extends BaseController {
    private $db;

    public function __construct() {
        // تأكيد أن المستخدم الحالي يحمل دور طبيب (Doctor) قبل تنفيذ أي إجراء
        Auth::requireRole('doctor');
        $this->db = Database::getInstance();
    }

    /**
     * عرض لوحة التحكم الرئيسية للطبيب وجدول مواعيده الخاصة
     */
    public function index() {
        $apptModel = new AppointmentModel();
        $role = Auth::user()['role'];
        $doctorId = (int)Auth::user()['id'];

        $totalRecords = $apptModel->countAppointments($role, $doctorId);
        $paginator = new Paginator($totalRecords, ITEMS_PER_PAGE);
        $appointments = $apptModel->getPaginatedAppointments($role, $doctorId, $paginator->getOffset(), $paginator->getLimit());

        $this->view('doctor/dashboard', [
            'title' => 'لوحة تحكم الطبيب - ClinicDesk',
            'appointments' => $appointments,
            'paginator' => $paginator
        ]);
    }

    /**
     * تحديث حالة الموعد (تأكيد / إكمال / إلغاء) مع فحص الملكية الأمنية
     */
    public function updateStatus() {
        $apptId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $newStatus = isset($_GET['status']) ? $_GET['status'] : '';
        $doctorId = (int)Auth::user()['id'];

        $allowedStatuses = ['confirmed', 'completed', 'cancelled'];
        if ($apptId > 0 && in_array($newStatus, $allowedStatuses)) {
            $apptModel = new AppointmentModel();

            // Ownership Check
            if ($apptModel->checkOwnership($apptId, $doctorId)) {
                $apptModel->updateStatus($apptId, $newStatus);
                $this->redirect('doctor/dashboard?success=status_updated');
            } else {
                http_response_code(403);
                die("خطأ أمني: غير مصرح لك بتعديل هذا الموعد.");
            }
        }
        $this->redirect('doctor/dashboard');
    }

    /**
     * معالجة واجهة ورفع ملف الوصفة الطبية الآمنة
     */
    public function addPrescription() {
        $apptId = isset($_GET['appt_id']) ? (int)$_GET['appt_id'] : (isset($_POST['appointment_id']) ? (int)$POST['appointment_id'] : 0);
        $doctorId = (int)Auth::user()['id'];
        $errors = [];

        $apptModel = new AppointmentModel();
        
        // التحقق الأمني: هل هذا الموعد يخص الطبيب الحالي فعلاً؟ وهل حالته "مكتملة completed"؟
        if ($apptId <= 0 || !$apptModel->checkOwnership($apptId, $doctorId)) {
            http_response_code(403);
            die("خطأ أمني: الموعد غير موجود أو لا تملكه.");
        }

        $appointment = $apptModel->find($apptId);
        if ($appointment['status'] !== 'completed') {
            $this->redirect('doctor/dashboard?error=not_completed_yet');
        }

        // معالجة الرفع الفعلي عند ضغط زر الحفظ وإرسال الـ POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من توكين الحماية CSRF
            if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
                http_response_code(403);
                die("خطأ أمني: CSRF Token غير صالح.");
            }

            $notes = $this->sanitize($_POST['notes'] ?? '');

            // فحص وجود الملف المرفوع وبدون أخطاء رفع هيكلية
            if (isset($_FILES['prescription_file']) && $_FILES['prescription_file']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['prescription_file']['tmp_name'];
                $fileName    = $_FILES['prescription_file']['name'];
                $fileSize    = $_FILES['prescription_file']['size'];
                
                // 1. فحص الامتداد نظرياً وحذراً
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                if ($fileExtension !== 'pdf') {
                    $errors[] = "نوع الملف غير مدعوم، يجب رفع الوصفة بصيغة PDF فقط.";
                }

                // 2. فحص محتوى الـ MIME-Type الفعلي والموثوق للملف (وليس الامتداد الخارجي فقط)
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $fileTmpPath);
                finfo_close($finfo);

                if ($mimeType !== 'application/pdf') {
                    $errors[] = "فحص الحماية: محتوى الملف ليس ملف PDF حقيقي وعالي الأمان.";
                }

                // 3. فحص الحجم (الحد الأقصى 2 ميجابايت)
                if ($fileSize > 2 * 1024 * 1024) {
                    $errors[] = "حجم الملف كبير جداً، الحد الأقصى المسموح به هو 2 ميجابايت.";
                }

                if (empty($errors)) {
                    // 4. إنشاء مجلد التخزين الآمن إن لم يكن موجوداً مسبقاً
                    $uploadUploadDir = __DIR__ . '/../storage/prescriptions/';
                    if (!is_dir($uploadUploadDir)) {
                        mkdir($uploadUploadDir, 0755, true);
                    }

                    // 5. التسمية العشوائية المعزولة لتفادي أي ثغرات تخمين أو استبدال ملفات
                    $newFileName = bin2hex(random_bytes(16)) . '.pdf';
                    $dest_path = $uploadUploadDir . $newFileName;

                    // نقل الملف من المجلد المؤقت للسيرفر إلى مجلد التخزين الدائم للمشروع
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        
                        // إدراج السجل برمجياً داخل جدول الماي سيكويل الآمن
                        $sql = "INSERT INTO prescriptions (appointment_id, doctor_notes, file_path) VALUES (?, ?, ?)";
                        $stmt = $this->db->prepare($sql);
                        $stmt->bind_param("iss", $apptId, $notes, $newFileName);
                        
                        if ($stmt->execute()) {
                            $this->redirect('doctor/dashboard?success=prescription_added');
                        } else {
                            $errors[] = "حدث خطأ أثناء حفظ بيانات الوصفة في قاعدة البيانات.";
                        }
                    } else {
                        $errors[] = "فشل في حفظ الملف المرفوع داخل خادم النظام.";
                    }
                }
            } else {
                $errors[] = "يرجى اختيار ملف الوصفة الطبية المعتمد بصيغة PDF لرفعه.";
            }
        }

        // عرض واجهة الرفع المخصصة
        $this->view('doctor/add_prescription', [
            'title' => 'إضافة وصفة طبية جديدة - ClinicDesk',
            'appointment' => $appointment,
            'errors' => $errors
        ]);
    }
}