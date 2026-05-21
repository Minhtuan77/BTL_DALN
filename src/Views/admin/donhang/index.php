<div class="card">
    <div>
        <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
            <?= $title ?>
        </h3>
    </div>

    <div class="table-stats order-table ov-h">
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th>STT</th>
                    <th>Mã đơn hàng</th>
                    <th>Tài khoản đặt</th>
                    <th>Ngày đặt hàng</th>
                    <th>Tổng tiền</th>
                    <th>Trạng Thái</th>
                    <th>Chức năng</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($donhangs as $key => $donhang): ?>
                    <tr class="text-center">

                        <td><?= $key + 1 ?></td>

                        <td>DH_<?= $donhang['id'] ?></td>

                        <?php foreach ($taikhoans as $taikhoan): ?>
                            <?php if ($donhang['id_tai_khoans'] == $taikhoan['id']): ?>
                                <td><?= $taikhoan['tai_khoan'] ?></td>
                            <?php endif ?>
                        <?php endforeach ?>

                        <td><?= $donhang['ngay_dat_hang'] ?></td>

                        <td><?= $donhang['tong_tien'] ?></td>

                        <?php foreach ($ttdonhang as $ttdh): ?>
                            <?php if ($donhang['trang_thai'] == $ttdh['id']): ?>
                                <td><?= $ttdh['ten_trang_thai'] ?></td>
                            <?php endif ?>
                        <?php endforeach ?>

                        <td>
                            <a
                                class="btn btn-success text-light"
                                href="<?= BASE_URL ?>detail-don-hang?id=<?= $donhang['id'] ?>"
                            >
                                Chi tiết
                            </a>
                        </td>

                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
