<div class="card">
    <div>
        <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
            <?= $title ?>
        </h3>
    </div>

    <div class="px-5 py-3 text-center">
        <a class="btn btn-success text-center" href="<?= BASE_URL ?>add-danh-muc">
            Thêm mới danh mục ++
        </a>
    </div>

    <div class="table-stats order-table ov-h">
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th>STT</th>
                    <th class="w-25">Mã danh mục</th>
                    <th class="w-50">Tên danh mục</th>
                    <th class="text-center">Chức năng</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($danhmucs)): ?>
                    <?php foreach ($danhmucs as $key => $danhmuc): ?>
                        <tr class="text-center">
                            <td><?= $key + 1 ?></td>
                            <td>DM_<?= $danhmuc['id'] ?></td>
                            <td><?= $danhmuc['ten_danh_muc'] ?></td>

                            <td>
                                <form action="<?= BASE_URL ?>delete-danh-muc" method="post">
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                        <input type="hidden" name="id" value="<?= $danhmuc['id'] ?>">

                                        <input
                                            onclick="return confirm('Bạn có chắc muốn xóa danh mục id: <?= $danhmuc['id'] ?>');"
                                            class="btn btn-danger"
                                            type="submit"
                                            value="Xóa"
                                        >

                                        <a
                                            class="btn btn-warning text-light"
                                            href="<?= BASE_URL ?>sua-danh-muc?id=<?= $danhmuc['id'] ?>"
                                        >
                                            Sửa
                                        </a>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>