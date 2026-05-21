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

    <div class="hero-wrap hero-bread" style="background-color:whitesmoke;">
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center">
                <div class="col-md-9 ftco-animate text-center">
                    <p class="breadcrumbs"><span>Cửa hàng</span></p>
                    <h1 class="mb-0 bread">sản phẩm</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="ftco-section bg-light">
        <div class="container">

            <!-- SEARCH -->
            <div>
                <div class="search" style="width: 25%;margin-left: 75%;">
                    <form action="" method="get">
                        <div class="form-group" style="display: flex;">
                            <input class="form-control" type="search" name="search" placeholder="Bạn tìm gì...">
                            <input class="bg-primary btn-primary text-center"
                                   style="border-color: #ffa45c;width: 100px;"
                                   name="btn-search"
                                   type="submit"
                                   value="Tìm">
                        </div>
                    </form>
                </div>
            </div>

            <div class="row">

                <!-- PRODUCT LIST -->
                <div class="col-md col-lg order-md-last">
                    <div class="row">

                        <?php foreach ($sanphams as $sanpham): ?>
                            <div class="col-sm-3 col-md-3 col-lg-3 ftco-animate">
                                <div class="product">

                                    <a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $sanpham['id'] ?>" class="img-prod">
                                        <img style="min-height: 250px;object-fit: cover;"
                                             class="img-fluid"
                                             src="<?= BASE_URL . $sanpham['anh_chinh'] ?>"
                                             alt="<?= $sanpham['ten_san_pham'] ?>">
                                    </a>

                                    <div class="text py-3 px-3" style="height: 150px;">
                                        <h3 style="height: 50px;">
                                            <a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $sanpham['id'] ?>">
                                                <?= $sanpham['ten_san_pham'] ?>
                                            </a>
                                        </h3>

                                        <div class="mb-3">
                                            <p class="price">
                                                <span class="mr-2 price-sale">
                                                    <?= $sanpham['gia_thap_nhat']; ?>
                                                    <span style="font-size: 10px;">₫</span>
                                                </span>
                                            </p>
                                        </div>

                                        <div class="rating" style="float: right;">
                                            <?php foreach ($danhGias as $danhGia): ?>
                                                <?php if ($sanpham['id'] == $danhGia['id_san_phams']): ?>
                                                    <p class="text-right text-primary">
                                                        <i class="fa-solid fa-star"></i> <?= $danhGia['diem_so'] ?>
                                                    </p>
                                                <?php endif ?>
                                            <?php endforeach ?>
                                        </div>

                                        <p class="bottom-area d-flex px-3">
                                            <a href="<?= BASE_URL ?>chi-tiet-san-pham?id=<?= $sanpham['id'] ?>"
                                               class="buy-now text-center py-2">
                                                Mua sản phẩm
                                            </a>
                                        </p>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach ?>

                    </div>
                </div>

                <!-- DANH MỤC -->
                <div class="col-md-4 col-lg-2 sidebar">
                    <div class="sidebar-box-2">
                        <h2 class="heading mb-4"><a href="#">Hãng</a></h2>

                        <ul>
                            <form action="" method="post">
                                <select name="id_danhmuc" class="form-control">

                                    <option value="all">Tất cả</option>

                                    <?php foreach ($danhmucs as $danhmuc): ?>
                                        <option value="<?= $danhmuc['id'] ?>">
                                            <?= $danhmuc['ten_danh_muc'] ?>
                                        </option>
                                    <?php endforeach ?>

                                </select>

                                <input type="submit" name="submit" class="form-control" value="Tìm">
                            </form>
                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<?php include_once "./src/Views/client/components/footer.php" ?>

<div id="ftco-loader" class="show fullscreen"></div>

<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>
</html>
