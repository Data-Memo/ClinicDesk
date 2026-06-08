<div class="content-header mb-3">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">🗂️ إدارة التخصصات الطبية</h1>
                <p class="text-muted small">إضافة الأقسام والتخصصات الجديدة في المستوصف أو حذف غير المستخدم منها</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <strong>🎉 تم الإجراء بنجاح:</strong> 
            <?php 
                if($_GET['success'] === 'added') echo "تم إضافة التخصص الطبي الجديد بنجاح.";
                if($_GET['success'] === 'deleted') echo "تم حذف التخصص الطبي من النظام بنجاح.";
            ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <strong>⚠️ فشل الإجراء:</strong> 
            <?php 
                if($_GET['error'] === 'has_doctors') echo "لا يمكن حذف هذا التخصص! هناك أطباء مسجلون عليه في النظام حالياً.";
                if($_GET['error'] === 'empty') echo "يرجى كتابة اسم تخصص صالح، لا يمكن ترك الحقل فارغاً.";
                if($_GET['error'] === 'failed') echo "حدث خطأ أثناء معالجة الطلب في قاعدة البيانات.";
            ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 col-12 mb-4">
            <div class="card shadow-sm card-primary card-outline">
                <div class="card-header">
                    <h5 class="card-title font-weight-bold text-dark mb-0">➕ إضافة تخصص جديد</h5>
                </div>
                <form action="<?php echo BASE_URL; ?>admin/specializations" method="POST">
                    <div class="card-body">
                        <input type="hidden" name="csrf_token" value="<?php echo CSRF::generateToken(); ?>">
                        
                        <div class="form-group">
                            <label for="spec_name" class="font-weight-bold text-secondary">اسم التخصص الطبي:</label>
                            <input type="text" id="spec_name" name="name" class="form-control" 
                                   placeholder="مثال: طب الأطفال، جراحة العظام..." required>
                        </div>
                    </div>
                    <div class="card-footer bg-light border-top">
                        <button type="submit" class="btn btn-primary btn-block font-weight-bold">💾 حفظ واعتماد التخصص</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-8 col-12">
            <div class="card shadow-sm card-primary card-outline">
                <div class="card-header">
                    <h5 class="card-title font-weight-bold text-dark mb-0">📋 التخصصات الحالية المسجلة</h5>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-center mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th># المعرف</th>
                                <th>اسم التخصص</th>
                                <th>عدد الأطباء المسجلين</th>
                                <th>إجراءات الحذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($specializations)): ?>
                                <?php foreach ($specializations as $spec): ?>
                                    <tr>
                                        <td><span class="badge badge-light">#<?php echo $spec['id']; ?></span></td>
                                        <td class="font-weight-bold text-dark"><?php echo $spec['name']; ?></td>
                                        <td>
                                            <span class="badge badge-info px-3">
                                                👤 <?php echo $spec['doctor_count'] ?? 0; ?> أطباء
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>admin/specializations?action=delete&id=<?php echo $spec['id']; ?>" 
                                               class="btn btn-sm btn-danger font-weight-bold px-3 shadow-sm"
                                               onclick="return confirm('هل أنت متأكد تماماً من رغبتك في حذف هذا التخصص من النظام؟');">
                                                🗑️ حذف التخصص
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        لا يوجد أي تخصصات طبية مسجلة في النظام حالياً.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>