<!DOCTYPE html>
<html lang="en">
<head>
    <title>Đăng nhập</title>

    <?php include_once "./src/Views/client/components/head.php"; ?>
</head>

<body>

<?php include_once "./src/Views/client/components/header.php"; ?>
<?php include_once "./src/Views/client/components/navbar.php"; ?>

<section class="ftco-section contact-section bg-light pb-0">
    <div class="container">
        <div class="row block-9">

            <div class="col-md-6 order-md-last d-flex">
                <div class="bg-white p-5 contact-form">

                    <form action="" method="post">

                        <div class="form-group">
                            <input type="text" class="form-control" name="tai_khoan" placeholder="Tài khoản">

                            <?php if (!empty($validate['tai_khoan'])) : ?>
                                <div class="form-text validate-text">Vui lòng điền tài khoản</div>
                            <?php endif ?>
                        </div>

                        <div class="form-group">
                            <input type="password" class="form-control" name="mat_khau" placeholder="Mật khẩu">

                            <?php if (!empty($validate['mat_khau'])) : ?>
                                <div class="form-text validate-text">Vui lòng điền mật khẩu</div>
                            <?php endif ?>

                            <?php if (!empty($checkForm)) : ?>
                                <div class="form-text validate-text">
                                    Tài khoản hoặc mật khẩu không chính xác
                                </div>
                            <?php endif ?>
                        </div>

                        <div class="form-group text-center">
                            <input name="btn-submit"
                                   type="submit"
                                   value="Đăng nhập"
                                   class="btn btn-primary py-3 px-5 w-50">
                        </div>

                    </form>

                    <div class="form-group text-center">
                        <a href="<?= BASE_URL ?>dang-ky"
                           class="bg-light text-primary btn btn-primary py-3 px-5 w-100">
                           Đăng ký
                        </a>
                    </div>

                    <div class="form-group text-end">
                        <a style="text-decoration: underline;" href="<?= BASE_URL ?>quen-mat-khau">
                            Quên mật khẩu
                        </a>
                    </div>

                </div>
            </div>

            <div class="col-md-6 d-flex">
                <img src="<?= BASE_URL ?>public/siber.jpg" class="w-100">
            </div>

        </div>
    </div>
</section>

<?php include_once "./src/Views/client/components/footer.php"; ?>
<?php include_once "./src/Views/client/components/javascript.php"; ?>

</body>
</html>
