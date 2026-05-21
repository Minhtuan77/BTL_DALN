<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $title ?></title>
    <?php include_once "./src/Views/client/components/head.php"; ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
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

<div class="col-6 img m-auto" style="border-radius: 50%;">

<?php if ($taiKhoan['hinh_anh'] == ""): ?>
    <img class="w-100" style="border-radius: 50%;height: 100px;object-fit: cover;"
         src="<?= BASE_URL ?>public/user-profile-icon-free-vector.jpg">
<?php else: ?>
    <img class="w-100" style="border-radius: 50%;height: 100px;object-fit: cover;"
         src="<?= BASE_URL . $taiKhoan['hinh_anh'] ?>">
<?php endif ?>

</div>

<div class="col-12 text-center">
    <div style="font-size: 15px;"><strong><?= $taiKhoan['tai_khoan'] ?></strong></div>

    <a href="<?= BASE_URL ?>tai-khoan-update"
       class="text"
       style="color: gray;font-size: 12px;">
       Chỉnh sửa hồ sơ <i class="fa-solid fa-pen"></i>
    </a>
</div>

</div>
</div>

<div class="p-3 mt-3" style="background-color: white !important;">
    <a href="<?= BASE_URL ?>danh-gia-user">Đánh giá</a>
</div>
</div>

<!-- MAIN -->
<div class="col-9 py-3">

<?php if (isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif ?>

<?php if (isset($success)): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif ?>

<div class="head-btn px-3 mb-3" style="background-color: white !important;">

<div class="navbar navbar-expand-lg bg-body-tertiary">
<div class="container-fluid">
<div class="collapse navbar-collapse">
<ul class="nav navbar-nav">

<li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#home">Tất cả</a></li>
<li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#menu1">Chờ xác nhận</a></li>
<li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#menu5">Đã xác nhận</a></li>
<li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#menu2">Đang giao</a></li>
<li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#menu3">Đã giao</a></li>
<li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#menu4">Đã hủy</a></li>

</ul>
</div>
</div>
</div>
</div>

<form method="get">
<div class="input-group flex-nowrap px-3 mb-3" style="height: 30px;">
<input type="text" name="search" class="form-control" placeholder="Nhập mã đơn bạn cần tìm...">
<button name="btn-search" class="input-group-text">
<i class="fa-solid fa-magnifying-glass"></i>
</button>
</div>
</form>

<div class="p-3 mb-3" style="background-color: white !important;">
<h5 class="mb-5">Đơn hàng:</h5>

<div class="tab-content">

<!-- TAB ALL -->
<div class="tab-pane container active" id="home">

<?php foreach ($donhangs as $key => $donhang): ?>

<div class="w-100 px-5 py-3"
     style="background-color:
     <?php
        if ($donhang['trang_thai'] == 5) echo '#F8D7DA';
        elseif ($donhang['trang_thai'] == 4) echo '#D1E7DD';
     ?>;">

<div style="display:flex;justify-content: space-between;">

<div class="w-50">
<div class="row">
<div class="col-2 text-center"><?= $key + 1 ?></div>

<div class="col-9">
<h6><strong>Mã đơn: <?= $donhang['id'] ?></strong></h6>
<p style="font-size:12px;">Ngày đặt: <?= $donhang['ngay_dat_hang'] ?></p>
</div>
</div>
</div>

<div class="text-center">

<p><?= $donhang['tong_tien'] ?> ₫</p>

<?php
$status = [
1 => ['Chờ duyệt...', 'secondary'],
2 => ['Đã xác nhận', 'primary'],
3 => ['Đang giao', 'info'],
4 => ['Đã giao', 'success'],
5 => ['Đã hủy', 'danger']
];
?>

<p class="text-<?= $status[$donhang['trang_thai']][1] ?>">
<strong><?= $status[$donhang['trang_thai']][0] ?></strong>
</p>

<a class="btn btn-warning text-light"
   href="<?= BASE_URL ?>chi-tiet-don-hang?id=<?= $donhang['id'] ?>">
   Chi tiết hóa đơn
</a>

</div>
</div>
</div>

<?php endforeach ?>

</div>

</div>
</div>
</div>
</div>
</div>
</section>
</div>

<?php include_once "./src/Views/client/components/footer.php" ?>
<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>
</html>
