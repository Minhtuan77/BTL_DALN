<div class="card">
    <div>
        <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
            <?= htmlspecialchars($title) ?>
        </h3>
    </div>

    <div class="container my-3">
        <div class="form">

            <form action="" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="lable-control">Tên sản phẩm</label>
                    <input class="form-control" type="text" name="ten_san_pham">

                    <?php if ($check): ?>
                        <div class='form-text text-danger'>Vui lòng điền tên sản phẩm</div>
                    <?php elseif ($checkForm): ?>
                        <div class='form-text text-danger'>Đã tồn tại</div>
                    <?php endif ?>
                </div>

                <!-- ẢNH -->
                <div class="mb-3">
                    <label class="lable-control">Ảnh chính</label>
                    <input class="form-control" type="file" name="anh_chinh">
                </div>

                <div class="mb-3">
                    <label class="lable-control">Ảnh 1</label>
                    <input class="form-control" type="file" name="anh_phu_1">
                </div>

                <div class="mb-3">
                    <label class="lable-control">Ảnh 2</label>
                    <input class="form-control" type="file" name="anh_phu_2">
                </div>

                <div class="mb-3">
                    <label class="lable-control">Ảnh 3</label>
                    <input class="form-control" type="file" name="anh_phu_3">
                </div>

                <!-- MÔ TẢ -->
                <div class="mb-3">
                    <label class="lable-control">Mô tả ngắn</label>
                    <input class="form-control" type="text" name="mo_ta_ngan">
                </div>

                <div class="mb-3">
                    <label class="lable-control">Mô tả</label>
                    <textarea class="form-control" name="mo_ta" rows="3"></textarea>
                </div>

                <!-- DANH MỤC -->
                <div class="mb-3">
                    <select class="form-select" name="id_danh_mucs">
                        <option value="">Chọn danh mục</option>

                        <?php foreach ($danhmucs as $danhmuc): ?>
                            <option value="<?= $danhmuc['id'] ?>">
                                <?= htmlspecialchars($danhmuc['ten_danh_muc']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>

                    <?php if ($check): ?>
                        <div class='form-text text-danger'>Danh mục không được để trống</div>
                    <?php endif ?>
                </div>

                <!-- BIẾN THỂ -->
                <?php include __DIR__ . '/_variantForm.php'; ?>

                <div class="text-center">
                    <input name="submit" class="btn btn-success" type="submit" value="Thêm mới">
                    <a class="btn btn-info" href="<?= BASE_URL ?>admin-san-pham">Quay lại</a>
                </div>

            </form>

        </div>
    </div>
</div>
