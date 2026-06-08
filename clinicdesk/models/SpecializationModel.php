<?php
require_once __DIR__ . '/BaseModel.php';

class SpecializationModel extends BaseModel {
    protected $table = 'specializations';

    /**
     * إضافة تخصص طبي جديد مع منع التكرار
     */
    public function create(string $name): bool {
        $sql = "INSERT INTO {$this->table} (name) VALUES (?)";
        return $this->db->query($sql, "s", [$name]);
    }

    /**
     * تحديث اسم التخصص
     */
    public function update(int $id, string $name): bool {
        $sql = "UPDATE {$this->table} SET name = ? WHERE id = ?";
        return $this->db->query($sql, "si", [$name, $id]);
    }
}