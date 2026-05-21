<div class="card">
    <div>
        <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
            <?= $title ?? '' ?>
        </h3>
    </div>

    <div class="container my-3">
        <form method="post">

            <?php
            function showError($check, $checkForm, $emptyMsg, $existMsg){
                if($check){
                    echo "<div class='form-text text-danger'>$emptyMsg</div>";
                }elseif($checkForm){
                    echo "<div class='form-text text-danger'>$existMsg</div>";
                }
            }
            ?>

            <div class="mb-3">
                <label class="lable-control">Tên mã</label>
                <input class="form-control" type="text" name="ten_ma">
                <?php showError($check ?? false,$checkForm ?? false,"Vui lòng điền tên mã","Đã tồn tại"); ?>
            </div>

            <div class="mb-3">
                <label class="lable-control">Shortcode</label>
                <input class="form-control" type="text" name="shortcode">
                <?php showError($check ?? false,$checkForm ?? false,"Không được để trống","Đã tồn tại"); ?>
            </div>

            <div class="mb-3">
                <label class="lable-control">Mức giảm</label>
                <input class="form-control" type="text" name="muc_giam">
                <?php showError($check ?? false,$checkForm ?? false,"Không được để trống","Đã tồn tại"); ?>
            </div>

            <div class="mb-3">
                <label class="lable-control">Ngày bắt đầu</label>
                <input class="form-control" type="datetime-local" name="ngay_tao">
                <?php showError($check ?? false,$checkForm ?? false,"Vui lòng chọn ngày",""); ?>
            </div>

            <div class="mb-3">
                <label class="lable-control">Ngày hết hạn</label>
                <input class="form-control" type="datetime-local" name="ngay_het_han">
                <?php showError($check ?? false,$checkForm ?? false,"Vui lòng chọn ngày",""); ?>
            </div>

            <div class="text-center">
                <input name="submit" class="btn btn-success" type="submit" value="Thêm mới">

                <a class="btn btn-info text-light" href="<?= BASE_URL ?>admin-giam-gia">
                    Quay lại
                </a>
            </div>

        </form>
    </div>
</div>