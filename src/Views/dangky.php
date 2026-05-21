<!DOCTYPE html>
<html lang="en">
<style>
    .error {
        color: red;
    }
</style>

<head>
    <title>Đăng ký</title>

    <?php include_once "./src/Views/client/components/head.php"; ?>
</head>

<body>

<?php include_once "./src/Views/client/components/header.php"; ?>
<?php include_once "./src/Views/client/components/navbar.php"; ?>

<section class="ftco-section contact-section bg-light">
    <div class="container">
        <div class="row block-9">

            <div class="col-md-6 order-md-last d-flex">
                <div class="bg-white p-5 contact-form">
                    <h2>Đăng ký tài khoản</h2>

                    <form action="" method="post">

                        <div class="form-group">
                            <input type="text" class="form-control" name="tai_khoan" placeholder="Tài khoản">
                            <div class="error">
                                <?= isset($errors['tai_khoan']) ? "Không được để trống" : "" ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="password" class="form-control" name="mat_khau" placeholder="Mật khẩu">
                            <div class="error">
                                <?= isset($errors['mat_khau']) ? "Không được để trống" : "" ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="Email">
                            <div class="error">
                                <?= isset($errors['email']) ? "Không được để trống" : "" ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="text" class="form-control" name="dia_chi" placeholder="Địa chỉ">
                            <div class="error">
                                <?= isset($errors['dia_chi']) ? "Không được để trống" : "" ?>
                            </div>
                        </div>

                        <div class="form-controls">
                            <label>Giới tính</label>
                            <div class="controls">
                                <label class="radio-ctn">
                                    <input type="radio" name="gioi_tinh" value="1" checked>
                                    <span><strong>Nam</strong></span>
                                </label>

                                <label class="radio-ctn">
                                    <input type="radio" name="gioi_tinh" value="0">
                                    <span><strong>Nữ</strong></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="text" class="form-control" name="so_dien_thoai" placeholder="Số điện thoại">
                            <div class="error">
                                <?= isset($errors['so_dien_thoai']) ? "Không được để trống" : "" ?>
                            </div>
                        </div>

                        <div class="form-group text-center">
                            <input type="submit" name="submit"
                                value="Đăng ký"
                                class="bg-light text-primary btn btn-primary py-3 px-5 w-100">
                        </div>

                    </form>
                </div>
            </div>

            <div class="col-md-6 d-flex">
                <img src="<?= BASE_URL ?>public/images/admin.jpg" class="w-100">
            </div>

        </div>
    </div>
</section>

<?php include_once "./src/Views/client/components/footer.php"; ?>
<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>
</html>
