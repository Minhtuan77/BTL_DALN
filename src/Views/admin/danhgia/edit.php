<div class="card">
    <div>
        <h3 class="cart-title text-center px-5 py-3 bg-secondary text-light">
            <?= $title ?? 'Sửa đánh giá' ?>
        </h3>
    </div>

    <div class="px-5 py-4">

        <form action="<?= BASE_URL ?>update-danh-gia" method="POST">

            <!-- ID -->
            <input type="hidden" name="id" value="<?= $_GET['id'] ?? '' ?>">

            <div class="mb-3">
                <label class="form-label">Điểm số</label>
                <input 
                    type="number" 
                    name="diem_so" 
                    class="form-control"
                    min="1"
                    max="5"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Nội dung</label>
                <textarea 
                    name="noi_dung" 
                    class="form-control" 
                    rows="4"
                    required
                ></textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">
                    Cập nhật
                </button>

                <a href="<?= BASE_URL ?>admin-danh-gia" class="btn btn-secondary">
                    Quay lại
                </a>
            </div>

        </form>

    </div>
</div>