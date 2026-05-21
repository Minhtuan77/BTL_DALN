<?php

namespace MVC\Controllers\admins;

use MVC\Controller;
use MVC\Models\DonHang;
use MVC\Models\TaiKhoan;
use MVC\Models\TrangThaiDonHang;
use MVC\Models\ThanhToan;
use MVC\Models\ChiTietDonHang;

class DonHangController extends Controller
{
    public function index()
    {
        $title = "Quản lý đơn hàng";
        $donhangs = (new DonHang)->all();
        $taikhoans = (new TaiKhoan)->all();
        $ttdonhang = (new TrangThaiDonHang)->all();

        return $this->renderAdmin('donhang/index', [
            'title' => $title,
            'donhangs' => $donhangs,
            'taikhoans' => $taikhoans,
            'ttdonhang' => $ttdonhang
        ]);
    }

    public function detailDonHang()
    {
        $title = "Chi tiết đơn hàng";

        // ✅ lấy id an toàn
        $id = $_GET['id'] ?? $_POST['id'] ?? null;
        if (!$id) {
            die('Thiếu ID đơn hàng');
        }

        $donhang = (new DonHang)->find($id);
        $ttdonhang = (new TrangThaiDonHang)->all();
        $thanhtoans = (new ThanhToan)->all();
        $ctdonhangs = (new ChiTietDonHang)->showSanPham($id);

        // ✅ xử lý update
        if (isset($_POST['submit'])) {
            $trangthai = $_POST['trang_thai'];
            (new DonHang)->update($id, $trangthai);

            // 🔥 FIX QUAN TRỌNG: dùng BASE_URL
            header('Location: ' . BASE_URL . 'admin-don-hang');
            exit;
        }

        return $this->renderAdmin('donhang/detail', [
            'title' => $title,
            'donhang' => $donhang,
            'ttdonhang' => $ttdonhang,
            'thanhtoans' => $thanhtoans,
            'ctdonhangs' => $ctdonhangs
        ]);
    }
}