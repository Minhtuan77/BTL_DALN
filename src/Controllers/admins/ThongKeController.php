<?php

namespace MVC\Controllers\admins;

use MVC\Controller;
use MVC\Models\TaiKhoan;
use MVC\Models\SanPham;
use MVC\Models\DonHang;

class ThongKeController extends Controller
{
    public function index()
{
    $data = [];
    $data['title'] = "Thống kê";

    $taiKhoanModel = new TaiKhoan();
    $donHangModel = new DonHang();
    $sanPhamModel = new SanPham();

    $data['tongTaiKhoan'] = $taiKhoanModel->count();
    $data['tongDonHang'] = $donHangModel->count();
    $data['tongSanPham'] = $sanPhamModel->count();
    $data['doanhThu'] = $donHangModel->sumDoanhThu();

    $doanhThuThang = $donHangModel->doanhThuTheoThang();

    $labels = [];
    $dataDoanhThu = [];

    foreach ($doanhThuThang as $item) {
        $labels[] = "Tháng " . $item['thang'];
        $dataDoanhThu[] = $item['doanh_thu'];
    }

    $data['labels'] = json_encode($labels);
    $data['dataDoanhThu'] = json_encode($dataDoanhThu);

    return $this->renderAdmin('thongke', $data);
}
}