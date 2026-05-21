<div class="card">
    <div>
        <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
            <?= $title ?? '' ?>
        </h3>
    </div>

    <div class="px-5 py-3 text-center">
        <a class="btn btn-success" href="<?= BASE_URL ?>add-giam-gia">
            Thêm mới mã giảm giá
        </a>
    </div>

    <div class="table-stats order-table ov-h">
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th>STT</th>
                    <th>Tên mã giảm giá</th>
                    <th>Shortcode</th>
                    <th>Mức giảm giá</th>
                    <th>Ngày tạo</th>
                    <th>Ngày hết hạn</th>
                    <th>Trạng thái</th>
                    <th>Chức năng</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($giamgias ?? [] as $key => $giamgia) : ?>
                    <tr class="text-center">
                        <td><?= $key + 1 ?></td>
                        <td><?= $giamgia['ten_ma'] ?? '' ?></td>
                        <td><?= $giamgia['shortcode'] ?? '' ?></td>
                        <td><?= $giamgia['muc_giam'] ?? '' ?></td>
                        <td><?= $giamgia['ngay_tao'] ?? '' ?></td>
                        <td><?= $giamgia['ngay_het_han'] ?? '' ?></td>

                        <td>
                            <?= ($giamgia['trang_thai'] ?? 0) == 1
                                ? 'Còn hạn sử dụng'
                                : 'Hết hạn sử dụng' ?>
                        </td>

                        <td>
                            <form action="<?= BASE_URL ?>return-giam-gia" method="post">
                                <input type="hidden" name="id" value="<?= $giamgia['id'] ?? '' ?>">

                                <input
                                    onclick="return confirm('Bạn có chắc muốn khôi phục mã giảm giá ID: <?= $giamgia['id'] ?? '' ?> ?');"
                                    class="btn btn-warning"
                                    type="submit"
                                    value="Khôi phục"
                                >
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>

        <div class="text-center mx-3">
            <a class="btn btn-info text-light" href="<?= BASE_URL ?>admin-giam-gia">
                Quay lại
            </a>
        </div>
    </div>
</div>