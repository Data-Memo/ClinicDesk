<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class PatientController extends BaseController {
    private $db;

    public function __construct() {
        Auth::requireRole('patient');
        $this->db = Database::getInstance();
    }

    /**
     * عرض لوحة التحكم الرئيسية للمريض وسجل مواعيده الطبي
     */
    public function index() {
        $apptModel = new AppointmentModel();
        $role = Auth::user()['role'];
        $patientId = (int)Auth::user()['id'];

        $totalRecords = $apptModel->countAppointments($role, $patientId);
        $paginator = new Paginator($totalRecords, ITEMS_PER_PAGE);
        $appointments = $apptModel->getPaginatedAppointments($role, $patientId, $paginator->getOffset(), $paginator->getLimit());

        $this->view('patient/dashboard', [
            'title' => 'ملفي الطبي - ClinicDesk',
            'appointments' => $appointments,
            'paginator' => $paginator
        ]);
    }

    /**
     * تحميل ملف الوصفة الطبية (PDF) بأمان كامل وفحص ملكية المريض للمستند
     */
    public function downloadPrescription() {
        $apptId = isset($_GET['appt_id']) ? (int)$_GET['appt_id'] : 0;
        $patientId = (int)Auth::user()['id'];

        if ($apptId > 0) {
            $apptModel = new AppointmentModel();
            if ($apptModel->checkOwnership($apptId, $patientId)) {
                $sql = "SELECT file_path FROM prescriptions WHERE appointment_id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->bind_param("i", $apptId);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $filePath = __DIR__ . '/../storage/prescriptions/' . $row['file_path'];

                    if (file_exists($filePath)) {
                        header('Content-Description: File Transfer');
                        header('Content-Type: application/pdf');
                        header('Content-Disposition: attachment; filename="Prescription-#' . $apptId . '.pdf"');
                        header('Expires: 0');
                        header('Cache-Control: must-revalidate');
                        header('Pragma: public');
                        header('Content-Length: ' . filesize($filePath));
                        readfile($filePath);
                        exit;
                    } else {
                        die("خطأ: مستند الملف غير موجود على خادم النظام حالياً.");
                    }
                } else {
                    die("خطأ: لم يتم العثور على وصفة طبية مرفقة لهذا الموعد بعد.");
                }
            } else {
                http_response_code(403);
                die("خطأ أمني: غير مصرح لك بالوصول أو تحميل هذا المستند الطبي.");
            }
        }
        $this->redirect('patient/dashboard');
    }

    /**
     * عرض شاشة حجز موعد جديد ومعالجتها مع فحص منع التعارض الزمني - [جديد المرحلة 16]
     */
    public function bookAppointment() {
        $userModel = new UserModel();
        $apptModel = new AppointmentModel();
        $errors = [];

        // معالجة استقبال الطلب عند إرسال النموذج (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من توكين الحماية ضد ثغرات الـ CSRF
            if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
                http_response_code(403);
                die("خطأ أمني: طلب غير مصرح به (CSRF Token Invalid).");
            }

            // تنظيف المدخلات المستلمة لمنع ثغرات الـ XSS
            $inputs     = $this->sanitize($_POST);
            $doctorId   = isset($inputs['doctor_id']) ? (int)$inputs['doctor_id'] : 0;
            $apptDate   = $inputs['appt_date'] ?? '';
            $apptTime   = $inputs['appt_time'] ?? '';
            $reason     = $inputs['reason'] ?? '';
            $patientId  = (int)Auth::user()['id'];

            // 1. التحقق من اكتمال وتعبئة البيانات الأساسية الحيوية للطلب
            if ($doctorId <= 0) {
                $errors[] = "يرجى اختيار الطبيب المختص من قائمة أطباء العيادة.";
            }
            if (empty($apptDate)) {
                $errors[] = "تاريخ الحجز مطلوب ولا يمكن تركه فارغاً.";
            }
            if (empty($apptTime)) {
                $errors[] = "يرجى تحديد فترة / توقيت الحجز الكشفي المطلوب.";
            }

            // 2. التحقق من أن التاريخ المحجوز ليس تاريخاً قديماً أو سابقاً لليوم لحفظ منطقية النظام
            if (!empty($apptDate) && strtotime($apptDate) < strtotime(date('Y-m-d'))) {
                $errors[] = "تحذير: لا يمكنك حجز موعد طبي في تاريخ قديم مضى مسبقاً.";
            }

            // 3. الخوارزمية المركزية للمرحلة: فحص التعارض الزمني (Overlapping) لمنع الازدواجية
            if (empty($errors)) {
                if ($apptModel->hasConflict($doctorId, $apptDate, $apptTime)) {
                    $errors[] = "عذراً، هذا التوقيت محجوز مسبقاً لدى هذا الطبيب. يرجى اختيار ساعة أو تاريخ آخر.";
                }
            }

            // 4. إذا خلت الفحوصات من الأخطاء والتعارضات، يتم الإدراج بنجاح
            if (empty($errors)) {
                if ($apptModel->create($patientId, $doctorId, $apptDate, $apptTime, $reason)) {
                    $this->redirect('patient/dashboard?success=booked');
                } else {
                    $errors[] = "حدث خطأ غير متوقع أثناء معالجة الحجز، يرجى المحاولة لاحقاً.";
                }
            }
        }

        // جلب قائمة الأطباء الفعليين من قاعدة البيانات لتغذية حقل الاختيار (Select Box)
        $doctors = $userModel->getActiveDoctors();

        $this->view('patient/book_appointment', [
            'title' => 'حجز موعد طبي جديد - ClinicDesk',
            'doctors' => $doctors,
            'errors' => $errors
        ]);
    }
}