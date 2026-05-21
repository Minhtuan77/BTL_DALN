<div>
    <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
        <?= htmlspecialchars($title) ?>
    </h3>
</div>

<div class="card">

    <div class="text-center">
        <img style="width:400px"
            src="<?= BASE_URL . htmlspecialchars($sanpham['anh_chinh']) ?>"
            class="rounded">
    </div>

    <div class="card-body">

        <p><?= htmlspecialchars($sanpham['ten_san_pham']) ?></p>
        <p><?= htmlspecialchars($sanpham['mo_ta_ngan']) ?></p>
        <p><?= htmlspecialchars($sanpham['mo_ta']) ?></p>

        <div>
            <?php foreach ($danhmucs as $danhmuc): ?>
                <?php if ($sanpham['id_danh_mucs'] == $danhmuc['id']): ?>
                    <p>Danh mục: <?= htmlspecialchars($danhmuc['ten_danh_muc']) ?></p>
                <?php endif ?>
            <?php endforeach ?>
        </div>

        <div class="form-group">
            <label>Sản phẩm hiện có</label>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Màu sắc</th>
                        <th>Dung lượng</th>
                        <th>Số lượng</th>
                        <th>Giá gốc</th>
                        <th>Giá bán</th>
                        <th>Chức năng</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($bienthes as $bienthe): ?>
                        <?php if ($bienthe['id_san_phams'] == $sanpham['id']): ?>
                            <tr>
                                <td><?= htmlspecialchars($bienthe['ten_mau_sac']) ?></td>
                                <td><?= htmlspecialchars($bienthe['ten_dung_luong']) ?></td>
                                <td><?= htmlspecialchars($bienthe['so_luong']) ?></td>
                                <td><?= htmlspecialchars($bienthe['gia_goc']) ?></td>
                                <td><?= htmlspecialchars($bienthe['gia_ban']) ?></td>

                                <td>
                                    <a class="btn btn-success text-light"
                                        href="<?= BASE_URL ?>update-bien-the?id=<?= $bienthe['id'] ?>">
                                        Sửa
                                    </a>
                                </td>
                            </tr>
                        <?php endif ?>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

    </div>

    <div class="mx-3">
        <a class="btn btn-success text-light" href="<?= BASE_URL ?>admin-san-pham">
            Quay lại
        </a>
    </div>

</div>
