<div class="content-header mb-3">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">📄 إضافة وتوقيع وصفة طبية</h1>
                <p class="text-muted small">إرفاق مستند الروشتة المعتمد وملاحظات الحالة الطبية للمراجع</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 col-12">
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <h5 class="font-weight-bold mb-2">⚠️ تنبيهات حماية الملف المرفوع:</h5>
                    <ul class="mb-0 pr-3" style="list-style-type: square;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark mb-0">إرفاق التقرير والوصفة للموعد رقم #<?php echo $appointment['id']; ?></h3>
                </div>
                
                <form action="<?php echo BASE_URL; ?>doctor/prescriptions/add?appt_id=<?php echo $appointment['id']; ?>" method="POST" enctype="multipart/form-data">
                    <div class="card-body">
                        <input type="hidden" name="csrf_token" value="<?php echo CSRF::generateToken(); ?>">
                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">

                        <div class="bg-light p-3 rounded mb-4 border text-right">
                            <span class="text-muted small d-block">المريض المراجع للحالة:</span>
                            <span class="h5 font-weight-bold text-success">👤 <?php echo $appointment['patient_name']; ?></span>
                            <hr class="my-2">
                            <span class="text-muted small">تاريخ الكشف: <?php echo $appointment['appt_date']; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="notes" class="font-weight-bold text-secondary">📝 التشخيص أو الملاحظات العامة للطبيب:</label>
                            <textarea id="notes" name="notes" class="form-control" rows="4" 
                                      placeholder="اكتب هنا التوصيات الطبية، التشخيص النهائي، أو الجرعات المطلوبة باختصار..."></textarea>
                        </div>

                        <div class="form-group mt-4">
                            <label for="prescription_file" class="font-weight-bold text-secondary">📂 تحميل مستند الوصفة الطبية المعتمد (PDF):</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="prescription_file" name="prescription_file" accept=".pdf" required>
                                <label class="custom-file-label text-left" for="prescription_file">اختر ملف الـ PDF الموقّع...</label>
                            </div>
                            <small class="text-muted d-block mt-2">
                                * يُسمح فقط بملفات مستندات الـ <strong>PDF الحقيقية</strong> على أن لا يتجاوز حجم الملف الأقصى <strong>2 ميجابايت</strong>.
                            </small>
                        </div>
                    </div>

                    <div class="card-footer bg-light border-top text-left">
                        <button type="submit" class="btn btn-success font-weight-bold px-4">💾 اعتماد الوصفة وحفظ الملف</button>
                        <a href="<?php echo BASE_URL; ?>doctor/dashboard" class="btn btn-default font-weight-bold text-muted px-3">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('prescription_file').onchange = function () {
    var name = this.files[0] ? this.files[0].name : "اختر ملف الـ PDF الموقّع...";
    this.nextElementSibling.innerText = name;
};
</script>