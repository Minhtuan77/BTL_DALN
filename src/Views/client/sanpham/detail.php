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
<section class="ftco-section">
<div class="container">

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif ?>

<?php if (isset($success)): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif ?>

<div class="row">

<!-- ẢNH -->
<div class="col-lg-6 mb-5 ftco-animate">

    <img src="<?= BASE_URL . $sanpham['anh_chinh'] ?>" class="img-fluid">

    <div class="mt-3" style="display: grid;grid-template-columns: 1fr 1fr 1fr;gap: 10px;">
        <img src="<?= BASE_URL . $sanpham['anh_phu_1'] ?>" class="img-fluid">
        <img src="<?= BASE_URL . $sanpham['anh_phu_2'] ?>" class="img-fluid">
        <img src="<?= BASE_URL . $sanpham['anh_phu_3'] ?>" class="img-fluid">
    </div>

</div>

<!-- THÔNG TIN -->
<div class="col-lg-6 product-details pl-md-5 ftco-animate">

<form action="" method="POST">

<h3><?= $sanpham['ten_san_pham'] ?></h3>

<p>Mã sản phẩm: <?= $sanpham['id'] ?></p>

<input type="hidden" name="id" value="<?= $sanpham['id'] ?>">

<p>Số lượng còn: <strong><?= $sanpham['so_luong_tong'] ?></strong></p>

<p class="price">
    <span id="gia_goc"><?= number_format($sanpham['gia_thap_nhat']) ?></span>
    -
    <span id="gia_ban"><?= number_format($sanpham['gia_cao_nhat']) ?></span> ₫
</p>

<p><?= $sanpham['mo_ta_ngan'] ?></p>
<p><?= $sanpham['mo_ta'] ?></p>

<!-- ===== CHỌN MÀU ===== -->
<div class="form-group mt-3">
    <label><strong>Màu sắc</strong></label>

    <select name="mau_sac" class="form-control" required>
        <option value="">Chọn màu sắc</option>

        <?php if (!empty($mau_sacs) && is_array($mau_sacs)): ?>
            <?php foreach ($mau_sacs as $mau): ?>
                <option value="<?= $mau['id'] ?? '' ?>">
                    <?= htmlspecialchars($mau['ten_mau_sac'] ?? '') ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>

    </select>
</div>

<!-- ===== CHỌN DUNG LƯỢNG ===== -->
<div class="form-group mt-3">
    <label><strong>Dung lượng</strong></label>
    <select name="dung_luong" class="form-control" required>
        <option value="">Chọn dung lượng</option>

        <?php if (!empty($dung_luongs) && is_array($dung_luongs)): ?>
            <?php foreach ($dung_luongs as $dl): ?>
                <option value="<?= htmlspecialchars($dl['id'] ?? '') ?>">
                    <?= htmlspecialchars($dl['ten_dung_luong'] ?? $dl['ten'] ?? '') ?>
                </option>
            <?php endforeach ?>
        <?php endif ?>

    </select>
</div>

<!-- ===== SỐ LƯỢNG MUA ===== -->
<div class="form-group mt-3">
    <label><strong>Số lượng mua</strong></label>
    <input type="number"
           name="so_luong"
           value="1"
           min="1"
           max="<?= $sanpham['so_luong_tong'] ?>"
           class="form-control"
           required>
</div>

<!-- ===== NÚT THÊM GIỎ ===== -->
<input name="submit"
       <?php if (!isset($_SESSION['id'])) echo "disabled"; ?>
       class="btn btn-black py-3 px-5 text-light mt-3"
       type="submit"
       value="Thêm vào giỏ hàng">

<?php if (!isset($_SESSION['id'])): ?>
    <p class="mt-2">
        Bạn cần <a href="<?= BASE_URL ?>login">đăng nhập</a>
    </p>
<?php endif ?>

</form>
</div>
</div>

</div>
</section>
</div>

<?php include_once "./src/Views/client/components/footer.php"; ?>
<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>
</html>