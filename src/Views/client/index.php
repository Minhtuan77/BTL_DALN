<!DOCTYPE html>
<html lang="en">

<head>
  <title><?= $title ?? 'Trang chủ' ?></title>

  <?php include_once "./src/Views/client/components/head.php"; ?>
</head>

<body class="goto-here">

<?php include_once "./src/Views/client/components/header.php"; ?>
<?php include_once "./src/Views/client/components/navbar.php"; ?>

<section id="home-section" class="hero">

<div class="home-slider js-fullheight owl-carousel">

<!-- SLIDER 1 -->
<div class="slider-item js-fullheight">

<div class="overlay"></div>

<div class="container-fluid p-0">
<div class="row d-md-flex no-gutters slider-text js-fullheight align-items-center justify-content-end">

<div class="one-third order-md-last img js-fullheight"
     style="background-image:url(<?= BASE_URL ?>public/images/blackpinkSamSung.jpg);">
</div>

<div class="one-forth d-flex js-fullheight align-items-center ftco-animate">
<div class="text">

<h2>Khám Phá Những Chiếc Điện Thoại Thời Thượng</h2>
<span class="subheading">Thương Mại điện tử</span>

<div class="horizontal">

<h1 class="mb-4 mt-3">
Bắt Lấy Phong Cách <br><span>Và Đẳng Cấp Riêng</span>
</h1>

<p>
Camera Đỉnh Cao: Camera với độ phân giải cao, nhiều tính năng chụp ảnh chuyên nghiệp.
</p>

<p>
<a href="<?= BASE_URL ?>cua-hang" class="btn btn-primary px-5 py-3 mt-3">
Xem ngay
</a>
</p>

</div>
</div>
</div>
</div>
</div>
</div>


<!-- SLIDER 2 -->
<div class="slider-item js-fullheight">

<div class="overlay"></div>

<div class="container-fluid p-0">
<div class="row d-flex no-gutters slider-text js-fullheight align-items-center justify-content-end">

<div class="one-third order-md-last img js-fullheight"
     style="background-image:url(<?= BASE_URL ?>public/images/selfie-la-gi.jpg);">
</div>

<div class="one-forth d-flex js-fullheight align-items-center ftco-animate">

<div class="text">

<span class="subheading">Thương mại điện tử TCN</span>

<h1 class="mb-4 mt-3">
Những chiếc điện thoại hiện đại <span>SANG TRỌNG</span>
</h1>

<p>
Điện thoại tầm trung là sự lựa chọn hoàn hảo cho người dùng.
</p>

<p>
<a href="<?= BASE_URL ?>cua-hang" class="btn btn-primary px-5 py-3 mt-3">
Mua ngay
</a>
</p>

</div>
</div>
</div>
</div>
</div>
</div>

</div>
</section>


<!-- SẢN PHẨM MỚI -->
<section class="ftco-section bg-light">

<div class="container">
<div class="row justify-content-center mb-3 pb-3">
<div class="col-md-12 heading-section text-center ftco-animate">
<h2 class="mb-4">Sản Phẩm Mới</h2>
</div>
</div>
</div>

<div class="container">
<div class="row">

<?php foreach ($trangchu as $h): ?>

<div class="col-6 col-md-4 col-lg-3 ftco-animate">

<div class="product">

<a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $h['id'] ?>"
   class="img-prod">

<img class="img-fluid" src="<?= BASE_URL . $h['anh_chinh'] ?>">

<div class="overlay"></div>
</a>

<div class="text py-3 px-3">

<h3>
<a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $h['id'] ?>">
<?= $h['ten_san_pham'] ?>
</a>
</h3>

<p class="bottom-area d-flex px-3">

<a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $h['id'] ?>"
   class="add-to-cart text-center py-2 mr-1">

<span>Chi tiết</span>

</a>

</p>

</div>
</div>
</div>

<?php endforeach ?>

</div>
</div>

</section>


<!-- SUBSCRIBE -->
<section class="ftco-section-parallax">

<div class="parallax-img d-flex align-items-center">
<div class="container">

<div class="row d-flex justify-content-center py-5">
<div class="col-md-7 text-center heading-section ftco-animate">

<h2>Theo dõi chúng tôi</h2>

<form action="#" class="subscribe-form mt-4">

<div class="form-group d-flex">
<input type="text" class="form-control" placeholder="Nhập email của bạn!">
<input type="submit" value="Gửi" class="submit px-3">
</div>

</form>

</div>
</div>

</div>
</div>

</section>


<?php include_once "./src/Views/client/components/footer.php"; ?>


<div id="ftco-loader" class="show fullscreen">
<svg class="circular" width="48px" height="48px">
<circle class="path-bg" cx="24" cy="24" r="22"/>
<circle class="path" cx="24" cy="24" r="22"/>
</svg>
</div>

<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>

</html>
<style>
     .product img{
height:250px;
object-fit:cover;
}
</style>