<div class="content-header mb-3">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">📅 حجز موعد طبي جديد</h1>
                <p class="text-muted small">قم بتعبئة بيانات الحجز أدناه لتأكيد دورك ومراجعة الطبيب المختص</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 col-12">
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <h5 class="font-weight-bold mb-2">⚠️ لم يتم حفظ الحجز للأسباب التالية:</h5>
                    <ul class="mb-0 pr-3" style="list-style-type: square;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark mb-0">نموذج طلب حجز كشفية جديدة</h3>
                </div>
                
                <form action="<?php echo BASE_URL; ?>patient/appointments/book" method="POST">
                    <div class="card-body">
                        <input type="hidden" name="csrf_token" value="<?php echo CSRF::generateToken(); ?>">

                        <div class="form-group">
                            <label for="doctor_id" class="font-weight-bold text-secondary">👨‍⚕️ اختيار الطبيب المختص:</label>
                            <select id="doctor_id" name="doctor_id" class="form-control custom-select" required>
                                <option value="" selected disabled>-- اختر طبيباً من القائمة المتوفرة --</option>
                                <?php if (!empty($doctors)): ?>
                                    <?php foreach ($doctors as $doc): ?>
                                        <option value="<?php echo $doc['id']; ?>">
                                            د. <?php echo $doc['name']; ?> [تخصص: <?php echo $doc['specialization_name']; ?>]
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label for="appt_date" class="font-weight-bold text-secondary">📆 تاريخ الزيارة:</label>
                                    <input type="date" id="appt_date" name="appt_date" class="form-control" 
                                           min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label for="appt_time" class="font-weight-bold text-secondary">⏰ توقيت الساعة المطلوبة:</label>
                                    <select id="appt_time" name="appt_time" class="form-control custom-select" required>
                                        <option value="" selected disabled>-- اختر ساعة الحجز المتوفرة --</option>
                                        <option value="09:00:00">09:00 AM (صباحاً)</option>
                                        <option value="09:30:00">09:30 AM (صباحاً)</option>
                                        <option value="10:00:00">10:00 AM (صباحاً)</option>
                                        <option value="10:30:00">10:30 AM (صباحاً)</option>
                                        <option value="11:00:00">11:00 AM (صباحاً)</option>
                                        <option value="11:30:00">11:30 AM (صباحاً)</option>
                                        <option value="12:00:00">12:00 PM (ظهراً)</option>
                                        <option value="12:30:00">12:30 PM (ظهراً)</option>
                                        <option value="01:00:00">01:00 PM (مساءً)</option>
                                        <option value="01:30:00">01:30 PM (مساءً)</option>
                                        <option value="02:00:00">02:00 PM (مساءً)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <label for="reason" class="font-weight-bold text-secondary">📝 سبب الزيارة أو الأعراض (اختياري):</label>
                            <textarea id="reason" name="reason" class="form-control" rows="3" 
                                      placeholder="اكتب هنا باختصار طبيعة الشكوى أو الملاحظات التي تود مشاركتها مع الطبيب مسبقاً..."></textarea>
                        </div>
                    </div>

                    <div class="card-footer bg-light border-top text-left">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4">⚡ إرسال وطلب حجز الموعد</button>
                        <a href="<?php echo BASE_URL; ?>patient/dashboard" class="btn btn-default font-weight-bold text-muted px-3">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>