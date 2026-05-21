<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= $title ?? 'Quên mật khẩu' ?></title>
    <?php include_once "./src/Views/client/components/head.php"; ?>
</head>

<body class="goto-here">

<?php include_once "./src/Views/client/components/header.php"; ?>
<?php include_once "./src/Views/client/components/navbar.php"; ?>

<div class="content">
<section class="ftco-section bg-light">
<div class="container">

<h3 class="text-center mb-4">Quên mật khẩu</h3>

<?php if (!empty($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="post" class="w-50 m-auto bg-white p-4 rounded">
    <label>Email của bạn</label>
    <input type="email" name="email" class="form-control mb-3" required>

    <div class="text-center">
        <button class="btn btn-primary" name="btn-forgot">
            Gửi yêu cầu
        </button>
    </div>
</form>

</div>
</section>
</div>

<?php include_once "./src/Views/client/components/footer.php" ?>
<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>
</html>