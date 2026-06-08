<div class="content-header mb-4">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">📊 لوحة الإحصائيات العامة</h1>
                <p class="text-muted small">نظرة عامة على أداء نظام عيادة ClinicDesk ومستخدميه</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info shadow-sm">
                <div class="inner p-3">
                    <h3><?php echo $stats['total_patients']; ?></h3>
                    <p class="font-weight-bold">إجمالي المرضى المسجلين</p>
                </div>
                <div class="icon">
                    <i class="ion">👤</i>
                </div>
                <a href="<?php echo BASE_URL; ?>admin/users" class="small-box-footer py-2">إدارة المستخدمين ➔</a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success shadow-sm">
                <div class="inner p-3">
                    <h3><?php echo $stats['total_doctors']; ?></h3>
                    <p class="font-weight-bold">أطباء العيادة النشطين</p>
                </div>
                <div class="icon">
                    <i class="ion">🩺</i>
                </div>
                <a href="<?php echo BASE_URL; ?>admin/users" class="small-box-footer py-2">استعراض الكادر الطبي ➔</a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning shadow-sm">
                <div class="inner p-3">
                    <h3 class="text-white"><?php echo $stats['pending_appts']; ?></h3>
                    <p class="font-weight-bold text-white">مواعيد بانتظار التأكيد</p>
                </div>
                <div class="icon">
                    <i class="ion">⏳</i>
                </div>
                <a href="<?php echo BASE_URL; ?>admin/appointments" class="small-box-footer py-2 text-white">مراجعة المواعيد ➔</a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger shadow-sm">
                <div class="inner p-3">
                    <h3><?php echo $stats['completed_appts']; ?></h3>
                    <p class="font-weight-bold">الكشفيات المكتملة ناجحاً</p>
                </div>
                <div class="icon">
                    <i class="ion">✅</i>
                </div>
                <a href="<?php echo BASE_URL; ?>admin/appointments" class="small-box-footer py-2">سجل الكشفيات ➔</a>
            </div>
        </div>

    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-primary card-outline shadow-sm">
                <div class="card-body">
                    <h5 class="card-title font-weight-bold text-primary mb-2">👋 أهلاً بك مجدداً في لوحة التحكم الإدارية</h5>
                    <p class="card-text text-secondary">
                        بصفتك مديراً للنظام، تتيح لك هذه اللوحة مراقبة العمليات الجارية في العيادة بالكامل. يمكنك من خلال القائمة الجانبية المخصصة لك التحكم في الحسابات، تفعيل وتجميد المرضى والأطباء، إضافة التخصصات الطبية الجديدة، ومتابعة كافة المواعيد والتقارير الطبية المسجلة.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>