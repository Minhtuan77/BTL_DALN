<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $title ?></title>

    <?php include_once "./src/Views/client/components/head.php"; ?>
</head>

<body class="goto-here">

<?php include_once "./src/Views/client/components/header.php"; ?>
<?php include_once "./src/Views/client/components/navbar.php"; ?>

<section class="ftco-section">
<div class="container">
<div class="row justify-content-center">
<div class="col-xl-8 ftco-animate">

<form action="" class="billing-form" method="POST">

<h3 class="mb-4 billing-heading text-center">Thông tin đơn hàng</h3>

<div class="row align-items-end">

<div class="col-md-6">
<div class="form-group">
<label>Tên người nhận</label>

<input type="text"
       name="ten_nguoi_nhan"
       class="form-control"
       value="<?= $tai_khoan['tai_khoan'] ?>">

<?php if ($checkForm['ten_nguoi_nhan']): ?>
<p class="text-danger">Không thể bỏ trống tên người nhận</p>
<?php endif ?>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Địa chỉ nhận hàng</label>

<input type="text"
       name="dia_chi"
       class="form-control"
       value="<?= $tai_khoan['dia_chi'] ?>">

<?php if ($checkForm['dia_chi']): ?>
<p class="text-danger">Không thể bỏ trống địa chỉ nhận hàng</p>
<?php endif ?>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Email</label>

<input type="text"
       name="email"
       class="form-control"
       value="<?= $tai_khoan['email'] ?>">

<?php if ($checkForm['email']): ?>
<p class="text-danger">Không thể bỏ Email</p>
<?php endif ?>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Số điện thoại</label>

<input type="text"
       name="so_dien_thoai"
       class="form-control"
       value="<?= $tai_khoan['so_dien_thoai'] ?>">

<?php if ($checkForm['so_dien_thoai']): ?>
<p class="text-danger">Không thể bỏ trống số điện thoại</p>
<?php endif ?>
</div>
</div>

</div>

<div class="row mt-5 pt-3 d-flex">

<!-- HÓA ĐƠN -->
<div class="col-md-6 d-flex">
<div class="cart-detail cart-total bg-light p-3 p-md-4">

<h3 class="billing-heading mb-4">Hóa đơn</h3>

<p class="d-flex">
<span>Tổng giá</span>
<span><?= $_POST['tong_tien'] ?>₫</span>
</p>

<p class="d-flex">
<span>Vận chuyển</span>
<span>Miễn phí</span>
</p>

<p class="d-flex">
<span>Giảm giá</span>
<span>
<input hidden name="id_ma_giam_gias" value="<?= $id_ma_giam_gias ?>">
<?= $giam_gia ?>
<input hidden name="shortcode" value="<?= $_POST['shortcode'] ?>">
</span>
</p>

<hr>

<p class="d-flex total-price">
<span>Thành tiền</span>

<span>
<input class="border-0 w-100 border-bottom border-primary bg-light"
       type="text"
       name="tong_tien"
       value="<?= $_POST['tong_tien'] - $giam_gia ?>"
       readonly>
</span>

</p>

</div>
</div>

<!-- THANH TOÁN -->
<div class="col-md-6">
<div class="cart-detail bg-light p-3 p-md-4">

<h3 class="billing-heading mb-4">Hình thức thanh toán</h3>

<div class="form-group">

<?php foreach ($trang_thais as $trang_thai): ?>

<div class="col-md-12">
<div class="radio">
<label>
<input type="radio"
       name="thanh_toan"
       value="<?= $trang_thai['id'] ?>"
       class="mr-2">

<?= $trang_thai['ten_thanh_toan'] ?>
</label>
</div>
</div>

<?php endforeach ?>

<?php if ($checkForm['thanh_toan']): ?>
<p class="text-danger">Vui lòng chọn phương thức thanh toán</p>
<?php endif ?>

</div>

<p>
<button type="submit"
        name="btn-submit"
        class="btn btn-primary py-3 px-4">
Đặt hàng
</button>
</p>

</div>
</div>

</div>

</form>

</div>
</div>
</div>
</section>

<?php include_once "./src/Views/client/components/footer.php" ?>

<div id="ftco-loader" class="show fullscreen">
<svg class="circular" width="48px" height="48px">
<circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/>
<circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/>
</svg>
</div>

<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>
</html>
