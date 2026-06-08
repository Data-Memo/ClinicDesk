<div class="content-header mb-3">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">📅 استعراض كافة مواعيد العيادة</h1>
                <p class="text-muted small">شاشة مركزية لمتابعة كافة الكشفيات والحجوزات الجارية والسابقة</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm card-primary card-outline">
                <div class="card-header border-0 py-3">
                    <h3 class="card-title font-weight-bold mb-0 text-dark">سجل المواعيد العام للمراجعين والأطباء</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap text-center mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th># معرف الموعد</th>
                                <th>اسم المريض</th>
                                <th>اسم الطبيب المختص</th>
                                <th>التخصص الطبي</th>
                                <th>تاريخ الحجز</th>
                                <th>توقيت الحجز</th>
                                <th>سبب الزيارة</th>
                                <th>حالة الموعد</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($appointments)): ?>
                                <?php foreach ($appointments as $appt): ?>
                                    <tr>
                                        <td><span class="badge badge-light">#<?php echo $appt['id']; ?></span></td>
                                        <td class="font-weight-bold text-dark"><?php echo $appt['patient_name']; ?></td>
                                        <td>👨‍⚕️ <?php echo $appt['doctor_name']; ?></td>
                                        <td><span class="badge badge-info px-2"><?php echo $appt['specialization']; ?></span></td>
                                        <td><span class="text-secondary font-weight-bold"><?php echo $appt['appt_date']; ?></span></td>
                                        <td><span class="badge badge-light dir-ltr"><?php echo date('h:i A', strtotime($appt['appt_time'])); ?></span></td>
                                        <td class="text-wrap text-muted small" style="max-width: 200px;"><?php echo $appt['reason'] ?? '—'; ?></td>
                                        <td>
                                            <?php if ($appt['status'] === 'pending'): ?>
                                                <span class="badge badge-warning px-3 py-1 shadow-sm text-white">⏳ قيد الانتظار</span>
                                            <?php elseif ($appt['status'] === 'confirmed'): ?>
                                                <span class="badge badge-primary px-3 py-1 shadow-sm">🗓️ مؤكد</span>
                                            <?php elseif ($appt['status'] === 'completed'): ?>
                                                <span class="badge badge-success px-3 py-1 shadow-sm">✅ مكتمل</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger px-3 py-1 shadow-sm">❌ ملغي</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <p class="mb-0 font-weight-bold">لا يوجد أي مواعيد محجوزة في النظام حالياً.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix bg-white border-top py-3">
                    <div class="float-right">
                        <?php echo $paginator->renderHTML('admin/appointments'); ?>
                    </div>
                    <div class="float-left text-muted small pt-2">
                        عرض الصفحة <?php echo $paginator->getCurrentPage(); ?> من أصل <?php echo $paginator->getTotalPages(); ?> صفحات.
                    </div>
                </div>
            </div>
            </div>
    </div>
</div>