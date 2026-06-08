<div class="content-header mb-3">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">👥 إدارة الحسابات والمستخدمين</h1>
                <p class="text-muted small">استعراض، تفعيل، أو تجميد صلاحيات مستخدمي النظام</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <?php if (isset($_GET['error']) && $_GET['error'] === 'self_deactivation'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>خطأ أمني:</strong> لا يمكن تعطيل حسابك الشخصي الذي تستخدمه حالياً لإدارة النظام!
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary py-3">
                    <h3 class="card-title font-weight-bold mb-0 text-white">جدول المستخدمين المسجلين</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap text-center mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th># المعرف</th>
                                <th>الإسم الكامل</th>
                                <th>البريد الإلكتروني</th>
                                <th>الصلاحية / الدور</th>
                                <th>رقم الهاتف</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>#<?php echo $user['id']; ?></td>
                                        <td class="font-weight-bold"><?php echo $user['name']; ?></td>
                                        <td><span class="text-muted"><?php echo $user['email']; ?></span></td>
                                        <td>
                                            <?php if ($user['role'] === 'admin'): ?>
                                                <span class="badge badge-primary px-2">مدير النظام</span>
                                            <?php elseif ($user['role'] === 'doctor'): ?>
                                                <span class="badge badge-success px-2">طبيب</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary px-2">مريض</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $user['phone'] ?? '—'; ?></td>
                                        <td>
                                            <?php if ((int)$user['is_active'] === 1): ?>
                                                <span class="badge badge-success px-2 py-1">نشط</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger px-2 py-1">معطل</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            // جلب رقم الصفحة الحالية للحفاظ على مكان المسؤول بعد الضغط
                                            $currentPage = $paginator->getCurrentPage(); 
                                            ?>
                                            <a href="<?php echo BASE_URL; ?>admin/users?action=toggle&id=<?php echo $user['id']; ?>&status=<?php echo $user['is_active']; ?>&page=<?php echo $currentPage; ?>" 
                                               class="btn btn-sm <?php echo ((int)$user['is_active'] === 1) ? 'btn-outline-danger' : 'btn-outline-success'; ?> px-3 font-weight-bold">
                                                <?php echo ((int)$user['is_active'] === 1) ? '🚫 تجميد الحساب' : '⚡ تفعيل الحساب'; ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">لا يوجد مستخدمين مسجلين في النظام حالياً.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix bg-white border-top">
                    <?php echo $paginator->renderHTML('admin/users'); ?>
                </div>
            </div>
            </div>
    </div>
</div>