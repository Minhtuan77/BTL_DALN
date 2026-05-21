<div class="container-fluid mt-4">

<h2 class="mb-4 fw-bold"> Dashboard Thống Kê</h2>

<div class="row g-4">

<!-- Tài khoản -->
<div class="col-xl-3 col-md-6">
<div class="card bg-primary text-white shadow h-100 dashboard-card">
<div class="card-body d-flex justify-content-between align-items-center">
<div>
<h6 class="text-uppercase">Tài khoản</h6>
<h3><?= $tongTaiKhoan ?? 0 ?></h3>
</div>
<i class="fa fa-users fa-2x"></i>
</div>
</div>
</div>

<!-- Đơn hàng -->
<div class="col-xl-3 col-md-6">
<div class="card bg-success text-white shadow h-100 dashboard-card">
<div class="card-body d-flex justify-content-between align-items-center">
<div>
<h6 class="text-uppercase">Đơn hàng</h6>
<h3><?= $tongDonHang ?? 0 ?></h3>
</div>
<i class="fa fa-shopping-cart fa-2x"></i>
</div>
</div>
</div>

<!-- Sản phẩm -->
<div class="col-xl-3 col-md-6">
<div class="card bg-warning text-white shadow h-100 dashboard-card">
<div class="card-body d-flex justify-content-between align-items-center">
<div>
<h6 class="text-uppercase">Sản phẩm</h6>
<h3><?= $tongSanPham ?? 0 ?></h3>
</div>
<i class="fa fa-box fa-2x"></i>
</div>
</div>
</div>

<!-- Doanh thu -->
<div class="col-xl-3 col-md-6">
<div class="card bg-danger text-white shadow h-100 dashboard-card">
<div class="card-body d-flex justify-content-between align-items-center">
<div>
<h6 class="text-uppercase">Doanh thu</h6>
<h3><?= number_format($doanhThu ?? 0) ?> đ</h3>
</div>
<i class="fa fa-money-bill fa-2x"></i>
</div>
</div>
</div>

</div>

<!-- BIỂU ĐỒ DOANH THU -->

<div class="card mt-5 shadow">

<div class="card-header bg-dark text-white">
📈 Biểu đồ doanh thu theo tháng
</div>

<div class="card-body">

<canvas id="doanhThuChart" height="120"></canvas>

</div>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('doanhThuChart');

new Chart(ctx, {

type: 'line',

data: {

labels: <?= $labels ?? '[]' ?>,

datasets: [{

label: 'Doanh thu (VNĐ)',

data: <?= $dataDoanhThu ?? '[]' ?>,

borderColor: '#007bff',

backgroundColor: 'rgba(0,123,255,0.2)',

fill: true,

tension: 0.4,

pointRadius: 5,

pointBackgroundColor: '#007bff'

}]

},

options: {

responsive: true,

plugins: {

legend: {

display: true

},

tooltip: {

callbacks: {

label: function(context) {

return context.raw.toLocaleString() + " đ";

}

}

}

},

scales: {

y: {

beginAtZero: true,

ticks: {

callback: function(value) {

return value.toLocaleString() + " đ";

}

}

}

}

}

});

</script>


<style>

.dashboard-card{
transition: all 0.3s;
}

.dashboard-card:hover{
transform: translateY(-5px);
box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

</style>