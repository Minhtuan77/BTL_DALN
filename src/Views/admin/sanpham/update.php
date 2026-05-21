<div class="card">

    <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
        <?= htmlspecialchars($title) ?>
    </h3>

    <div class="container my-3">

        <form method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Mã sản phẩm</label>
                <input class="form-control" name="id"
                    value="<?= $sanpham['id'] ?>" readonly>
            </div>

            <div class="mb-3">
                <label>Tên sản phẩm</label>
                <input class="form-control"
                    name="ten_san_pham"
                    value="<?= htmlspecialchars($sanpham['ten_san_pham']) ?>">
            </div>

            <!-- ẢNH -->
            <?php
            $imgs = ['anh_chinh','anh_phu_1','anh_phu_2','anh_phu_3'];
            foreach ($imgs as $img):
            ?>

                <div class="mb-3">
                    <label><?= $img ?></label>
                    <input class="form-control" type="file" name="<?= $img ?>">
                    <img width="120"
                        src="<?= BASE_URL . htmlspecialchars($sanpham[$img]) ?>">
                </div>

            <?php endforeach ?>

            <div class="mb-3">
                <label>Mô tả ngắn</label>
                <input class="form-control"
                    name="mo_ta_ngan"
                    value="<?= htmlspecialchars($sanpham['mo_ta_ngan']) ?>">
            </div>

            <div class="mb-3">
                <label>Mô tả</label>
                <textarea class="form-control"
                    name="mo_ta"><?= htmlspecialchars($sanpham['mo_ta']) ?></textarea>
            </div>

            <!-- DANH MỤC -->
            <div class="mb-3">
                <select class="form-select" name="id_danh_mucs">

                    <?php foreach ($danhmucs as $danhmuc): ?>
                        <option value="<?= $danhmuc['id'] ?>"
                            <?= $sanpham['id_danh_mucs']==$danhmuc['id']?'selected':'' ?>>
                            <?= htmlspecialchars($danhmuc['ten_danh_muc']) ?>
                        </option>
                    <?php endforeach ?>

                </select>
            </div>

            <div class="text-center">
               <input class="btn btn-success" type="submit" name="submit" value="Cập nhật">
                <a class="btn btn-info" href="<?= BASE_URL ?>admin-san-pham">Quay lại</a>
            </div>

        </form>

    </div>
</div>
