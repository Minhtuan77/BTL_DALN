<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $title ?></title>
    <?php include_once "./src/Views/client/components/head.php"; ?>
</head>

<body class="goto-here">

<?php include_once "./src/Views/client/components/header.php"; ?>
<?php include_once "./src/Views/client/components/navbar.php"; ?>

<section class="ftco-section ftco-cart">
<div class="container">
<div class="row">
<div class="col-md-12 ftco-animate">

<?php if(isset($error)) : ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif ?>

<div class="cart-list">
<table class="table">

<thead class="thead-primary">
<tr class="text-center">
<th>&nbsp;</th>
<th>&nbsp;</th>
<th>Sản phẩm</th>
<th>Giá</th>
<th>Số lượng</th>
<th>Tổng</th>
</tr>
</thead>

<tbody>

<?php foreach ($giohangs as $giohang) : ?>
<?php foreach ($bienthes as $bienthe) : ?>
<?php if ($giohang['id_bien_thes'] == $bienthe['id']) : ?>
<?php foreach ($sanphams as $sanpham) : ?>
<?php if ($bienthe['id_san_phams'] == $sanpham['id']) : ?>

<tr class="text-center">

<td class="product-remove">
<form action="<?= BASE_URL ?>xoa-gio-hang" method="post">
<input hidden readonly type="text" name="id" value="<?= $giohang['id'] ?>">
<button name="submit" type="submit"
        style="background:none;height:100%!important;outline:none;">
<span class="ion-ios-close"></span>
</button>
</form>
</td>

<td class="image-prod">
<div class="img"
     style="background-image:url(<?= BASE_URL . $sanpham['anh_chinh'] ?>);">
</div>
</td>

<td class="product-name">
<h3><?= $sanpham['ten_san_pham'] ?></h3>
<p>
Màu sắc: <?= $bienthe['ten_mau_sac'] ?> |
Dung lượng: <?= $bienthe['ten_dung_luong'] ?>
</p>
</td>

<td class="price">
<span class="gia"><?= $bienthe['gia_ban'] ?></span>
<span style="font-size:10px;">₫</span>
</td>

<td class="quantity">
<div class="input-group mb-3">

<form action="" class="w-100" method="post">
<div class="w-100 input-group row">

<input type="hidden"
       name="id"
       value="<?= $giohang['id'] ?>"
       readonly>

<input type="submit"
       class="col-3 input-group-text"
       name="reduce"
       value="-">

<input type="number"
       readonly
       name="so_luong"
       class="col quantity form-control input-number so_luong"
       value="<?= $giohang['so_luong'] ?>"
       min="1"
       max="100">

<input type="submit"
       class="col-3 input-group-text"
       name="increase"
       value="+">

</div>
</form>

<div class="text text-danger">
<?php
if ($bienthe['so_luong'] < $giohang['so_luong']) {
    echo "Số lượng tồn kho không đủ";
}
?>
</div>

</div>
</td>

<td class="total">
<span class="tong_gia">
<?= $bienthe['gia_ban'] * $giohang['so_luong'] ?>
</span>
<span style="font-size:10px;">₫</span>
</td>

</tr>

<?php endif ?>
<?php endforeach ?>
<?php endif ?>
<?php endforeach ?>
<?php endforeach ?>

</tbody>
</table>
</div>
</div>
</div>

<div class="row justify-content-center">
<div class="col col-lg-5 col-md-6 mt-5 cart-wrap ftco-animate">

<form action="<?= BASE_URL ?>thanh-toan-form" method="post">

<div class="cart-total mb-3">
<h3>Hóa đơn</h3>

<p class="d-flex">
<span>Tổng giá</span>
<span>
<input id="don_gia"
       type="text"
       name="tong_tien"
       value="0"
       readonly
       class="border-0 border-bottom border-primary"
       style="outline:none;">
</span>
</p>

<p class="d-flex">
<span>Vận chuyển</span>
<span>
<input type="text"
       readonly
       value="Miễn phí"
       class="border-0 border-bottom border-primary"
       style="outline:none;">
</span>
</p>

<p class="d-flex">
<span>Mã giảm giá</span>
<span>
<input type="text"
       name="shortcode"
       placeholder="CODE voucher"
       class="border-0 border-bottom border-primary"
       style="outline:none;">
</span>
</p>

</div>

<button class="btn btn-success w-100"
        type="submit"
        name="submit">
<span class="text-light">Thực hiện thanh toán</span>
</button>

</form>

</div>
</div>
</div>
</section>

<?php include_once "./src/Views/client/components/footer.php" ?>

<div id="ftco-loader" class="show fullscreen">
<svg class="circular" width="48px" height="48px">
<circle class="path-bg" cx="24" cy="24" r="22"
        fill="none" stroke-width="4" stroke="#eeeeee" />
<circle class="path" cx="24" cy="24" r="22"
        fill="none" stroke-width="4"
        stroke-miterlimit="10" stroke="#F96D00" />
</svg>
</div>

<?php include_once "./src/Views/client/components/javascript.php"; ?>

<script>
const so_luong = document.querySelectorAll('.so_luong');
const gia = document.querySelectorAll('.gia');
const tong = document.querySelectorAll('.tong_gia');

function tinhTong() {
    let sum = 0;

    for (let i = 0; i < gia.length; i++) {
        tong[i].innerHTML =
            Number(so_luong[i].value) * Number(gia[i].textContent);

        sum += Number(so_luong[i].value) *
               Number(gia[i].textContent);
    }

    document.getElementById('don_gia').value = sum;
}

tinhTong();
</script>

</body>
</html>
