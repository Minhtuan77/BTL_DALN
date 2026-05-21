<?php
namespace MVC\Controllers\clients;

use MVC\Controller;
use MVC\Models\BienThe;
use MVC\Models\DanhGia;
use MVC\Models\DanhMuc;
use MVC\Models\GioHang;
use MVC\Models\SanPham;
use MVC\Models\TaiKhoan;

class CuaHangController extends Controller
{
    protected $sanphams;
    protected $danhmucs;

    public function __construct()
    {
        $this->sanphams = new SanPham();
        $this->danhmucs = new DanhMuc();
    }

    public function index()
    {
        $data['danhmucs'] = $this->danhmucs->all();
        $data['title'] = "Danh sách sản phẩm";
        $data["danhGias"] = (new DanhGia)->allDanhGia();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_danhmuc = $_POST['id_danhmuc'] ?? 'all';

            if ($id_danhmuc === 'all') {
                $data['sanphams'] = $this->sanphams->sanPham();
            } else {
                $data['sanphams'] = $this->sanphams->allSanPhamDanhMucs($id_danhmuc);
            }
        } else {
            $data['sanphams'] = $this->sanphams->sanPham();
        }

        if (isset($_GET['btn-search'])) {
            $search = $_GET['search'] ?? '';
            $data['sanphams'] = $this->sanphams->searchSanPham($search);

            if (empty($data['sanphams'])) {
                $data['sanphams'] = $this->sanphams->sanPham();
            }
        }

        return $this->render('client/sanpham/index', $data);
    }

public function loadListDM()
{
    $data['danhmucs'] = $this->danhmucs->all();
    $data['danhGias'] = (new DanhGia)->allDanhGia();

    if (!empty($_GET['id'])) {
        $id_danhmuc = $_GET['id'];
        $data['sanphams'] = $this->sanphams->allSanPhamDanhMucs($id_danhmuc);
    } else {
        $data['sanphams'] = $this->sanphams->sanPham();
    }

    return $this->render('client/sanpham/index', $data);
}

    public function detail()
    {
        // ===== KIỂM TRA ID =====
        if (!isset($_GET['id'])) {
            header('location: /');
            exit;
        }

        $id = $_GET['id'];

        // ===== LẤY DỮ LIỆU =====
        $data['sanpham']   = $this->sanphams->chiTietSanPham($id);
        $data['title']     = $data['sanpham']['ten_san_pham'] ?? 'Chi tiết sản phẩm';
        $data['danhmucs']  = (new DanhMuc)->all();
        $data['mau_sacs']    = $this->sanphams->mauSac($id);
        $data['dung_luongs'] = $this->sanphams->dungLuong($id);
        $data['danhGias'] = (new DanhGia)->list();

        // =====================================================
        // ===== XỬ LÝ THÊM GIỎ HÀNG ===========================
        // =====================================================
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // ===== CHECK LOGIN =====
            if (!isset($_SESSION['id'])) {
                header('location: ' . BASE_URL . 'login');
                exit;
            }

            // ===== LẤY INPUT (AN TOÀN) =====
         $mauSac    = isset($_POST['mau_sac']) ? (int)$_POST['mau_sac'] : 0;
         $dungLuong = isset($_POST['dung_luong']) ? (int)$_POST['dung_luong'] : 0;
            $soLuong   = isset($_POST['so_luong']) ? (int)$_POST['so_luong'] : 1;

            // ===== VALIDATE CHỌN BIẾN THỂ =====
            // ⚠️ dùng === '' để tránh bug giá trị 0
          if ($mauSac <= 0 || $dungLuong <= 0) {
    $data['error'] = "Vui lòng chọn màu sắc và dung lượng!";
    return $this->render('client/sanpham/detail', $data);
}

            // ===== VALIDATE SỐ LƯỢNG =====
            if ($soLuong < 1) {
                $data['error'] = "Số lượng không hợp lệ!";
                return $this->render('client/sanpham/detail', $data);
            }

            // ===== TÌM BIẾN THỂ =====
            $bienTheModel = new BienThe();
            $bienthe = $bienTheModel->getId($id, $mauSac, $dungLuong);

            if (!$bienthe) {
                $data['error'] = "Biến thể sản phẩm không tồn tại!";
                return $this->render('client/sanpham/detail', $data);
            }

            // ===== CHECK TỒN KHO =====
            if ($soLuong > $bienthe['so_luong']) {
                $data['error'] = "Số lượng tồn kho không đủ!";
                return $this->render('client/sanpham/detail', $data);
            }

            // ===== XỬ LÝ GIỎ HÀNG =====
            $gioHangModel = new GioHang();

            $gioHangCu = $gioHangModel->findByUserAndBienThe(
                $_SESSION['id'],
                $bienthe['id']
            );

            if ($gioHangCu) {
                // ===== ĐÃ CÓ → CỘNG =====
                $tongSoLuong = $gioHangCu['so_luong'] + $soLuong;

                if ($tongSoLuong > $bienthe['so_luong']) {
                    $data['error'] = "Số lượng tồn kho không đủ!";
                } else {
                    $gioHangModel->updateSoLuong($tongSoLuong, $gioHangCu['id']);
                    $data['success'] = "Đã tăng số lượng trong giỏ hàng!";
                }

            } else {
                // ===== THÊM MỚI =====
                $gioHangModel->add($bienthe['id'], $soLuong, $_SESSION['id']);
                $data['success'] = "Thêm vào giỏ hàng thành công!";
            }
        }

        return $this->render('client/sanpham/detail', $data);
    }
}
?>