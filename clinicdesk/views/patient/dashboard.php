<div class="content-header mb-3">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">🏥 ملفي الطبي الموحد</h1>
                <p class="text-muted small">متابعة سجل زياراتك، كشفياتك، وتحميل الوصفات الطبية المعتمدة</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <?php if (isset($_GET['success']) && $_GET['success'] === 'booked'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <strong>🎉 تم الحجز بنجاح:</strong> تم إرسال طلب حجز موعدك بنجاح وهو قيد المراجعة والانتظار حالياً.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm card-primary card-outline">
                <div class="card-header border-0 py-3 d-flex align-items-center justify-content-between">
                    <h3 class="card-title font-weight-bold mb-0 text-dark">🗓️ سجل الحجوزات والمواعيد الخاصة بي</h3>
                    <div class="card-tools">
                        <a href="<?php echo BASE_URL; ?>patient/appointments/book" class="btn btn-primary btn-sm font-weight-bold px-3 shadow-sm">
                            ➕ حجز موعد طبي جديد
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap text-center mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th># رقم الموعد</th>
                                <th>الطبيب المعالج</th>
                                <th>التخصص الطبي</th>
                                <th>التاريخ واليوم</th>
                                <th>التوقيت</th>
                                <th>سبب الزيارة للمستوصف</th>
                                <th>حالة الحجز</th>
                                <th>المستندات والروشتة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($appointments)): ?>
                                <?php foreach ($appointments as $appt): ?>
                                    <tr>
                                        <td><span class="badge badge-light">#<?php echo $appt['id']; ?></span></td>
                                        <td class="font-weight-bold text-dark">👨‍⚕️ د. <?php echo $appt['doctor_name']; ?></td>
                                        <td><span class="badge badge-info px-2"><?php echo $appt['specialization']; ?></span></td>
                                        <td><span class="text-secondary font-weight-bold"><?php echo $appt['appt_date']; ?></span></td>
                                        <td><span class="badge badge-light dir-ltr"><?php echo date('h:i A', strtotime($appt['appt_time'])); ?></span></td>
                                        <td class="text-wrap text-muted small" style="max-width: 250px;"><?php echo $appt['reason'] ?? '—'; ?></td>
                                        <td>
                                            <?php if ($appt['status'] === 'pending'): ?>
                                                <span class="badge badge-warning px-3 py-1 text-white">⏳ بانتظار التأكيد</span>
                                            <?php elseif ($appt['status'] === 'confirmed'): ?>
                                                <span class="badge badge-primary px-3 py-1">🗓️ موعد مؤكد</span>
                                            <?php elseif ($appt['status'] === 'completed'): ?>
                                                <span class="badge badge-success px-3 py-1">✅ تم الكشف بنجاح</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger px-3 py-1">❌ ملغي</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($appt['status'] === 'completed'): ?>
                                                <a href="<?php echo BASE_URL; ?>patient/prescriptions/download?appt_id=<?php echo $appt['id']; ?>" 
                                                   class="btn btn-sm btn-success font-weight-bold px-3 shadow-sm">
                                                    📥 تحميل الوصفة (PDF)
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">لا يوجد ملفات حالياً</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <p class="mb-0 font-weight-bold">لا يوجد لديك أي مواعيد أو كشفيات مسجلة في ملفك الطبي حالياً.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix bg-white border-top py-3">
                    <div class="float-right">
                        <?php echo $paginator->renderHTML('patient/dashboard'); ?>
                    </div>
                    <div class="float-left text-muted small pt-2">
                        عرض الصفحة الحالية رقم <?php echo $paginator->getCurrentPage(); ?> من إجمالي صفحات سجلاتك.
                    </div>
                </div>
            </div>
            </div>
    </div>
</div>