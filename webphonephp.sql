-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 04, 2026 lúc 07:58 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `webphonephp`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bien_thes`
--

CREATE TABLE `bien_thes` (
  `id` int(11) NOT NULL,
  `id_san_phams` int(11) NOT NULL,
  `id_mau_sacs` int(11) NOT NULL,
  `id_dung_luongs` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `gia_goc` double NOT NULL,
  `gia_ban` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bien_thes`
--

INSERT INTO `bien_thes` (`id`, `id_san_phams`, `id_mau_sacs`, `id_dung_luongs`, `so_luong`, `gia_goc`, `gia_ban`) VALUES
(1, 1, 5, 3, 16, 25000000, 24000000),
(2, 1, 6, 4, 20, 37000000, 34000000),
(3, 1, 5, 4, 15, 37000000, 34000000),
(4, 1, 6, 3, 20, 25000000, 24000000),
(5, 2, 3, 3, 11, 30000000, 28000000),
(6, 2, 3, 4, 18, 37000000, 31000000),
(7, 3, 6, 4, 10, 35000000, 30000000),
(8, 4, 6, 3, 10, 9000000, 8900000),
(9, 5, 4, 3, 20, 25000000, 24000000),
(10, 7, 3, 1, 20, 7300000, 7000000),
(11, 7, 2, 2, 20, 8000000, 7600000),
(15, 11, 2, 5, 23, 40000000, 35000000),
(16, 11, 5, 4, 18, 3600000, 3000000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_don_hangs`
--

CREATE TABLE `chi_tiet_don_hangs` (
  `id` int(11) NOT NULL,
  `id_don_hangs` int(11) NOT NULL,
  `id_bien_thes` int(11) NOT NULL,
  `id_san_phams` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `gia_san_pham` double NOT NULL,
  `danh_gia` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_don_hangs`
--

INSERT INTO `chi_tiet_don_hangs` (`id`, `id_don_hangs`, `id_bien_thes`, `id_san_phams`, `so_luong`, `gia_san_pham`, `danh_gia`) VALUES
(14, 25, 7, 3, 1, 30000000, NULL),
(15, 25, 1, 1, 1, 24000000, NULL),
(16, 26, 8, 4, 2, 8900000, NULL),
(17, 27, 8, 4, 2, 8900000, NULL),
(18, 28, 1, 1, 1, 24000000, NULL),
(19, 29, 5, 2, 1, 28000000, NULL),
(20, 30, 1, 1, 1, 24000000, NULL),
(21, 31, 1, 1, 1, 24000000, NULL),
(22, 32, 16, 11, 1, 3100000, NULL),
(23, 33, 15, 11, 1, 35000000, NULL),
(24, 34, 15, 11, 2, 35000000, NULL),
(25, 35, 3, 1, 2, 34000000, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_gias`
--

CREATE TABLE `danh_gias` (
  `id` int(11) NOT NULL,
  `diem_so` float NOT NULL,
  `noi_dung` varchar(255) NOT NULL,
  `ngay_danh_gia` datetime NOT NULL,
  `id_tai_khoans` int(11) NOT NULL,
  `id_bien_thes` int(11) NOT NULL,
  `id_san_phams` int(11) NOT NULL,
  `trang_thai` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_gias`
--

INSERT INTO `danh_gias` (`id`, `diem_so`, `noi_dung`, `ngay_danh_gia`, `id_tai_khoans`, `id_bien_thes`, `id_san_phams`, `trang_thai`) VALUES
(1, 5, 'Sản phẩm tốt', '2026-03-05 00:22:43', 3, 3, 1, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_mucs`
--

CREATE TABLE `danh_mucs` (
  `id` int(11) NOT NULL,
  `ten_danh_muc` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_mucs`
--

INSERT INTO `danh_mucs` (`id`, `ten_danh_muc`) VALUES
(1, 'Iphone'),
(2, 'Samsung'),
(5, 'Xiaomi'),
(7, 'OPPO'),
(21, 'Vivo');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hangs`
--

CREATE TABLE `don_hangs` (
  `id` int(11) NOT NULL,
  `id_tai_khoans` int(11) NOT NULL,
  `ten_nguoi_nhan` varchar(255) NOT NULL,
  `dia_chi` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `so_dien_thoai` varchar(50) NOT NULL,
  `tong_tien` double NOT NULL,
  `ngay_dat_hang` datetime NOT NULL,
  `id_ma_giam_gias` int(11) DEFAULT NULL,
  `id_thanh_toans` int(11) NOT NULL,
  `trang_thai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hangs`
--

INSERT INTO `don_hangs` (`id`, `id_tai_khoans`, `ten_nguoi_nhan`, `dia_chi`, `email`, `so_dien_thoai`, `tong_tien`, `ngay_dat_hang`, `id_ma_giam_gias`, `id_thanh_toans`, `trang_thai`) VALUES
(25, 3, 'tuanminh', 'Như quỳnh Xịn', 'tuanteu772004@gmail.com', '0987934101', 54000000, '2026-02-24 22:10:59', NULL, 1, 5),
(26, 3, 'tuanminh', 'Như quỳnh', 'tuanteu772004@gmail.com', '0987934101', 17800000, '2026-02-24 22:14:10', NULL, 1, 5),
(27, 3, 'tuanminh', 'Như quỳnh', 'tuanteu772004@gmail.com', '0987934101', 8900000, '2026-02-24 22:20:37', NULL, 1, 1),
(28, 6, 'Mạnh', 'Bắc ninh', 'tuanteu772004@gmail.com', '0828224622', 24000000, '2026-02-24 22:25:34', NULL, 1, 5),
(29, 6, 'Mạnh', 'Bắc ninh', 'tuanteu772004@gmail.com', '0828224622', 28000000, '2026-02-24 22:44:48', NULL, 1, 1),
(30, 3, 'tuanminh', 'Như quỳnh', 'tuanteu772004@gmail.com', '0987934101', 24000000, '2026-02-24 23:06:22', NULL, 1, 1),
(31, 3, 'tuanminh', 'Như quỳnh', 'tuanteu772004@gmail.com', '0987934101', 24000000, '2026-02-25 21:31:51', NULL, 1, 5),
(32, 3, 'tuanminh', 'Như quỳnh', 'tuanteu772004@gmail.com', '0987934101', 3100000, '2026-02-26 23:58:58', NULL, 1, 2),
(33, 6, 'Mạnh', 'Bắc ninh', 'tuanteu772004@gmail.com', '0828224622', 35000000, '2026-02-27 22:46:06', NULL, 1, 1),
(34, 3, 'tuanminh', 'Như quỳnh', 'tuanteu772004@gmail.com', '0987934101', 70000000, '2026-02-27 23:15:56', NULL, 1, 3),
(35, 3, 'tuanminh', 'Như quỳnh', 'tuanteu772004@gmail.com', '0987934101', 68000000, '2026-03-03 11:44:25', NULL, 1, 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dung_luongs`
--

CREATE TABLE `dung_luongs` (
  `id` int(11) NOT NULL,
  `ten_dung_luong` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dung_luongs`
--

INSERT INTO `dung_luongs` (`id`, `ten_dung_luong`) VALUES
(1, '64 GB'),
(2, '128 GB'),
(3, '256 GB'),
(4, '512 GB'),
(5, '1 TB');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `gio_hangs`
--

CREATE TABLE `gio_hangs` (
  `id` int(11) NOT NULL,
  `id_bien_thes` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `id_tai_khoans` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mau_sacs`
--

CREATE TABLE `mau_sacs` (
  `id` int(11) NOT NULL,
  `ten_mau_sac` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `mau_sacs`
--

INSERT INTO `mau_sacs` (`id`, `ten_mau_sac`) VALUES
(1, 'Đỏ'),
(2, 'Cam'),
(3, 'Vàng'),
(4, 'Xanh'),
(5, 'Xám'),
(6, 'Tím');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ma_giam_gias`
--

CREATE TABLE `ma_giam_gias` (
  `id` int(11) NOT NULL,
  `ten_ma` varchar(255) NOT NULL,
  `shortcode` varchar(255) NOT NULL,
  `muc_giam` double NOT NULL,
  `trang_thai` tinyint(1) NOT NULL,
  `ngay_tao` date NOT NULL,
  `ngay_het_han` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_phams`
--

CREATE TABLE `san_phams` (
  `id` int(11) NOT NULL,
  `ten_san_pham` varchar(255) NOT NULL,
  `anh_chinh` varchar(255) NOT NULL,
  `anh_phu_1` varchar(255) NOT NULL,
  `anh_phu_2` varchar(255) NOT NULL,
  `anh_phu_3` varchar(255) NOT NULL,
  `mo_ta_ngan` varchar(555) NOT NULL,
  `mo_ta` varchar(555) NOT NULL,
  `ngay_tao` date NOT NULL,
  `id_danh_mucs` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_phams`
--

INSERT INTO `san_phams` (`id`, `ten_san_pham`, `anh_chinh`, `anh_phu_1`, `anh_phu_2`, `anh_phu_3`, `mo_ta_ngan`, `mo_ta`, `ngay_tao`, `id_danh_mucs`) VALUES
(1, 'Samsung Galaxy S23 Ultra', './public/images/samsung-galaxy-s23-ultra-1-2.jpg  ', './public/images/samsung-galaxy-s23-ultra-1-2.jpg ', './public/images/samsung-galaxy-s23-ultra-1-2.jpg', './public/images/samsung-galaxy-s23-ultra-1-2.jpg', 'Hệ điều hành: Android.Chip: Snapdragon 8 Gen 2 for Galaxy.Ram: 8 GBDung lượng : 256 GB ||512 GBPin: 5000 mAhHãng: Samsung  ', '  Samsung Galaxy S23 Ultra 5G 256GB là chiếc smartphone cao cấp nhất của nhà Samsung, sở hữu cấu hình không tưởng với con chip khủng được Qualcomm tối ưu riêng cho dòng Galaxy và camera lên đến 200 MP, xứng danh là chiếc flagship Android được mong đợi nhất trong năm 2023.', '2026-02-26', 2),
(2, 'Samsung Galaxy S24 Ultra', './public/images/samsung-galaxy-s24-ultra-xam-1.jpg  ', './public/images/samsung-galaxy-s24-ultra-xam-1.jpg  ', './public/images/samsung-galaxy-s24-ultra-xam-1.jpg ', './public/images/samsung-galaxy-s24-ultra-xam-1.jpg ', 'Hệ điều hành: AndroidRAM: 8GBDung lượng: 256 GB || 512 GB || 1GBPin: 5000 mAh Hãng: Samsung  ', '  Samsung Galaxy S24 Ultra 5G 512GB khi ra mắt đã tạo nên cơn sốt thị trường, đặc điểm nổi bật là chip Snapdragon 8 Gen 3 for Galaxy và camera 200 MP tích hợp AI. Mẫu điện thoại này hứa hẹn làm nổi bật trong năm 2024 với sức mạnh và nhiều tính năng đỉnh cao.', '2026-02-26', 2),
(3, 'iPhone 15 Pro Max', './public/images/iphone-15-pro-max-blue-2-1.jpg  ', ' ./public/images/iphone-15-pro-max-blue-2-1.jpg', './public/images/iphone-15-pro-max-blue-2-1.jpg', './public/images/iphone-15-pro-max-blue-2-1.jpg', 'Hệ điều hành: IOSRAM: 8 GB Dung lượng: 256 GB || 512 GB || 1 TBPin: 4422 mAhHãng: Iphone  ', '  iPhone 15 Pro Max mẫu điện thoại mới nhất của Apple cuối cùng cũng đã chính thức được ra mắt vào tháng 09/2023. Mẫu điện thoại này sở hữu một con chip với hiệu năng mạnh mẽ Apple A17 Pro, màn hình đẹp mắt và cụm camera vô cùng chất lượng.', '2026-02-26', 1),
(4, 'OPPO Reno11 F', './public/images/oppo-reno-11-pro-xam-1-1.jpg  ', './public/images/oppo-reno-11-pro-xam-1-1.jpg  ', './public/images/oppo-reno-11-pro-xam-1-1.jpg ', './public/images/oppo-reno-11-pro-xam-1-1.jpg ', 'Hệ điều hành: AndroidRAM: 8 GB Dung lượng: 256 GB || 512 GBPin: 5000 mAhHãng: OPPO  ', '  OPPO Reno11 F 5G là một chiếc điện thoại tầm trung mới được OPPO ra mắt trong thời gian gần đây. Máy sở hữu nhiều ưu điểm nổi bật như thiết kế trẻ trung, màn hình đẹp, hiệu năng mạnh mẽ nhờ chip Dimensity 7050 5G, hứa hẹn mang đến trải nghiệm tốt khi sử dụng.', '2026-02-26', 5),
(5, 'iPhone 15 Pro', './public/images/iphone-15-pro-max-white-2-1.jpg ', './public/images/iphone-15-pro-max-white-2-1.jpg ', './public/images/iphone-15-pro-max-white-2-1.jpg', './public/images/iphone-15-pro-max-white-2-1.jpg', 'Hệ điều hành: iOS 17 | RAM:  8 GB | Pin, Sạc:  4422 mAh20 W | Hãng: iPhone ', ' iPhone 15 Pro Max mẫu điện thoại mới nhất của Apple cuối cùng cũng đã chính thức được ra mắt vào tháng 09/2023. Mẫu điện thoại này sở hữu một con chip với hiệu năng mạnh mẽ Apple A17 Pro, màn hình đẹp mắt và cụm camera vô cùng đẹp và chất lượng.', '2026-02-26', 1),
(7, 'Xiaomi Redmi Note 13 Pro', './public/images/vivo-y28-cam-1.jpg  ', './public/images/vivo-y28-cam-1.jpg ', './public/images/vivo-y28-cam-1.jpg', './public/images/vivo-y28-cam-1.jpg', 'Ram: 8GB | Dung lượng: 64GB, 128GB    ', '    Sự bùng nổ của công nghệ di động trong những năm gần đây đã mang đến cho người dùng vô số lựa chọn smartphone đa dạng. Trong phân khúc tầm trung, Xiaomi Redmi Note 13 Pro 128GB nổi lên như một ứng cử viên sáng giá với những ưu điểm vượt trội về thiết kế, hiệu năng nhờ chip Helio G99-Ultra, camera 200 MP và kết hợp sạc nhanh 67 W.', '2026-02-26', 5),
(11, 'Iphone 17', './public/images/ip17moi.png      ', ' ', '', '', 'Iphone 17     ', '     iPhone 17 là dòng smartphone tiêu chuẩn đột phá của Apple, nổi bật với màn hình 6.3 inch Super Retina XDR tích hợp ProMotion 120Hz và  Dynamic Island.Máy trang bị chip A19 mạnh mẽ, camera sau 48MP nâng cấp, camera trước 18MP, dung lượng lưu trữ khởi điểm 256GB và thời lượng pin cải thiện đáng kể.', '2026-03-03', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_khoans`
--

CREATE TABLE `tai_khoans` (
  `id` int(11) NOT NULL,
  `tai_khoan` varchar(255) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `so_dien_thoai` varchar(50) NOT NULL,
  `dia_chi` varchar(255) NOT NULL,
  `gioi_tinh` int(11) NOT NULL,
  `vai_tro` int(11) DEFAULT NULL,
  `trang_thai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tai_khoans`
--

INSERT INTO `tai_khoans` (`id`, `tai_khoan`, `mat_khau`, `hinh_anh`, `email`, `so_dien_thoai`, `dia_chi`, `gioi_tinh`, `vai_tro`, `trang_thai`) VALUES
(1, 'admin', '123123123', NULL, 'admin123@gmail.com', '0', 'Hà Nội', 1, 2, 2),
(2, 'tuan123', '12345678', NULL, 'tuanteu772004@gmail.com', '0987934101', 'Như quỳnh Xịn', 1, NULL, 1),
(3, 'tuanminh', '12345678', './public/images/ip17moi.png', 'tuanteu772004@gmail.com', '0987934101', 'Như quỳnh', 1, NULL, 1),
(4, 'tuanminh', '12345678', NULL, 'tuanteu772004@gmail.com', '0987934101', 'Như quỳnh', 1, NULL, 1),
(6, 'Mạnh', '12345678', NULL, 'tuanteu772004@gmail.com', '0828224622', 'Bắc ninh', 1, NULL, 3),
(7, 'Manh', '12345678', NULL, 'tuanteu772004@gmail.com', '0987934101', 'Bắc ninh', 1, NULL, 1),
(8, 'Manh', '12345678', NULL, 'tuanteu772004@gmail.com', '0828224622', 'Như quỳnh', 1, NULL, 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thanh_toans`
--

CREATE TABLE `thanh_toans` (
  `id` int(11) NOT NULL,
  `ten_thanh_toan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `thanh_toans`
--

INSERT INTO `thanh_toans` (`id`, `ten_thanh_toan`) VALUES
(1, 'Thanh toán khi nhận hàng');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `trang_thai_don_hangs`
--

CREATE TABLE `trang_thai_don_hangs` (
  `id` int(11) NOT NULL,
  `ten_trang_thai` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `trang_thai_don_hangs`
--

INSERT INTO `trang_thai_don_hangs` (`id`, `ten_trang_thai`) VALUES
(1, 'Chờ duyệt'),
(2, 'Xác nhận'),
(3, 'Đang giao'),
(4, 'Đã giao'),
(5, 'Hủy');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `trang_thai_tai_khoans`
--

CREATE TABLE `trang_thai_tai_khoans` (
  `id` int(11) NOT NULL,
  `ten_trang_thai` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `trang_thai_tai_khoans`
--

INSERT INTO `trang_thai_tai_khoans` (`id`, `ten_trang_thai`) VALUES
(1, 'Người dùng'),
(2, 'Quản trị viên'),
(3, 'Khóa');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bien_thes`
--
ALTER TABLE `bien_thes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_mau_sacs` (`id_mau_sacs`),
  ADD KEY `id_dung_luongs` (`id_dung_luongs`),
  ADD KEY `bien_thes_ibfk_1` (`id_san_phams`);

--
-- Chỉ mục cho bảng `chi_tiet_don_hangs`
--
ALTER TABLE `chi_tiet_don_hangs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_don_hangs` (`id_don_hangs`),
  ADD KEY `id_bien_thes` (`id_bien_thes`),
  ADD KEY `id_san_phams` (`id_san_phams`);

--
-- Chỉ mục cho bảng `danh_gias`
--
ALTER TABLE `danh_gias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tai_khoans` (`id_tai_khoans`),
  ADD KEY `id_bien_thes` (`id_bien_thes`),
  ADD KEY `id_san_phams` (`id_san_phams`);

--
-- Chỉ mục cho bảng `danh_mucs`
--
ALTER TABLE `danh_mucs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `don_hangs`
--
ALTER TABLE `don_hangs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tai_khoans` (`id_tai_khoans`),
  ADD KEY `id_ma_giam_gias` (`id_ma_giam_gias`),
  ADD KEY `id_thanh_toans` (`id_thanh_toans`),
  ADD KEY `trang_thai` (`trang_thai`);

--
-- Chỉ mục cho bảng `dung_luongs`
--
ALTER TABLE `dung_luongs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `gio_hangs`
--
ALTER TABLE `gio_hangs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tai_khoans` (`id_tai_khoans`),
  ADD KEY `gio_hangs_ibfk_1` (`id_bien_thes`);

--
-- Chỉ mục cho bảng `mau_sacs`
--
ALTER TABLE `mau_sacs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `ma_giam_gias`
--
ALTER TABLE `ma_giam_gias`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `san_phams`
--
ALTER TABLE `san_phams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_danh_mucs` (`id_danh_mucs`);

--
-- Chỉ mục cho bảng `tai_khoans`
--
ALTER TABLE `tai_khoans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trang_thai` (`trang_thai`);

--
-- Chỉ mục cho bảng `thanh_toans`
--
ALTER TABLE `thanh_toans`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `trang_thai_don_hangs`
--
ALTER TABLE `trang_thai_don_hangs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `trang_thai_tai_khoans`
--
ALTER TABLE `trang_thai_tai_khoans`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `bien_thes`
--
ALTER TABLE `bien_thes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `chi_tiet_don_hangs`
--
ALTER TABLE `chi_tiet_don_hangs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `danh_gias`
--
ALTER TABLE `danh_gias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `danh_mucs`
--
ALTER TABLE `danh_mucs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `don_hangs`
--
ALTER TABLE `don_hangs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT cho bảng `dung_luongs`
--
ALTER TABLE `dung_luongs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `gio_hangs`
--
ALTER TABLE `gio_hangs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `mau_sacs`
--
ALTER TABLE `mau_sacs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `ma_giam_gias`
--
ALTER TABLE `ma_giam_gias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `san_phams`
--
ALTER TABLE `san_phams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `tai_khoans`
--
ALTER TABLE `tai_khoans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `thanh_toans`
--
ALTER TABLE `thanh_toans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `trang_thai_don_hangs`
--
ALTER TABLE `trang_thai_don_hangs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `trang_thai_tai_khoans`
--
ALTER TABLE `trang_thai_tai_khoans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `bien_thes`
--
ALTER TABLE `bien_thes`
  ADD CONSTRAINT `bien_thes_ibfk_1` FOREIGN KEY (`id_san_phams`) REFERENCES `san_phams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bien_thes_ibfk_2` FOREIGN KEY (`id_mau_sacs`) REFERENCES `mau_sacs` (`id`),
  ADD CONSTRAINT `bien_thes_ibfk_3` FOREIGN KEY (`id_dung_luongs`) REFERENCES `dung_luongs` (`id`);

--
-- Các ràng buộc cho bảng `chi_tiet_don_hangs`
--
ALTER TABLE `chi_tiet_don_hangs`
  ADD CONSTRAINT `chi_tiet_don_hangs_ibfk_1` FOREIGN KEY (`id_don_hangs`) REFERENCES `don_hangs` (`id`),
  ADD CONSTRAINT `chi_tiet_don_hangs_ibfk_2` FOREIGN KEY (`id_bien_thes`) REFERENCES `bien_thes` (`id`),
  ADD CONSTRAINT `chi_tiet_don_hangs_ibfk_3` FOREIGN KEY (`id_san_phams`) REFERENCES `san_phams` (`id`);

--
-- Các ràng buộc cho bảng `danh_gias`
--
ALTER TABLE `danh_gias`
  ADD CONSTRAINT `danh_gias_ibfk_1` FOREIGN KEY (`id_tai_khoans`) REFERENCES `tai_khoans` (`id`),
  ADD CONSTRAINT `danh_gias_ibfk_2` FOREIGN KEY (`id_bien_thes`) REFERENCES `bien_thes` (`id`),
  ADD CONSTRAINT `danh_gias_ibfk_3` FOREIGN KEY (`id_san_phams`) REFERENCES `san_phams` (`id`);

--
-- Các ràng buộc cho bảng `don_hangs`
--
ALTER TABLE `don_hangs`
  ADD CONSTRAINT `don_hangs_ibfk_1` FOREIGN KEY (`id_tai_khoans`) REFERENCES `tai_khoans` (`id`),
  ADD CONSTRAINT `don_hangs_ibfk_2` FOREIGN KEY (`id_ma_giam_gias`) REFERENCES `ma_giam_gias` (`id`),
  ADD CONSTRAINT `don_hangs_ibfk_3` FOREIGN KEY (`id_thanh_toans`) REFERENCES `thanh_toans` (`id`),
  ADD CONSTRAINT `don_hangs_ibfk_4` FOREIGN KEY (`trang_thai`) REFERENCES `trang_thai_don_hangs` (`id`);

--
-- Các ràng buộc cho bảng `gio_hangs`
--
ALTER TABLE `gio_hangs`
  ADD CONSTRAINT `gio_hangs_ibfk_1` FOREIGN KEY (`id_bien_thes`) REFERENCES `bien_thes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gio_hangs_ibfk_2` FOREIGN KEY (`id_tai_khoans`) REFERENCES `tai_khoans` (`id`);

--
-- Các ràng buộc cho bảng `san_phams`
--
ALTER TABLE `san_phams`
  ADD CONSTRAINT `san_phams_ibfk_1` FOREIGN KEY (`id_danh_mucs`) REFERENCES `danh_mucs` (`id`);

--
-- Các ràng buộc cho bảng `tai_khoans`
--
ALTER TABLE `tai_khoans`
  ADD CONSTRAINT `tai_khoans_ibfk_1` FOREIGN KEY (`trang_thai`) REFERENCES `trang_thai_tai_khoans` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
