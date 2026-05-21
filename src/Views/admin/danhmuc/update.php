<div class="card">
    <div class="text-title">
        <h3 class="text-center px-5 py-3 bg-secondary text-light">
            <?= $title ?>
        </h3>
    </div>

    <div class="form mt-3 mb-3 container">
        <form action="" method="post">

            <div class="mb-3">
                <label class="label-control">Mã danh mục</label>

                <input
                    class="form-control"
                    type="text"
                    name="id"
                    value="<?= $danhmuc['id'] ?>"
                    readonly
                >
            </div>

            <div class="mb-3">
                <label class="label-control">Tên danh mục</label>

                <input
                    class="form-control"
                    type="text"
                    name="ten_danh_muc"
                    value="<?= $danhmuc['ten_danh_muc'] ?>"
                >

                <?php if (!empty($check)): ?>
                    <div class="form-text text-danger">
                        Vui lòng điền tên danh mục
                    </div>
                <?php endif ?>

                <?php if (empty($check) && !empty($checkForm)): ?>
                    <div class="form-text text-danger">
                        Tên danh mục bị trùng lặp
                    </div>
                <?php endif ?>
            </div>

            <div class="py-3">
                <input class="btn btn-primary" name="submit" type="submit" value="Lưu">

                <a class="btn btn-warning text-light" href="<?= BASE_URL ?>admin-danhmuc">
                    Quay lại
                </a>
            </div>

        </form>
    </div>
</div>