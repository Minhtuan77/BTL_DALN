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

<div class="col-7 p-3">
<div class="p-3" style="background-color: white !important;">

<h5><strong>Sản phẩm:</strong></h5>

<div class="row">
<div class="col-5">
<div class="img mx-3 w-100">
<a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $sanPham['id'] ?>">
<img width="100%" height="300px"
     src="<?= BASE_URL . $sanPham['anh_chinh'] ?>"
     alt="<?= $sanPham['ten_san_pham'] ?>"
     style="object-fit: cover;">
</a>
</div>
</div>

<div class="col-7 p-3">
<a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $sanPham['id'] ?>">
<h4><?= $sanPham['ten_san_pham'] ?></h4>
</a>

<p class="m-0">Phân loại:</p>

<ul>
<li>Màu sắc: <?= $bienThe['ten_mau_sac'] ?></li>
<li>Dung lượng: <?= $bienThe['ten_dung_luong'] ?></li>
</ul>

<p>
Giá:
<span style="text-decoration: line-through;font-size: 20px;">
<?= $bienThe['gia_goc'] ?>
</span>

-

<span style="font-size: 20px;">
<?= $bienThe['gia_ban'] ?>
</span>đ
</p>

<p>
Đánh giá:
<span style="color: #ffa45c;">
<?= $diemSo['diem_so'] != null
    ? '<i class="fa-solid fa-star"></i> ' . $diemSo['diem_so']
    : "Chưa có đánh giá nào"; ?>
</span>
</p>

</div>
</div>
</div>
</div>

<div class="col-5 p-3">
<div class="p-3" style="background-color: white !important;">

<h5><strong>Đánh giá:</strong></h5>

<form action="" method="post">

<input type="hidden" name="id_Chi_Tiet_Don_Hang" value="<?= $chiTietDonHang['id'] ?>">
<input type="hidden" name="id_san_phams" value="<?= $sanPham['id'] ?>">
<input type="hidden" name="id_bien_the" value="<?= $bienThe['id'] ?>">

<label class="label-control">Điểm số</label>

<input type="text"
       name="diem_so"
       value="<?= $_POST['diem_so'] ?? '' ?>"
       class="form-control">

<div class="text-danger mb-3">
<?= $valida_Diem_So ?? '' ?>
</div>

<label class="label-control">Nội dung</label>

<textarea rows="5"
          name="noi_dung"
          class="form-control"><?= $_POST['noi_dung'] ?? '' ?></textarea>

<div class="text-danger mb-3">
<?= $valida_Noi_Dung ?? '' ?>
</div>

<div class="text-center">

<button type="submit"
        name="btn-submit"
        class="btn btn-info w-25"
        style="border-radius:0px;">
Gửi
</button>

<a href="<?= BASE_URL ?>danh-gia-user"
   class="btn btn-danger w-25"
   style="border-radius:0px;">
Hủy
</a>

</div>

</form>
</div>
</div>

</div>
</div>
</section>
</div>

<?php include_once "./src/Views/client/components/footer.php"; ?>
<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>
</html>
