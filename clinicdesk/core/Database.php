<?php
/**
 * كلاس قاعدة البيانات بنمط الـ Singleton والـ Prepared Statements
 */
class Database {
    private static $instance = null;
    private $conn;

    // منع إنشاء الكائن مباشرة خارج الكلاس
    private function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->conn->connect_error) {
            // معالجة الخطأ بشكل آمن لا يكشف تفاصيل السيرفر للمستخدم
            error_log("Database Connection Error: " . $this->conn->connect_error);
            die("عذراً، حدث خطأ في الاتصال بالنظام الخارجي. يرجى المحاولة لاحقاً.");
        }
        
        // ضبط الترميز لدعم اللغة العربية بشكل صحيح
        $this->conn->set_charset("utf8mb4");
    }

    // استدعاء أو إنشاء النسخة الوحيدة للكلاس
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // دالة تنفيذ الاستعلامات الآمنة والموحدة
    public function query(string $sql, string $types = "", array $params = []) {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Prepare failed: " . $this->conn->error . " | SQL: " . $sql);
            return false;
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            error_log("Execute failed: " . $stmt->error);
            return false;
        }

        $result = $stmt->get_result();
        
        // إذا كان الاستعلام SELECT نعيد النتيجة، وإلا نعيد true للعمليات الأخرى (Insert, Update, Delete)
        if ($result !== false) {
            return $result;
        }
        
        return true;
    }

    // الحصول على المعرّف (ID) لآخر حقل تم إدخاله
    public function lastInsertId() {
        return $this->conn->insert_id;
    }

    // دالة للهروب من النصوص (للاحتياط)
    public function escape(string $value) {
        return $this->conn->real_escape_string($value);
    }
}