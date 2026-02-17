<?php
require_once "../functions/helpers.php";
?>
<!doctype html>
<html lang="en" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>

<body class="auth-bg d-flex align-items-center justify-content-center">
    <div class="auth-card card border-0 shadow-lg p-4">
        <div class="text-center mb-3">
            <i class="bi bi-person-plus display-6 text-success"></i>
            <div class="fw-bold fs-5 mt-2">ثبت نام </div>
        </div>
        <div>

            <?Php
            if (!empty($_SESSION)) {
            ?>
                <div class="alert alert-danger" role="alert">
                <?=  $_SESSION['error']?>
                <?php
            }

                ?>
                </div>
        </div>
        <form method="post" action="<?= Url("/controllers/auth/registerController.php") ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">نام </label>
                    <input name="firstname" type="text" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">نام خانوادگی</label>
                    <input name="lastname" type="text" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">نام کاربری</label>
                    <input name="username" type="text" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">کلمه عبور</label>
                    <input name="password" type="password" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">تکرار کلمه عبور</label>
                    <input name="repassword" type="password" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 mt-3"> ثبت نام</button>
        </form>
        <div class="text-center mt-3 small">
            قبلا ثبت نام کرده اید؟ <a href="login.html" class="text-decoration-none">ورود</a>
        </div>
        <div class="text-center mt-2 small">
            Made by Mohammad Rezaei — <a href="https://MOHAMMAD-REZAEI.IR" target="_blank" rel="noopener" class="text-decoration-none">MOHAMMAD-REZAEI.IR</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>

</html>