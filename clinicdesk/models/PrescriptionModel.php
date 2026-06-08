<?php
require_once __DIR__ . '/BaseModel.php';

class PrescriptionModel extends BaseModel {
    protected $table = 'prescriptions';

    /**
     * إضافة وصفة طبية جديدة لطلب مكتمل
     */
    public function create(array $data): bool {
        $sql = "INSERT INTO {$this->table} (appointment_id, diagnosis, medications, notes, file_path) 
                VALUES (?, ?, ?, ?, ?)";
        return $this->db->query($sql, "issss", [
            $data['appointment_id'],
            $data['diagnosis'],
            $data['medications'],
            $data['notes'] ?? null,
            $data['file_path'] ?? null
        ]);
    }

    /**
     * جلب تفاصيل الوصفة الطبية بناءً على معرف الموعد
     */
    public function findByAppointmentId(int $appointment_id) {
        $sql = "SELECT pr.*, a.appt_date, p.name as patient_name, u_d.name as doctor_name 
                FROM {$this->table} pr
                JOIN appointments a ON pr.appointment_id = a.id
                JOIN users p ON a.patient_id = p.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users u_d ON d.user_id = u_d.id
                WHERE pr.appointment_id = ? LIMIT 1";
        
        $result = $this->db->query($sql, "i", [$appointment_id]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    /**
     * فحص ملكية الوصفة (مهم جداً أمنياً لحماية التحميل)
     * للتأكد من أن المريض المطلب هو صاحب الموعد الفعلي للوصفة
     */
    public function checkPrescriptionOwnership(int $prescription_id, int $user_id, string $role): bool {
        if ($role === 'admin') return true; // المسؤول يملك الصلاحية للعرض (وليس التحميل المباشر للملف كأصل أمني)

        if ($role === 'doctor') {
            $sql = "SELECT pr.id FROM {$this->table} pr
                    JOIN appointments a ON pr.appointment_id = a.id
                    JOIN doctors d ON a.doctor_id = d.id
                    WHERE pr.id = ? AND d.user_id = ? LIMIT 1";
            $result = $this->db->query($sql, "ii", $prescription_id, $user_id);
        } else { // patient
            $sql = "SELECT pr.id FROM {$this->table} pr
                    JOIN appointments a ON pr.appointment_id = a.id
                    WHERE pr.id = ? AND a.patient_id = ? LIMIT 1";
            $result = $this->db->query($sql, "ii", [$prescription_id, $user_id]);
        }

        return ($result && $result->num_rows > 0);
    }
}