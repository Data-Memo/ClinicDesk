<?php
class AppointmentModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * جلب إجمالي عدد المواعيد بناءً على دور المستخدم الحالي (لدعم الـ Pagination)
     */
    public function countAppointments(string $role, int $userId): int {
        $sql = "SELECT COUNT(*) as total FROM appointments";
        if ($role === 'doctor') {
            $sql .= " WHERE doctor_id = " . $userId;
        } elseif ($role === 'patient') {
            $sql .= " WHERE patient_id = " . $userId;
        }

        $result = $this->db->query($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return (int)$row['total'];
        }
        return 0;
    }

    /**
     * جلب المواعيد مقسمة إلى صفحات ومع دمج الجداول (Joins) لجلب الأسماء والتخصصات
     */
    public function getPaginatedAppointments(string $role, int $userId, int $offset, int $limit): array {
        $sql = "SELECT a.*, 
                       p.name as patient_name, 
                       d.name as doctor_name, 
                       s.name as specialization
                FROM appointments a
                JOIN users p ON a.patient_id = p.id
                JOIN users d ON a.doctor_id = d.id
                JOIN doctors doc_det ON d.id = doc_det.user_id
                JOIN specializations s ON doc_det.specialization_id = s.id";

        if ($role === 'doctor') {
            $sql .= " WHERE a.doctor_id = " . $userId;
        } elseif ($role === 'patient') {
            $sql .= " WHERE a.patient_id = " . $userId;
        }

        $sql .= " ORDER BY a.appt_date DESC, a.appt_time ASC LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $appointments = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $appointments[] = $row;
            }
        }
        return $appointments;
    }

    /**
     * التحقق من ملكية الموعد (Ownership Check) لضمان الأمان الصارم للمساق
     */
    public function checkOwnership(int $apptId, int $userId): bool {
        $sql = "SELECT id FROM appointments WHERE id = ? AND (doctor_id = ? OR patient_id = ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $apptId, $userId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return ($result && $result->num_rows > 0);
    }

    /**
     * جلب بيانات موعد واحد محدد
     */
    public function find(int $id): ?array {
        $sql = "SELECT a.*, p.name as patient_name FROM appointments a 
                JOIN users p ON a.patient_id = p.id WHERE a.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
    }

    /**
     * تحديث حالة الموعد
     */
    public function updateStatus(int $id, string $status): bool {
        $sql = "UPDATE appointments SET status = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    /**
     * فحص التعارض الزمني المتداخل (Overlapping Check) - [جديد المرحلة 16]
     * يبحث إذا كان الطبيب لديه حجز مؤكد أو معلق في نفس التاريخ والوقت المحددين
     */
    public function hasConflict(int $doctorId, string $date, string $time): bool {
        $sql = "SELECT id FROM appointments 
                WHERE doctor_id = ? AND appt_date = ? AND appt_time = ? 
                AND status IN ('pending', 'confirmed')";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iss", $doctorId, $date, $time);
        $stmt->execute();
        $result = $stmt->get_result();
        return ($result && $result->num_rows > 0);
    }

    /**
     * إنشاء وحفظ حجز موعد جديد في قاعدة البيانات - [جديد المرحلة 16]
     */
    public function create(int $patientId, int $doctorId, string $date, string $time, string $reason): bool {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, reason, status) 
                VALUES (?, ?, ?, ?, ?, 'pending')";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iisss", $patientId, $doctorId, $date, $time, $reason);
        return $stmt->execute();
    }
}