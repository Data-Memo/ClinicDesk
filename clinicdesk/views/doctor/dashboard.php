<div class="content-header mb-3">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">🩺 لوحة تحكم الطبيب الرئيسية</h1>
                <p class="text-muted small">متابعة جدول مواعيد العيادة الخاصة بك وتحديث حالات المراجعين</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <?php if (isset($_GET['success']) && $_GET['success'] === 'status_updated'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <strong>تم التحديث:</strong> تم تعديل حالة الموعد الطبي بنجاح وإشعار النظام.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm card-success card-outline">
                <div class="card-header border-0 py-3">
                    <h3 class="card-title font-weight-bold mb-0 text-dark">🗓️ جدول مواعيدي الطبية الحالية</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap text-center mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th># معرف الموعد</th>
                                <th>اسم المريض</th>
                                <th>تاريخ الحجز</th>
                                <th>التوقيت</th>
                                <th>سبب الزيارة</th>
                                <th>الحالة الحالية</th>
                                <th>إجراءات وتحديث الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($appointments)): ?>
                                <?php foreach ($appointments as $appt): ?>
                                    <tr>
                                        <td><span class="badge badge-light">#<?php echo $appt['id']; ?></span></td>
                                        <td class="font-weight-bold text-dark">👤 <?php echo $appt['patient_name']; ?></td>
                                        <td><span class="text-secondary font-weight-bold"><?php echo $appt['appt_date']; ?></span></td>
                                        <td><span class="badge badge-light dir-ltr"><?php echo date('h:i A', strtotime($appt['appt_time'])); ?></span></td>
                                        <td class="text-wrap text-muted small" style="max-width: 220px;"><?php echo $appt['reason'] ?? '—'; ?></td>
                                        <td>
                                            <?php if ($appt['status'] === 'pending'): ?>
                                                <span class="badge badge-warning px-3 py-1 text-white">⏳ قيد الانتظار</span>
                                            <?php elseif ($appt['status'] === 'confirmed'): ?>
                                                <span class="badge badge-primary px-3 py-1">🗓️ مؤكد</span>
                                            <?php elseif ($appt['status'] === 'completed'): ?>
                                                <span class="badge badge-success px-3 py-1">✅ مكتمل</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger px-3 py-1">❌ ملغي</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($appt['status'] === 'pending'): ?>
                                                <a href="<?php echo BASE_URL; ?>doctor/appointments/update?id=<?php echo $appt['id']; ?>&status=confirmed" 
                                                   class="btn btn-sm btn-primary font-weight-bold px-2 mr-1">🤝 تأكيد</a>
                                            <?php endif; ?>

                                            <?php if ($appt['status'] === 'confirmed' || $appt['status'] === 'pending'): ?>
                                                <a href="<?php echo BASE_URL; ?>doctor/appointments/update?id=<?php echo $appt['id']; ?>&status=completed" 
                                                   class="btn btn-sm btn-success font-weight-bold px-2 mr-1">🏁 إكمال الكشفية</a>
                                                
                                                <a href="<?php echo BASE_URL; ?>doctor/appointments/update?id=<?php echo $appt['id']; ?>&status=cancelled" 
                                                   class="btn btn-sm btn-danger font-weight-bold px-2"
                                                   onclick="return confirm('هل أنت متأكد من إلغاء هذا الموعد؟');">🚫 إلغاء</a>
                                            <?php endif; ?>

                                            <?php if ($appt['status'] === 'completed'): ?>
                                                <a href="<?php echo BASE_URL; ?>doctor/prescriptions/add?appt_id=<?php echo $appt['id']; ?>" 
                                                   class="btn btn-sm btn-outline-success font-weight-bold px-2">📄 إضافة وصفة طبية</a>
                                            <?php else: ?>
                                                <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <p class="mb-0 font-weight-bold">لا يوجد أي مواعيد مجدولة تابعة لك في العيادة حالياً.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix bg-white border-top py-3">
                    <div class="float-right">
                        <?php echo $paginator->renderHTML('doctor/dashboard'); ?>
                    </div>
                    <div class="float-left text-muted small pt-2">
                        عرض الصفحة <?php echo $paginator->getCurrentPage(); ?> من أصل <?php echo $paginator->getTotalPages(); ?> صفحات مواعيد.
                    </div>
                </div>
            </div>
            </div>
    </div>
</div>