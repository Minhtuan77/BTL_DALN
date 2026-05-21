<div class="card">
    <div>
        <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
            <?= htmlspecialchars($title) ?>
        </h3>
    </div>

    <div class="table-stats order-table ov-h">
        <table class="table table-bordered">
            <thead>
                <tr class="text-center">
                    <th>STT</th>
                    <th>Tên đăng nhập</th>
                    <th>Email</th>
                    <th>SĐT</th>
                    <th>Địa chỉ</th>
                    <th>Vai trò</th>
                    <th>Chức năng</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($taikhoans as $key => $taikhoan) : ?>
                    <tr class="text-center">
                        <td><?= $key + 1 ?></td>

                        <td><?= htmlspecialchars($taikhoan['tai_khoan']) ?></td>
                        <td><?= htmlspecialchars($taikhoan['email']) ?></td>
                        <td><?= htmlspecialchars($taikhoan['so_dien_thoai']) ?></td>
                        <td><?= htmlspecialchars($taikhoan['dia_chi']) ?></td>

                        <td>
                            <?php
                            switch ($taikhoan['trang_thai']) {
                                case 1:
                                    echo '<span class="badge bg-primary">User</span>';
                                    break;
                                case 2:
                                    echo '<span class="badge bg-success">Admin</span>';
                                    break;
                                default:
                                    echo '<span class="badge bg-danger">Block</span>';
                            }
                            ?>
                        </td>

                        <td>
                            <div style="display:flex; gap:10px; justify-content:center">

                                <a class="btn btn-warning text-light"
                                   href="<?= BASE_URL ?>sua-tai-khoan?id=<?= $taikhoan['id'] ?>">
                                    Sửa
                                </a>

                                <form action="<?= BASE_URL ?>delete-tai-khoan"
                                      method="post"
                                      onsubmit="return confirm('Bạn có chắc muốn xoá tài khoản này?')">

                                    <input type="hidden" name="id"
                                           value="<?= $taikhoan['id'] ?>">

                                    <button class="btn btn-danger">
                                        Xoá
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
