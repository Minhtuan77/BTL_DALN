<!DOCTYPE html>
<html lang="en">

<head>
<title><?= $title ?></title>
<?php include_once "./src/Views/client/components/head.php"; ?>
</head>

<body class="goto-here">

<?php include_once "./src/Views/client/components/header.php"; ?>
<?php include_once "./src/Views/client/components/navbar.php"; ?>

<div class="content">
<section class="ftco-section bg-light">
<div class="container">
<div class="row">

<!-- SIDEBAR -->
<div class="col-3 p-3">
<div class="p-3" style="background-color: white !important;">
<div class="row">

<div class="col-6 img m-auto">

<?php if ($taiKhoan['hinh_anh'] == ""): ?>
    <img class="w-100"
         style="border-radius: 50%;height:100px;object-fit:cover;"
         src="<?= BASE_URL ?>public/user-profile-icon-free-vector.jpg">
<?php else: ?>
    <img class="w-100"
         style="border-radius: 50%;height:100px;object-fit:cover;"
         src="<?= BASE_URL . $taiKhoan['hinh_anh'] ?>">
<?php endif ?>

</div>

<div class="col-12 text-center">
<strong><?= $taiKhoan['tai_khoan'] ?></strong>
</div>

</div>
</div>
</div>

<!-- CONTENT -->
<div class="col-9 py-3">

<?php if (isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif ?>

<?php if (isset($success)): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif ?>

<?php if ($checkPass): ?>

<form method="post" class="px-5 py-3">
<label>Mật khẩu của bạn:</label>
<input type="password" name="password" class="form-control mb-3">

<div class="text-center">
<button class="btn btn-success w-25" name="btn-check">Gửi</button>
</div>
</form>

<?php else: ?>

<form method="post" enctype="multipart/form-data" class="px-5 py-3">

<label>Tên đăng nhập</label>
<input type="text" class="form-control mb-3" name="tai_khoan" value="<?= $taiKhoan['tai_khoan']?>">

<label>Mật khẩu</label>
<input type="password" class="form-control mb-3" name="mat_khau">

<label>Ảnh chính</label><br>
<input type="file" class="mb-3" id="imageUpload" name="anh_chinh" accept="image/*">
<img class="w-25 rounded mx-auto" id="imagePreview" style="display:none">

<label>Email</label>
<input type="email" class="form-control mb-3" name="email" value="<?= $taiKhoan['email']?>">

<label>SĐT</label>
<input type="tel" class="form-control mb-3" name="so_dien_thoai" value="<?= $taiKhoan['so_dien_thoai']?>">

<label>Địa chỉ</label>
<input type="text" class="form-control mb-3" name="dia_chi" value="<?= $taiKhoan['dia_chi']?>">

<label>Giới tính</label>
<select name="gioi_tinh" class="w-100 mb-3">
<option value="1" <?= $taiKhoan["gioi_tinh"]==1 ? "selected" : "" ?>>Nam</option>
<option value="0" <?= $taiKhoan["gioi_tinh"]==0 ? "selected" : "" ?>>Nữ</option>
</select>

<div class="text-center">

<button class="w-25 btn btn-info" name="btn-update">
Lưu <i class="fa-solid fa-cloud"></i>
</button>

<a class="w-25 btn btn-warning text-light"
   href="<?= BASE_URL ?>tai-khoan">
   Quay lại
</a>

</div>

</form>

<?php endif ?>

</div>
</div>
</div>
</div>
</section>
</div>

<?php include_once "./src/Views/client/components/footer.php" ?>
<?php include_once "./src/Views/client/components/javascript.php"; ?>

<script>
const imageUpload = document.getElementById('imageUpload');
const imagePreview = document.getElementById('imagePreview');

imageUpload.addEventListener('change', function () {
    const file = imageUpload.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            imagePreview.src = e.target.result;
            imagePreview.style.display = "block";
        };
        reader.readAsDataURL(file);
    }
});
</script>

</body>
</html>
