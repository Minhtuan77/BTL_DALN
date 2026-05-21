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

<div class="col-6 img m-auto">

<?php if ($taiKhoan['hinh_anh'] == ""): ?>
<img class="w-100"
     style="border-radius:50%;height:100px;object-fit:cover;"
     src="<?= BASE_URL ?>public/user-profile-icon-free-vector.jpg">
<?php else: ?>
<img class="w-100"
     style="border-radius:50%;height:100px;object-fit:cover;"
     src="<?= BASE_URL . $taiKhoan['hinh_anh'] ?>">
<?php endif ?>

</div>

<div class="col-12 text-center">
<strong><?= $taiKhoan['tai_khoan'] ?></strong>
</div>

</div>
</div>

<div class="p-3 mt-3" style="background-color: white !important;">
<a href="<?= BASE_URL ?>tai-khoan">Đơn hàng</a>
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

<?php if (!empty($donHangs)) : ?>

<table class="table text-center" style="background-color: white;">
<thead>
<tr>
<th>STT</th>
<th>Mã đơn hàng</th>
<th>Ảnh sản phẩm</th>
<th>Tên sản phẩm</th>
<th>Ngày mua</th>
<th>Thực hiện</th>
</tr>
</thead>

<tbody>

<?php foreach ($donHangs as $donHang) : ?>
<?php foreach ($chiTietDonHangs as $chiTietDonHang) : ?>
<?php foreach ($sanPhams as $sanPham) : ?>
<?php foreach ($bienThes as $bienThe) : ?>

<?php if (
$taiKhoan['id'] == $donHang['id_tai_khoans']
&& $donHang['trang_thai'] == 4
&& $chiTietDonHang['id_don_hangs'] == $donHang['id']
&& $chiTietDonHang['id_san_phams'] == $sanPham['id']
&& $chiTietDonHang['id_bien_thes'] == $bienThe['id']
&& $chiTietDonHang['danh_gia'] == NULL
): ?>

<tr>
<td><?= $chiTietDonHang['id'] ?></td>
<td><?= $donHang['id'] ?></td>

<td style="width:150px;">
<img class="w-100"
     src="<?= BASE_URL . $sanPham['anh_chinh'] ?>">
</td>

<td>
<a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $sanPham['id'] ?>">
<h5><?= $sanPham['ten_san_pham'] ?></h5>
</a>

<p>
Màu sắc: <?= $bienThe['ten_mau_sac'] ?> |
Dung lượng: <?= $bienThe['ten_dung_luong'] ?>
</p>
</td>

<td><?= $donHang['ngay_dat_hang'] ?></td>

<td>
<form action="<?= BASE_URL ?>viet-danh-gia" method="POST">
<input type="hidden"
       name="id_Chi_Tiet_Don_Hang"
       value="<?= $chiTietDonHang['id'] ?>">

<button class="btn btn-primary"
        style="border-radius:0px;">
Đánh giá
</button>
</form>
</td>
</tr>

<?php endif; ?>

<?php endforeach; ?>
<?php endforeach; ?>
<?php endforeach; ?>
<?php endforeach; ?>

</tbody>
</table>

<?php else: ?>

<div class="p-5 text-center" style="background-color:white;">
<div class="text-danger" style="font-size:40px;">
<i class="fa-solid fa-circle-exclamation"></i>
</div>

<h3><i>Bạn chưa mua sản phẩm nào!</i></h3>

<p>
Hãy
<a href="<?= BASE_URL ?>cua-hang">mua hàng</a>
để sử dụng chức năng này nhé ^_^
</p>

</div>

<?php endif ?>

</div>
</div>
</div>
</section>
</div>

<?php include_once "./src/Views/client/components/footer.php"; ?>
<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>
</html>
