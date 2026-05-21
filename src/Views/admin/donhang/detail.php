<div class="card">

    <div class="text-title">
        <h3 class="text-center px-5 py-3 bg-secondary text-light">
            <?= $title ?>
        </h3>
    </div>

    <div class="form mt-3 mb-3 container">

        <h3>Thông tin đơn hàng</h3>

        <!--  FIX: giữ id khi submit -->
        <form action="<?= BASE_URL ?>detail-don-hang?id=<?= $donhang['id'] ?>" method="post">

            <!--  QUAN TRỌNG: hidden id -->
            <input type="hidden" name="id" value="<?= $donhang['id'] ?>">

            <div class="mb-3">
                <label>Mã đơn hàng</label>
                <input class="form-control" type="text" value="<?= $donhang['id'] ?>" readonly>
            </div>

            <div class="mb-3">
                <?php $trangThai = $donhang['trang_thai']; ?>
                <select class="form-select" name="trang_thai">

                    <option value="1" <?= $trangThai == 1 ? 'selected' : '' ?> <?= $trangThai > 1 ? 'disabled' : '' ?>>Chờ duyệt</option>
                    <option value="2" <?= $trangThai == 2 ? 'selected' : '' ?> <?= $trangThai > 2 ? 'disabled' : '' ?>>Xác nhận</option>
                    <option value="3" <?= $trangThai == 3 ? 'selected' : '' ?> <?= $trangThai < 2 || $trangThai > 3 ? 'disabled' : '' ?>>Đang giao</option>
                    <option value="4" <?= $trangThai == 4 ? 'selected' : '' ?> <?= $trangThai != 3 ? 'disabled' : '' ?>>Đã giao</option>
                    <option value="5" <?= $trangThai == 5 ? 'selected' : '' ?> <?= $trangThai > 2 ? 'disabled' : '' ?>>Hủy</option>

                </select>
            </div>

            <div class="mb-3">
                <label>Tên người nhận</label>
                <input class="form-control" value="<?= $donhang['ten_nguoi_nhan'] ?>" readonly>
            </div>

            <div class="mb-3">
                <label>Địa chỉ</label>
                <input class="form-control" value="<?= $donhang['dia_chi'] ?>" readonly>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input class="form-control" value="<?= $donhang['email'] ?>" readonly>
            </div>

            <div class="mb-3">
                <label>Số điện thoại</label>
                <input class="form-control" value="<?= $donhang['so_dien_thoai'] ?>" readonly>
            </div>

            <div class="mb-3">
                <label>Tổng tiền</label>
                <input class="form-control" value="<?= $donhang['tong_tien'] ?> VNĐ" readonly>
            </div>

            <div class="mb-3">
                <label>Ngày đặt hàng</label>
                <input class="form-control" value="<?= $donhang['ngay_dat_hang'] ?>" readonly>
            </div>

            <?php foreach ($thanhtoans as $thanhtoan): ?>
                <?php if ($donhang['id_thanh_toans'] == $thanhtoan['id']): ?>
                    <div class="mb-3">
                        <label>Hình thức thanh toán</label>
                        <input class="form-control" value="<?= $thanhtoan['ten_thanh_toan'] ?>" readonly>
                    </div>
                <?php endif ?>
            <?php endforeach ?>

            <div class="py-3">
                <input class="btn btn-primary" name="submit" type="submit" value="Lưu">

                <a class="btn btn-warning text-light" href="<?= BASE_URL ?>admin-don-hang">
                    Quay lại
                </a>
            </div>

        </form>
    </div>

    <div class="table-stats order-table ov-h">
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th>Stt</th>
                    <th>Tên sản phẩm</th>
                    <th>Ảnh</th>
                    <th>Màu</th>
                    <th>Dung lượng</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>

            <tbody class="text-center">

                <?php $tong = 0; ?>

                <?php foreach ($ctdonhangs as $key => $ct): ?>
                    <?php
                    $thanhTien = $ct['gia_ban'] * $ct['so_luong'];
                    $tong += $thanhTien;
                    ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= $ct['ten_san_pham'] ?></td>
                        <td>
                            <img style="width:100px" src="<?= BASE_URL . $ct['anh_chinh'] ?>">
                        </td>
                        <td><?= $ct['ten_mau_sac'] ?></td>
                        <td><?= $ct['ten_dung_luong'] ?></td>
                        <td><?= $ct['gia_ban'] ?></td>
                        <td><?= $ct['so_luong'] ?></td>
                        <td><?= $thanhTien ?></td>
                    </tr>
                <?php endforeach ?>

                <tr>
                    <td colspan="7">Tổng</td>
                    <td><?= $tong ?></td>
                </tr>

            </tbody>
        </table>
    </div>

</div>