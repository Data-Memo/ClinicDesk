<?php
/**
 * المتحكم الأساسي لجميع متحكمات النظام (Base Controller)
 */
abstract class BaseController {

    /**
     * دالة عرض الصفحات وتمرير البيانات إليها مع تضمين الهيدر والفوتر تلقائياً
     */
    protected function view(string $path, array $data = [], bool $include_layout = true) {
        // تحويل مفاتيح المصفوفة إلى متغيرات منفصلة متاحة داخل ملف الـ View
        // مثال: ['title' => 'Home'] يصبح متغير $title داخل الصفحة
        extract($data);

        if ($include_layout) {
            // تضمين الهيدر العام وقالب لوحة التحكم الثابت
            if (file_exists(__DIR__ . '/../views/partials/header.php')) {
                require_once __DIR__ . '/../views/partials/header.php';
            }
            if (file_exists(__DIR__ . '/../views/partials/sidebar.php')) {
                require_once __DIR__ . '/../views/partials/sidebar.php';
            }
        }

        // استدعاء ملف العرض المطلوب
        $full_path = __DIR__ . '/../views/' . $path . '.php';
        if (file_exists($full_path)) {
            require_once $full_path;
        } else {
            die("عذراً، ملف العرض [ views/{$path}.php ] غير موجود.");
        }

        if ($include_layout) {
            // تضمين الفوتر العام لإغلاق وسوم HTML
            if (file_exists(__DIR__ . '/../views/partials/footer.php')) {
                require_once __DIR__ . '/../views/partials/footer.php';
            }
        }
    }

    /**
     * دالة تنظيف البيانات لمنع ثغرات حقن السكريبتات عبر المتصفح (XSS Protection)
     */
    protected function sanitize(array $data): array {
        $clean = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $clean[$key] = $this->sanitize($value);
            } else {
                $clean[$key] = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
            }
        }
        return $clean;
    }

    /**
     * التحويل السريع لروابط النظام مع إنهاء السكريبت
     */
    protected function redirect(string $route) {
        header('Location: ' . BASE_URL . $route);
        exit;
    }
}