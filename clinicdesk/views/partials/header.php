<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title ?? 'لوحة التحكم - ClinicDesk'; ?></title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/plugins/adminlte/css/adminlte.min.css">
    
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .main-sidebar { font-size: 0.95rem; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars">≡</i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <span class="nav-link text-dark font-weight-bold">نظام عيادتي الإلكتروني</span>
      </li>
    </ul>

    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link btn btn-outline-danger btn-sm text-danger px-3" href="<?php echo BASE_URL; ?>logout">
          تسجيل الخروج الآمن
        </a>
      </li>
    </ul>
  </nav>