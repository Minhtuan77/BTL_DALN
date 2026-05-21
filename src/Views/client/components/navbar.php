<?php
use MVC\Models\DanhMuc;
use MVC\Models\GioHang;

$danhmucs = (new DanhMuc)->all();
?>

<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light">
    <div class="container">

        <a href="<?= BASE_URL ?>" class="logo">
            <img class="logo-img"
                 src="<?= BASE_URL ?>public/Remove-bg.ai_1720090322958.png">
        </a>

        <div class="collapse navbar-collapse">

            <ul class="navbar-nav ml-auto">

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>" class="nav-link">Trang chủ</a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>cua-hang" class="nav-link">Cửa hàng</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown">
                        Danh mục
                    </a>

                    <div class="dropdown-menu">
                        <?php foreach ($danhmucs as $dm): ?>
                            <a class="dropdown-item"
                               href="<?= BASE_URL ?>loaddanhmuc?id=<?= $dm['id'] ?>">
                                <?= htmlspecialchars($dm['ten_danh_muc']) ?>
                            </a>
                        <?php endforeach ?>
                    </div>
                </li>

                <!-- LOGIN / LOGOUT -->
                <?php if (isset($_SESSION['tai_khoan'])) : ?>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>tai-khoan" class="nav-link">
                            Xin chào <?= $_SESSION['tai_khoan'] ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>logout" class="nav-link">
                            Đăng xuất
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>login" class="nav-link">
                            Đăng nhập
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>dang_ky" class="nav-link">
                            Đăng ký
                        </a>
                    </li>

                <?php endif ?>

                <!-- GIỎ HÀNG -->
                <?php
                if (isset($_SESSION['tai_khoan']['id'])) {
                    $count = (new GioHang)->count($_SESSION['tai_khoan']['id']);
                    $soLuong = $count['so_luong'] ?? 0;
                } else {
                    $soLuong = 0;
                }
                ?>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>gio-hang" class="nav-link">
                        🛒 <?= $soLuong ?>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>
