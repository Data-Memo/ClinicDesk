<?php
require_once __DIR__ . '/BaseModel.php';

class DoctorModel extends BaseModel {
    protected $table = 'doctors';

    /**
     * جلب جميع الأطباء مع تخصصاتهم وبياناتهم الشخصية
     */
    public function getDoctorsWithDetails(): array {
        $sql = "SELECT d.id as doctor_id, u.name as doctor_name, s.name as specialization, d.consultation_fee, d.available_days 
                FROM {$this->table} d
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                WHERE u.is_active = 1";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    /**
     * جلب بيانات طبيب محدد بواسطة معرّف المستخدم (User ID)
     */
    public function findByUserId(int $user_id) {
        $sql = "SELECT d.*, u.name, u.email, u.phone, s.name as specialization_name 
                FROM {$this->table} d
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                WHERE d.user_id = ? LIMIT 1";
        $result = $this->db->query($sql, "i", [$user_id]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    /**
     * ربط مستخدم حالي كطبيب وإضافة معلومات العيادة الخاصة به
     */
    public function create(array $data): bool {
        $sql = "INSERT INTO {$this->table} (user_id, specialization_id, bio, consultation_fee, available_days) 
                VALUES (?, ?, ?, ?, ?)";
        $types = "iidss";
        $params = [
            $data['user_id'],
            $data['specialization_id'],
            $data['bio'] ?? null,
            $data['consultation_fee'],
            $data['available_days'] // نص مفصول بفاصلة مثل: "Sun,Mon,Tue"
        ];
        return $this->db->query($sql, $types, $params);
    }
}