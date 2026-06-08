<?php
// جلب بيانات المستخدم الحالي من الجلسة الآمنة
$currentUser = Auth::user();
$role = $currentUser['role'] ?? 'patient';
$name = $currentUser['name'] ?? 'مستخدم';
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link text-center">
        <span class="brand-text font-weight-light"><b>Clinic</b>Desk</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info w-100 text-center">
                <a href="#" class="d-block font-weight-bold text-wrap"><?php echo $name; ?></a>
                <span class="badge badge-success small px-2 mt-1">
                    <?php 
                        if($role === 'admin') echo 'مدير النظام';
                        elseif($role === 'doctor') echo 'طبيب العيادة';
                        else echo 'المريض المراجع';
                    ?>
                </span>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <?php if ($role === 'admin'): ?>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>admin/dashboard" class="nav-link active">
                            <p>📊 لوحة الإحصائيات العامة</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>admin/users" class="nav-link">
                            <p>👥 إدارة الحسابات والمستخدمين</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>admin/specializations" class="nav-link">
                            <p>🩺 إدارة التخصصات الطبية</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>admin/appointments" class="nav-link">
                            <p>📅 استعراض كافة المواعيد</p>
                        </a>
                    </li>
                
                <?php elseif ($role === 'doctor'): ?>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>doctor/dashboard" class="nav-link active">
                            <p>📊 لوحة الطبيب الرئيسية</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>doctor/appointments" class="nav-link">
                            <p>📅 جدول مواعيدي اليومية</p>
                        </a>
                    </li>

                <?php else: ?>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>patient/dashboard" class="nav-link active">
                            <p>🏠 ملفي الطبي المراجع</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>patient/appointments/book" class="nav-link">
                            <p>➕ حجز موعد كشفية جديد</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>patient/appointments" class="nav-link">
                            <p>📜 سجل مواعيدي ووصفاتي</p>
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </nav>
    </div>
</aside>

<div class="content-wrapper p-4">