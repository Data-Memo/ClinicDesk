<?php
/**
 * كلاس معالجة تقسيم الصفحات (Pagination)
 */
class Paginator {
    private $limit;
    private $page;
    private $total_records;
    private $total_pages;

    public function __construct(int $total_records, int $limit = ITEMS_PER_PAGE) {
        $this->total_records = $total_records;
        $this->limit = $limit > 0 ? $limit : 10;
        
        // جلب الصفحة الحالية من الرابط، وإذا لم تكن موجودة تبدأ من 1
        $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $this->page = $current_page > 0 ? $current_page : 1;
        
        // حساب إجمالي عدد الصفحات المتاحة
        $this->total_pages = ceil($this->total_records / $this->limit);
        
        // التأكد من أن الصفحة المطلوبة لا تتجاوز الحد الأقصى
        if ($this->page > $this->total_pages && $this->total_pages > 0) {
            $this->page = $this->total_pages;
        }
    }

    // جلب نقطة البداية للاستعلام (OFFSET)
    public function getOffset(): int {
        return ($this->page - 1) * $this->limit;
    }

    // جلب الحد الأقصى (LIMIT)
    public function getLimit(): int {
        return $this->limit;
    }

    // جلب الصفحة الحالية
    public function getCurrentPage(): int {
        return $this->page;
    }

    // جلب إجمالي الصفحات
    public function getTotalPages(): int {
        return $this->total_pages;
    }

    // دالة توليد أزرار التنقل البرمجية المتوافقة مع قوالب HTML/Bootstrap
    public function renderHTML(string $base_route): string {
        if ($this->total_pages <= 1) {
            return '';
        }

        $html = '<ul class="pagination pagination-sm m-0 float-right">';
        
        // زر الصفحة السابقة
        if ($this->page > 1) {
            $html .= '<li class="page-item"><a class="page-link" href="' . BASE_URL . $base_route . '?page=' . ($this->page - 1) . '">&laquo;</a></li>';
        } else {
            $html .= '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
        }

        // أرقام الصفحات
        for ($i = 1; $i <= $this->total_pages; $i++) {
            $active = ($i === $this->page) ? ' active' : '';
            $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . BASE_URL . $base_route . '?page=' . $i . '">' . $i . '</a></li>';
        }

        // زر الصفحة التالية
        if ($this->page < $this->total_pages) {
            $html .= '<li class="page-item"><a class="page-link" href="' . BASE_URL . $base_route . '?page=' . ($this->page + 1) . '">&raquo;</a></li>';
        } else {
            $html .= '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';
        }

        $html .= '</ul>';
        return $html;
    }
}