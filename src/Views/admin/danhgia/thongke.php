<div class="card">
    <div>
        <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
            <?= $title ?>
        </h3>
    </div>

    <div class="px-5 py-3 text-center">
        <a class="btn btn-primary text-end" href="<?= BASE_URL ?>admin-danh-gia">
            Quay lại
        </a>
    </div>

    <div class="table-stats order-table ov-h">
        <table class="table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Hình ảnh</th>
                    <th>Điểm số trung bình</th>
                    <th>Số lần đánh giá</th>
                    <th>Chỉnh sửa</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($thongke as $tk): ?>
                    <tr>
                        <td><?= $tk['ten_san_pham'] ?></td>

                        <td>
                            <img 
                                src="<?= BASE_URL . $tk['anh_chinh'] ?>" 
                                width="80"
                            >
                        </td>

                        <td><?= $tk['danh_gia_trung_binh'] ?></td>
                        <td><?= $tk['tong_trung_binh'] ?></td>
<td>
    <a 
        href="<?= BASE_URL ?>edit-danh-gia?id=<?= $tk['id_san_phams'] ?>" 
        class="btn btn-warning"
    >
        Sửa
    </a>
</td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
