<div class="form-group">
    <label>Biến thể sản phẩm</label>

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
                    <select class="form-control" name="id_mau_sacs[]">
                        <?php if (!empty($mausacs)): ?>
                            <?php foreach ($mausacs as $m): ?>
                                <option value="<?= $m['id'] ?>">
                                    <?= htmlspecialchars($m['ten_mau_sac']) ?>
                                </option>
                            <?php endforeach ?>
                        <?php endif ?>
                    </select>
                </td>

                <td>
                    <select class="form-control" name="id_dung_luongs[]">
                        <?php if (!empty($dungluongs)): ?>
                            <?php foreach ($dungluongs as $d): ?>
                                <option value="<?= $d['id'] ?>">
                                    <?= htmlspecialchars($d['ten_dung_luong']) ?>
                                </option>
                            <?php endforeach ?>
                        <?php endif ?>
                    </select>
                </td>

                <td>
                    <input class="form-control" type="number" name="so_luong[]" value="0">
                </td>

                <td>
                    <input class="form-control" type="number" name="gia_goc[]" value="0">
                </td>

                <td>
                    <input class="form-control" type="number" name="gia_ban[]" value="0">
                </td>

            </tr>
        </tbody>
    </table>
</div>