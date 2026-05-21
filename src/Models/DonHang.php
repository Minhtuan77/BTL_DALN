<?php

namespace MVC\Models;

use MVC\Model;

class DonHang extends Model
{
    protected $table = "don_hangs";
    
     public function count() {

        $sql = "SELECT COUNT(*) as total FROM $this->table";
        $this->setQuery($sql);

        $result = $this->GetOne();

        return $result['total'] ?? 0;
    }

    public function sumDoanhThu() {

        $sql = "SELECT SUM(tong_tien) as doanhthu FROM $this->table";
        $this->setQuery($sql);

        $result = $this->GetOne();

        return $result['doanhthu'] ?? 0;
    }

    public function doanhThuTheoThang()
{
    $sql = "SELECT 
                MONTH(ngay_dat_hang) AS thang,
                SUM(tong_tien) AS doanh_thu
            FROM $this->table
            WHERE YEAR(ngay_dat_hang) = YEAR(CURDATE())
            GROUP BY MONTH(ngay_dat_hang)
            ORDER BY thang";

    $this->setQuery($sql);
    return $this->GetAll();
}
    public function all()
    {
        $sql = "SELECT * FROM $this->table";
        $this->setQuery($sql);
        return $this->GetAll();
    }

    // public function add($id_tai_khoans, $ten_nguoi_nhan, $dia_chi, $email, $so_dien_thoai, $tong_tien, $ngay_dat_hang, $id_ma_giam_gias, $thanh_toan, $trang_thai)
    // {
    //     $sql = "INSERT INTO $this->table(id_tai_khoans, ten_nguoi_nhan, dia_chi, email, so_dien_thoai, tong_tien, ngay_dat_hang, id_ma_giam_gias,id_thanh_toans, trang_thai)
    //      VALUES('$id_tai_khoans', '$ten_nguoi_nhan', '$dia_chi', '$email', '$so_dien_thoai', '$tong_tien', '$ngay_dat_hang', '$id_ma_giam_gias', '$thanh_toan', '$trang_thai')";
    //     $this->setQuery($sql);
    //     return $this->Execute();
    // }
    public function update($id, $trangthai)
    {
        $sql = "UPDATE $this->table SET trang_thai = '$trangthai' WHERE id = $id";
        $this->setQuery($sql);
        return $this->Execute();
    }

    public function find($id)
    {

        $sql = "SELECT * FROM $this->table WHERE id = $id";
        $this->setQuery($sql);
        return $this->GetOne();
    }
    public function create1($id_tai_khoan, $ten_nguoi_nhan, $dia_chi, $email, $so_dien_thoai, $tong_tien, $ngay_dat_hang, $id_thanh_toan, $trang_thai = 1)
    {
        $sql = "INSERT INTO $this->table(id_tai_khoans, ten_nguoi_nhan, dia_chi, email, so_dien_thoai, tong_tien, ngay_dat_hang, id_thanh_toans, trang_thai) 
            VALUE('$id_tai_khoan', '$ten_nguoi_nhan', '$dia_chi', '$email', '$so_dien_thoai', '$tong_tien', '$ngay_dat_hang', '$id_thanh_toan', '$trang_thai')";
        $this->setQuery($sql);
        return $this->Execute();
    }
    public function create2($id_tai_khoan, $ten_nguoi_nhan, $dia_chi, $email, $so_dien_thoai, $tong_tien, $ngay_dat_hang, $id_ma_giam_gias, $id_thanh_toan, $trang_thai = 1)
    {
        $sql = "INSERT INTO $this->table(id_tai_khoans, ten_nguoi_nhan, dia_chi, email, so_dien_thoai, tong_tien, ngay_dat_hang, id_ma_giam_gias, id_thanh_toans, trang_thai) 
            VALUE('$id_tai_khoan', '$ten_nguoi_nhan', '$dia_chi', '$email', '$so_dien_thoai', '$tong_tien', '$ngay_dat_hang', '$id_ma_giam_gias', '$id_thanh_toan', '$trang_thai')";
        $this->setQuery($sql);
        return $this->Execute();
    }
    public function selectNew()
    {
        $sql = "SELECT * FROM $this->table ORDER BY id  DESC";
        $this->setQuery($sql);
        return $this->GetOne();
    }
    public function selectAll() {
        $sql = "SELECT * FROM $this->table WHERE id_tai_khoans = $_SESSION[id] ORDER BY ngay_dat_hang DESC";
        $this->setQuery($sql);
        return $this->GetAll();
    }
    public function selectSearch($search) {
        $sql = "SELECT * FROM $this->table WHERE id LIKE '%$search%' AND id_tai_khoans = $_SESSION[id] ORDER BY id  DESC";
        $this->setQuery($sql);
        return $this->GetAll();

    }
    public function huyDon($id) {
        $sql = "UPDATE $this->table SET trang_thai = 5 WHERE id = $id ";
        $this->setQuery($sql);
        return $this->Execute();
    }

   
}
