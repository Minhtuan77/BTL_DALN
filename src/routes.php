<?php

use MVC\Router;

use MVC\Controllers\clients\TrangChuController;
use MVC\Controllers\clients\LoginController;
use MVC\Controllers\clients\CuaHangController;
use MVC\Controllers\clients\GioHangController;
use MVC\Controllers\clients\ThanhToanController;
use MVC\Controllers\clients\TaiKhoanController;
use MVC\Controllers\clients\ChiTietDonHangController;
use MVC\Controllers\clients\DanhGiaSanPhamController;

use MVC\Controllers\admins\DashboardController;
use MVC\Controllers\admins\DanhMucController;
use MVC\Controllers\admins\SanPhamController;
use MVC\Controllers\admins\DonHangController;
use MVC\Controllers\admins\DanhGiaController;
use MVC\Controllers\admins\TaiKhoanAdminController;
use MVC\Controllers\admins\GiamGiaController;
use MVC\Controllers\admins\ThongKeController;

$router = new Router();

/* CLIENT */
$router->addRoute('/', TrangChuController::class, 'index');

$router->addRoute('/login', LoginController::class, 'index');
$router->addRoute('/logout', LoginController::class, 'logout');
$router->addRoute('/dang_ky', LoginController::class, 'dangky');
$router->addRoute('/dang-ky', LoginController::class, 'dangky');
$router->addRoute('/quen-mat-khau', LoginController::class, 'forgotPassword');

$router->addRoute('/cua-hang', CuaHangController::class, 'index');
$router->addRoute('/chi-tiet-san-pham', CuaHangController::class, 'detail');

/*  FIX THIẾU ROUTE DANH MỤC */
$router->addRoute('/loaddanhmuc', CuaHangController::class, 'loadListDM');

$router->addRoute('/gio-hang', GioHangController::class, 'index');
$router->addRoute('/xoa-gio-hang', GioHangController::class, 'delete');

$router->addRoute('/thanh-toan-form', ThanhToanController::class, 'index');
$router->addRoute('/check-out', ThanhToanController::class, 'checkout');

$router->addRoute('/tai-khoan', TaiKhoanController::class, 'index');
$router->addRoute('/tai-khoan-update', TaiKhoanController::class, 'update');


$router->addRoute('/chi-tiet-don-hang', ChiTietDonHangController::class, 'detail');

$router->addRoute('/danh-gia-user', DanhGiaSanPhamController::class, 'index');
$router->addRoute('/viet-danh-gia', DanhGiaSanPhamController::class, 'createDanhGia');


/* ADMIN */
$router->addRoute('/admin', DashboardController::class, 'index');

$router->addRoute('/admin-danhmuc', DanhMucController::class, 'index');
$router->addRoute('/add-danh-muc', DanhMucController::class, 'addDanhMuc');
$router->addRoute('/sua-danh-muc', DanhMucController::class, 'suaDanhMuc');
$router->addRoute('/delete-danh-muc', DanhMucController::class, 'deleteDanhMuc');

$router->addRoute('/admin-san-pham', SanPhamController::class, 'index');
$router->addRoute('/add-san-pham', SanPhamController::class, 'addSanPham');
$router->addRoute('/sua-san-pham', SanPhamController::class, 'suaSanPham');
$router->addRoute('/delete-san-pham', SanPhamController::class, 'deleteSanPham');
$router->addRoute('/detail-san-pham', SanPhamController::class, 'detailSanPham');
$router->addRoute('/update-bien-the', SanPhamController::class, 'updateBienThe');

$router->addRoute('/admin-don-hang', DonHangController::class, 'index');
$router->addRoute('/detail-don-hang', DonHangController::class, 'detailDonHang');

$router->addRoute('/admin-danh-gia', DanhGiaController::class, 'AllDanhGia');
$router->addRoute('/admin-thong-ke', DanhGiaController::class, 'thongKe');
$router->addRoute('/edit-danh-gia', DanhGiaController::class, 'editDanhGia');
$router->addRoute('/update-danh-gia', DanhGiaController::class, 'updateDanhGia');


$router->addRoute('/admin-tai-khoan', TaiKhoanAdminController::class, 'index');
$router->addRoute('/sua-tai-khoan', TaiKhoanAdminController::class, 'updateTaiKhoan');
$router->addRoute('/delete-tai-khoan', TaiKhoanAdminController::class, 'deleteTaiKhoan');

$router->addRoute('/admin-giam-gia', GiamGiaController::class, 'index');
$router->addRoute('/add-giam-gia', GiamGiaController::class, 'addGiamGia');
$router->addRoute('/delete-giam-gia', GiamGiaController::class, 'deleteGiamGia');
$router->addRoute('/admin-giam-gia1', GiamGiaController::class, 'index1');
$router->addRoute('/return-giam-gia', GiamGiaController::class, 'returnGiamGia');

$router->addRoute('/admin-thongke', ThongKeController::class, 'index');
$router->addRoute('/admin', ThongKeController::class, 'index');
return $router;
