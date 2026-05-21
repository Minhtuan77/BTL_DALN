<?php

namespace MVC\Models;

use MVC\Model;

class TaiKhoan extends Model
{
    protected $table = "tai_khoans";

    public function all()
    {
        $this->setQuery("SELECT * FROM $this->table");
        return $this->GetAll();
    }

    public function findOne($id)
    {
        $this->setQuery("SELECT * FROM $this->table WHERE id = ?");
        return $this->GetOne([$id]);
    }

    public function update($id, $trang_thai)
    {
        $this->setQuery("UPDATE $this->table SET trang_thai = ? WHERE id = ?");
        return $this->Execute([$trang_thai, $id]);
    }

    public function insert_taikhoan($tai_khoan, $mat_khau, $email, $dia_chi, $gioi_tinh, $so_dien_thoai)
    {
        $this->setQuery("INSERT INTO tai_khoans 
        (tai_khoan, mat_khau, email, dia_chi, gioi_tinh, so_dien_thoai, trang_thai)
        VALUES (?, ?, ?, ?, ?, ?, 1)");

        return $this->Execute([
            $tai_khoan,
            $mat_khau,
            $email,
            $dia_chi,
            $gioi_tinh,
            $so_dien_thoai
        ]);
    }
    
    public function delete($id)
{
    $sql = "DELETE FROM $this->table WHERE id = ?";
    $this->setQuery($sql);
    return $this->execute([$id]);
}

public function updateTrangThai($id, $trangthai)
{
    $sql = "UPDATE $this->table SET trang_thai = ? WHERE id = ?";
    $this->setQuery($sql);
    return $this->execute([$trangthai, $id]);
}

    public function updateAll($tai_khoan, $mat_khau, $hinh_anh, $email, $so_dien_thoai, $dia_chi, $gioi_tinh)
    {
        $this->setQuery("UPDATE $this->table 
        SET tai_khoan=?, mat_khau=?, hinh_anh=?, email=?, so_dien_thoai=?, dia_chi=?, gioi_tinh=? 
        WHERE id=?");

        return $this->Execute([
            $tai_khoan,
            $mat_khau,
            $hinh_anh,
            $email,
            $so_dien_thoai,
            $dia_chi,
            $gioi_tinh,
            $_SESSION['id']
        ]);
    }
 public function count() {

        $sql = "SELECT COUNT(*) as total FROM $this->table";
        $this->setQuery($sql);

        $result = $this->GetOne();

        return $result['total'] ?? 0;
    }

}

