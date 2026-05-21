<div class="card">

    <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
        <?= htmlspecialchars($title) ?>
    </h3>

    <div class="container my-3">

        <form method="post">

            <input type="hidden" name="id" value="<?= $bienthe['id'] ?>">
            <input type="hidden" name="id_san_phams" value="<?= $bienthe['id_san_phams'] ?>">

            <div class="form-group">

                <label>Sản phẩm biến thể</label>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Màu sắc</th>
                            <th>Dung lượng</th>
                            <th>Số lượng</th>
                            <th>Giá gốc</th>
                            <th>Giá bán</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>

                            <td>
                                <select class="form-control" name="id_mau_sacs">
                                    <?php foreach ($mausacs as $m): ?>
                                        <option value="<?= $m['id'] ?>"
                                            <?= $bienthe['id_mau_sacs']==$m['id']?'selected':'' ?>>
                                            <?= htmlspecialchars($m['ten_mau_sac']) ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            </td>

                            <td>
                                <select class="form-control" name="id_dung_luongs">
                                    <?php foreach ($dungluongs as $d): ?>
                                        <option value="<?= $d['id'] ?>"
                                            <?= $bienthe['id_dung_luongs']==$d['id']?'selected':'' ?>>
                                            <?= htmlspecialchars($d['ten_dung_luong']) ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            </td>

                            <td>
                                <input class="form-control"
                                    type="number"
                                    name="so_luong"
                                    value="<?= $bienthe['so_luong'] ?>">
                            </td>

                            <td>
                                <input class="form-control"
                                    type="number"
                                    name="gia_goc"
                                    value="<?= $bienthe['gia_goc'] ?>">
                            </td>

                            <td>
                                <input class="form-control"
                                    type="number"
                                    name="gia_ban"
                                    value="<?= $bienthe['gia_ban'] ?>">
                            </td>

                        </tr>
                    </tbody>
                </table>

            </div>

            <div class="text-center">
               <input class="btn btn-success" type="submit" name="submit" value="Sửa">
                <a class="btn btn-info" href="<?= BASE_URL ?>admin-san-pham">Quay lại</a>
            </div>

        </form>

    </div>
</div>
