<div class="card">
    <div class="">
        <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
            <?= htmlspecialchars($title) ?>
        </h3>
    </div>

    <div class="px-5 py-3 text-center">
        <a class="btn btn-success" href="<?= BASE_URL ?>add-san-pham">Thêm mới sản phẩm</a>
    </div>

    <div class="table-stats order-table ov-h">
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th>Mã sản phẩm</th>
                    <th>Tên sản phẩm</th>
                    <th>Ảnh đại diện</th>
                    <th>Ngày đăng</th>
                    <th>Danh mục</th>
                    <th>Chức năng</th>
                </tr>
            </thead>

            <tbody class="text-center">
                <?php foreach ($sanphams as $sanpham): ?>
                    <tr>
                        <td><?= htmlspecialchars($sanpham['id']) ?></td>
                        <td><?= htmlspecialchars($sanpham['ten_san_pham']) ?></td>

                        <td>
                            <img style="width:100px"
                                src="<?= BASE_URL . htmlspecialchars($sanpham['anh_chinh']) ?>"
                                alt="ảnh chính">
                        </td>

                        <td><?= htmlspecialchars($sanpham['ngay_tao']) ?></td>
                        <td><?= htmlspecialchars($sanpham['id_danh_mucs']) ?></td>

                        <td>
                            <form action="<?= BASE_URL ?>delete-san-pham" method="post">
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">

                                    <input type="hidden" name="id" value="<?= $sanpham['id'] ?>">

                                    <input
                                        onclick="return confirm('Bạn có chắc muốn xóa sản phẩm id: <?= $sanpham['id'] ?>');"
                                        class="btn btn-danger"
                                        type="submit"
                                        value="Xóa">

                                    <a class="btn btn-warning text-light"
                                        href="<?= BASE_URL ?>sua-san-pham?id=<?= $sanpham['id'] ?>">
                                        Sửa
                                    </a>

                                    <a class="btn btn-success text-light"
                                        href="<?= BASE_URL ?>detail-san-pham?id=<?= $sanpham['id'] ?>">
                                        Chi tiết
                                    </a>

                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
