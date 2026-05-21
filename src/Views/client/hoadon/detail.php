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

<?php if(isset($error)) : ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif ?>

<div class="px-3">
<div style="display:flex;justify-content:space-between;">
<h2 class="font-italic">Chi Tiết hóa đơn:</h2>
<a class="btn btn-info"
   style="border-radius:0px;max-height:39px;"
   href="<?= BASE_URL ?>tai-khoan">
Quay lại <<
</a>
</div>
</div>

<div class="py-5 px-3" style="background-color:white!important;">

<h6 class="mb-3">#1. Chi tiết Đơn Hàng</h6>

<div class="row mb-3">
<div class="mx-5 col-6">
<label>ID Hóa Đơn</label>
<input class="w-100 form-control"
       readonly
       value="<?= $hoadons['id'] ?>">
</div>
</div>

<div class="row">
<div class="mx-5 col-6 d-flex">

<?php foreach ($trangthais as $trangthai) : ?>
<?php if($trangthai['id'] == $hoadons['trang_thai']) : ?>

<div class="mb-3 w-100 col-12">
<label>Trạng thái đơn:</label>

<div class="d-flex w-100">

<input type="text"
       class="form-control w-100"
       readonly
       value="<?= $trangthai['ten_trang_thai'] ?>">

<div class="mb-3 col-4">

<?php if($hoadons['trang_thai'] == 1) : ?>
<form action=""
      method="post"
      onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng!')">

    <input type="hidden"
           name="id"
           value="<?= $hoadons['id'] ?>">

    <button name="btn-submit"
            type="submit"
            class="w-100 bg-danger text-light"
            style="border:none;border-radius:0;height:30px;">
        Hủy đơn
    </button>

</form>
<?php endif ?>

</div>
</div>
</div>

<?php endif ?>
<?php endforeach ?>

</div>
</div>

<hr style="border:1.5px gray solid;">

<h6 class="mb-3">#2. Thông tin người nhận</h6>

<div class="row mx-3">

<input class="form-control mb-3"
       readonly
       value="<?= $hoadons['ten_nguoi_nhan'] ?>">

<input class="form-control mb-3"
       readonly
       value="<?= $hoadons['dia_chi'] ?>">

<input class="form-control mb-3"
       readonly
       value="<?= $hoadons['email'] ?>">

<input class="form-control mb-3"
       readonly
       value="<?= $hoadons['so_dien_thoai'] ?>">

</div>

<hr style="border:1.5px gray solid;">

<h6 class="mb-3">#3. Thông tin sản phẩm</h6>

<div class="row mx-3">

<table class="table text-center">

<thead>
<th>STT</th>
<th>Ảnh</th>
<th>Tên sản phẩm</th>
<th>Giá</th>
<th>Số lượng</th>
<th>Thành tiền</th>

<?php if($hoadons['trang_thai'] == 4) : ?>
<th>Thao tác</th>
<?php endif ?>

</thead>

<tbody>

<?php foreach ($chiTietDonHangs as $key => $chiTietDonHang) : ?>
<?php foreach ($sanphams as $sanpham) : ?>
<?php foreach ($bienthes as $bienthe) : ?>

<?php if($sanpham['id'] == $chiTietDonHang['id_san_phams']) : ?>
<?php if($bienthe['id'] == $chiTietDonHang['id_bien_thes']) : ?>

<tr>

<td><?= $key + 1 ?></td>

<td>
<a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $sanpham['id'] ?>">
<img style="width:100px;"
     src="<?= BASE_URL . $sanpham['anh_chinh'] ?>">
</a>
</td>

<td>
<h6>
<a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $sanpham['id'] ?>">
<?= $sanpham['ten_san_pham'] ?>
</a>
</h6>

<p>
Màu sắc: <?= $bienthe['ten_mau_sac'] ?>
|
Dung lượng: <?= $bienthe['ten_dung_luong'] ?>
</p>
</td>

<td>
<?= $chiTietDonHang['gia_san_pham'] ?>₫
</td>

<td>
<?= $chiTietDonHang['so_luong'] ?>
</td>

<td>
<?= $chiTietDonHang['gia_san_pham'] * $chiTietDonHang['so_luong'] ?>₫
</td>

<?php if($hoadons['trang_thai'] == 4) : ?>
<td>

<?php if($chiTietDonHang['danh_gia'] == NULL) : ?>

<form action="<?= BASE_URL ?>viet-danh-gia" method="POST">
<input type="hidden"
       name="id_Chi_Tiet_Don_Hang"
       value="<?= $chiTietDonHang['id'] ?>">

<button class="btn btn-primary"
        style="border-radius:0px;">
Đánh giá
</button>
</form>

<?php else : ?>
<span class="text-primary">Đã đánh giá</span>
<?php endif ?>

</td>
<?php endif ?>

</tr>

<?php endif ?>
<?php endif ?>

<?php endforeach ?>
<?php endforeach ?>
<?php endforeach ?>

</tbody>
</table>

<div class="w-100 text-end">
<h5>
<strong>Tổng tiền:</strong>
<?= $hoadons['tong_tien'] ?>₫
</h5>
</div>

</div>
</div>
</div>
</section>
</div>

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

</body>
</html>
