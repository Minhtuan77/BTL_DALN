<?php

namespace MVC\Controllers\admins;

use MVC\Controller;
use MVC\Models\TaiKhoan;

class TaiKhoanAdminController extends Controller
{
    public function index()
    {
        $title = "Quản lý tài khoản";
        $taikhoans = (new TaiKhoan())->all();

        return $this->renderAdmin('taikhoan/index', ['title' => $title, 'taikhoans' => $taikhoans]);
    }

    public function deleteTaiKhoan()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {

        // đổi trạng thái thành Block thay vì xóa
        (new TaiKhoan)->updateTrangThai($_POST['id'], 3);
    }

    header('Location: ' . BASE_URL . 'admin-tai-khoan');
    exit;
}
    public function updateTaiKhoan()
    {
        $title = "Chi tiết tài khoản";
        $taikhoan = (new TaiKhoan)->findOne($_GET['id']);
        $isUpdating = isset($_POST['submit']);
        if ($isUpdating) {
            $trangthai = $_POST['trang_thai'];
            (new TaiKhoan)->update($_POST['id'], $trangthai);
          
    header('Location: ' . BASE_URL . 'admin-tai-khoan');
    exit;
        }
        return $this->renderAdmin('taikhoan/update', ['title' => $title, 'taikhoan' => $taikhoan]);
    }


}
