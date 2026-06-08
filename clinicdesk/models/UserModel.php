<?php
require_once __DIR__ . '/BaseModel.php';

class UserModel extends BaseModel {
    protected $table = 'users';

    /**
     * البحث عن مستخدم بواسطة بريده الإلكتروني (مهم لعملية تسجيل الدخول)
     */
    public function findByEmail(string $email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1";
        $result = $this->db->query($sql, "s", [$email]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    /**
     * جلب المستخدمين مع ميزة الـ Pagination (تقسيم الصفحات) لطلب الأدمن
     */
    public function getPaginatedUsers(int $offset, int $limit): array {
        $sql = "SELECT id, name, email, role, phone, is_active, created_at 
                FROM {$this->table} 
                ORDER BY id DESC 
                LIMIT ? OFFSET ?";
        $result = $this->db->query($sql, "ii", [$limit, $offset]);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    /**
     * إرجاع العدد الإجمالي للمستخدمين (لحساب عدد الصفحات في الـ Paginator)
     */
    public function countAll(): int {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->db->query($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return (int)$row['total'];
        }
        return 0;
    }

    /**
     * إنشاء مستخدم جديد (مع تشفير كلمة المرور بـ BCRYPT وزيادة الـ Cost)
     */
    public function create(array $data): int|bool {
        $hashed_password = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        
        $sql = "INSERT INTO {$this->table} (name, email, password, role, phone, is_active) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $types = "sssssi";
        $params = [
            $data['name'],
            $data['email'],
            $hashed_password,
            $data['role'],
            $data['phone'] ?? null,
            $data['is_active'] ?? 1
        ];

        if ($this->db->query($sql, $types, $params)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * تحديث حالة الحساب (تفعيل / تعطيل) المطلوب من الأدمن
     */
    public function toggleStatus(int $id, int $status): bool {
        $sql = "UPDATE {$this->table} SET is_active = ? WHERE id = ?";
        return $this->db->query($sql, "ii", [$status, $id]);
    }
}