<div class="card">
    <div class="text-title">
        <h3 class="text-center px-5 py-3 bg-secondary text-light">
            <?= htmlspecialchars($title) ?>
        </h3>
    </div>

    <div class="form mt-3 mb-3 container">
        <form action="" method="post">

            <input type="hidden"
                   name="id"
                   value="<?= $taikhoan['id'] ?>">

            <div class="mb-3">
                <label>Tên đăng nhập</label>
                <input class="form-control"
                       value="<?= htmlspecialchars($taikhoan['tai_khoan']) ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input class="form-control"
                       value="<?= htmlspecialchars($taikhoan['email']) ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Số điện thoại</label>
                <input class="form-control"
                       value="<?= htmlspecialchars($taikhoan['so_dien_thoai']) ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Địa chỉ</label>
                <input class="form-control"
                       value="<?= htmlspecialchars($taikhoan['dia_chi']) ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Vai trò</label>

                <select class="form-select" name="trang_thai">

                    <option value="1"
                        <?= $taikhoan['trang_thai'] == 1 ? 'selected' : '' ?>>
                        User
                    </option>

                    <option value="2"
                        <?= $taikhoan['trang_thai'] == 2 ? 'selected' : '' ?>>
                        Admin
                    </option>

                    <option value="3"
                        <?= $taikhoan['trang_thai'] == 3 ? 'selected' : '' ?>>
                        Block
                    </option>

                </select>
            </div>

            <div class="py-3">
                <button class="btn btn-primary" name="submit">
                    Lưu
                </button>

                <a class="btn btn-warning text-light"
                   href="<?= BASE_URL ?>admin-tai-khoan">
                    Quay lại
                </a>
            </div>

        </form>
    </div>
</div>
