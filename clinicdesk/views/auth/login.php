<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title ?? 'ClinicDesk - الدخول'; ?></title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/plugins/adminlte/css/adminlte.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="hold-transition login-page bg-light">
<div class="login-box">
    <div class="card card-outline card-primary shadow-lg">
        <div class="card-header text-center py-4">
            <h2 class="h1 mb-0 text-primary"><b>Clinic</b>Desk</h2>
            <small class="text-muted">نظام إدارة العيادات الطبية متكامل الأركان</small>
        </div>
        <div class="card-body login-card-body rounded-bottom">
            <p class="login-box-msg text-secondary">قم بتسجيل الدخول لبدء جلستك الآمنة</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 pr-3" style="list-style-type: square;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo BASE_URL; ?>login" method="POST" autocomplete="off">
                
                <input type="hidden" name="csrf_token" value="<?php echo CSRF::generateToken(); ?>">

                <div class="form-group mb-3">
                    <label for="email" class="text-secondary small">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" class="form-control text-left" dir="ltr" 
                           placeholder="username@clinic.local" 
                           value="<?php echo $old_email ?? ''; ?>" required>
                </div>

                <div class="form-group mb-4">
                    <label for="password" class="text-secondary small">كلمة المرور</label>
                    <input type="password" id="password" name="password" class="form-control text-left" dir="ltr" 
                           placeholder="••••••••" required>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold shadow-sm">
                            تسجيل الدخول للنظام
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?php echo BASE_URL; ?>public/plugins/adminlte/js/adminlte.min.js"></script>
</body>
</html>