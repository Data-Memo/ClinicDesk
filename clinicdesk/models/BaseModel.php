<?php
/**
 * الكلاس الأساسي والمشترك لجميع النماذج (Abstract Base Model)
 */
abstract class BaseModel {
    protected $db;
    protected $table;

    public function __construct() {
        // جلب نسخة قاعدة البيانات الموحدة بنمط الـ Singleton
        $this->db = Database::getInstance();
    }

    /**
     * جلب سجل واحد بناءً على المعرف (ID)
     */
    public function find(int $id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        $result = $this->db->query($sql, "i", [$id]);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    /**
     * جلب جميع السجلات من الجدول
     */
    public function all() {
        $sql = "SELECT * FROM {$this->table}";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    /**
     * حذف سجل بناءً على المعرف (ID)
     */
    public function delete(int $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->query($sql, "i", [$id]);
    }
}