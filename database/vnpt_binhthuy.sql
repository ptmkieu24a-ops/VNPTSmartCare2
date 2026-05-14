-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 14, 2026 lúc 05:33 PM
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
-- Cơ sở dữ liệu: `vnpt_binhthuy`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_muc_dich_vu`
--

CREATE TABLE `danh_muc_dich_vu` (
  `id_danh_muc` int(11) NOT NULL,
  `ten_danh_muc` varchar(100) NOT NULL,
  `slug_danh_muc` varchar(100) NOT NULL,
  `mo_ta_ngan` text DEFAULT NULL,
  `thu_tu_hien_thi` int(11) DEFAULT 0,
  `trang_thai` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_muc_dich_vu`
--

INSERT INTO `danh_muc_dich_vu` (`id_danh_muc`, `ten_danh_muc`, `slug_danh_muc`, `mo_ta_ngan`, `thu_tu_hien_thi`, `trang_thai`) VALUES
(1, 'Chữ ký số', 'chu-ky-so', 'Các giải pháp chữ ký số VNPT-CA và SmartCA', 1, 1),
(2, 'Hóa đơn điện tử', 'hoa-don-dien-tu', 'Giải pháp hóa đơn điện tử VNPT Invoice', 2, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_sach_cau_hoi`
--

CREATE TABLE `danh_sach_cau_hoi` (
  `id_cau_hoi` int(11) NOT NULL,
  `noi_dung_cau_hoi` text NOT NULL,
  `thu_tu` int(11) DEFAULT 0,
  `trang_thai` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_sach_cau_hoi`
--

INSERT INTO `danh_sach_cau_hoi` (`id_cau_hoi`, `noi_dung_cau_hoi`, `thu_tu`, `trang_thai`) VALUES
(1, 'Mục đích chính của quý khách khi tìm kiếm dịch vụ là gì?', 1, 1),
(2, 'Quý khách có thường xuyên phải di chuyển khi làm việc không?', 2, 1),
(3, 'Lĩnh vực hoạt động chính của doanh nghiệp quý khách?', 3, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dich_vu`
--

CREATE TABLE `dich_vu` (
  `id_dich_vu` int(11) NOT NULL,
  `id_danh_muc` int(11) NOT NULL,
  `ten_dich_vu` varchar(200) NOT NULL,
  `slug_dich_vu` varchar(200) NOT NULL,
  `mo_ta_ngan` text DEFAULT NULL,
  `mo_ta_chi_tiet` longtext DEFAULT NULL,
  `tinh_nang_noi_bat` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tinh_nang_noi_bat`)),
  `icon_css` varchar(50) DEFAULT NULL,
  `thu_tu` int(11) DEFAULT 0,
  `noi_bat` tinyint(1) DEFAULT 0,
  `trang_thai` tinyint(1) DEFAULT 1,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dich_vu`
--

INSERT INTO `dich_vu` (`id_dich_vu`, `id_danh_muc`, `ten_dich_vu`, `slug_dich_vu`, `mo_ta_ngan`, `mo_ta_chi_tiet`, `tinh_nang_noi_bat`, `icon_css`, `thu_tu`, `noi_bat`, `trang_thai`, `ngay_tao`) VALUES
(1, 1, 'VNPT-CA (Chữ ký số USB Token)', 'vnpt-ca', 'Chữ ký số USB Token truyền thống, bảo mật cao, phù hợp với doanh nghiệp cần ký kết hồ sơ thuế, bảo hiểm, hải quan.', 'VNPT-CA là dịch vụ chứng thực chữ ký số công cộng đầu tiên được Bộ Thông tin và Truyền thông cấp phép từ năm 2009...', '[\"Bảo mật tuyệt đối với USB Token\", \"Tương thích mọi hệ thống thuế, BHXH, Hải quan\", \"Hỗ trợ cài đặt tận nơi\", \"Miễn phí đổi token khi hết hạn\", \"Giá trị pháp lý toàn quốc\"]', 'fa-regular fa-file-lines', 1, 1, 1, '2026-05-14 21:44:06'),
(2, 1, 'SmartCA (Chữ ký số từ xa)', 'smartca', 'Chữ ký số từ xa, không cần USB Token, ký ngay trên điện thoại và trình duyệt web. Linh hoạt cho người hay di chuyển.', 'VNPT SmartCA là dịch vụ chứng thực chữ ký số công cộng theo mô hình ký số từ xa...', '[\"Ký số mọi lúc mọi nơi trên điện thoại, máy tính\", \"Không cần thiết bị USB Token vật lý\", \"Đáp ứng tiêu chuẩn bảo mật eIDAS\", \"Tích hợp sẵn với VNPT Invoice\", \"Quản lý lịch sử giao dịch đầy đủ\"]', 'fa-solid fa-laptop', 2, 1, 1, '2026-05-14 21:44:06'),
(3, 2, 'VNPT Invoice (Hóa đơn điện tử)', 'vnpt-invoice', 'Hóa đơn điện tử thông minh, chuẩn TT78, giúp doanh nghiệp tiết kiệm thời gian và chi phí, dễ dàng quản lý.', 'VNPT Invoice là giải pháp hóa đơn điện tử do VNPT cung cấp...', '[\"Phát hành hóa đơn chỉ trong 1 giây\", \"Tra cứu và quản lý hóa đơn tập trung\", \"Tự động gửi email cho khách hàng\", \"Kết nối trực tiếp với cơ quan thuế\", \"Tích hợp với chữ ký số VNPT-CA/SmartCA\"]', 'fa-solid fa-shield-check', 3, 1, 1, '2026-05-14 21:44:06');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `goi_cuoc`
--

CREATE TABLE `goi_cuoc` (
  `id_goi_cuoc` int(11) NOT NULL,
  `id_dich_vu` int(11) NOT NULL,
  `ten_goi` varchar(200) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `thoi_han` varchar(50) DEFAULT NULL,
  `so_thang` int(11) DEFAULT NULL,
  `gia_niem_yet` decimal(15,0) DEFAULT NULL,
  `gia_khuyen_mai` decimal(15,0) DEFAULT NULL,
  `don_vi_tinh` varchar(20) DEFAULT 'VNĐ',
  `trang_thai` tinyint(1) DEFAULT 1,
  `thu_tu` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `goi_cuoc`
--

INSERT INTO `goi_cuoc` (`id_goi_cuoc`, `id_dich_vu`, `ten_goi`, `mo_ta`, `thoi_han`, `so_thang`, `gia_niem_yet`, `gia_khuyen_mai`, `don_vi_tinh`, `trang_thai`, `thu_tu`) VALUES
(1, 1, 'Gói 1 năm - Doanh nghiệp/Tổ chức', NULL, '12 tháng', 12, 1792000, NULL, 'VNĐ', 1, 1),
(2, 1, 'Gói 2 năm - Doanh nghiệp/Tổ chức', NULL, '24 tháng', 24, 2691000, NULL, 'VNĐ', 1, 2),
(3, 1, 'Gói 3 năm - Doanh nghiệp/Tổ chức', NULL, '36 tháng', 36, 3052000, NULL, 'VNĐ', 1, 3),
(4, 1, 'Gói 1 năm - Cá nhân', NULL, '12 tháng', 12, 810000, NULL, 'VNĐ', 1, 4),
(5, 1, 'Gói 2 năm - Cá nhân', NULL, '24 tháng', 24, 1242000, NULL, 'VNĐ', 1, 5),
(6, 1, 'Gói 3 năm - Cá nhân', NULL, '36 tháng', 36, 1566000, NULL, 'VNĐ', 1, 6),
(7, 2, 'Cá nhân cơ bản', NULL, '12 tháng', 12, 220000, NULL, 'VNĐ', 1, 1),
(8, 2, 'Cá nhân cơ bản', NULL, '24 tháng', 24, 385000, NULL, 'VNĐ', 1, 2),
(9, 2, 'Cá nhân cơ bản', NULL, '36 tháng', 36, 550000, NULL, 'VNĐ', 1, 3),
(10, 2, 'Doanh nghiệp cơ bản', NULL, '12 tháng', 12, 1273000, NULL, 'VNĐ', 1, 4),
(11, 2, 'Doanh nghiệp cơ bản', NULL, '24 tháng', 24, 2190000, NULL, 'VNĐ', 1, 5),
(12, 2, 'Doanh nghiệp cơ bản', NULL, '36 tháng', 36, 2912000, NULL, 'VNĐ', 1, 6),
(13, 2, 'Doanh nghiệp nâng cao', NULL, '12 tháng', 12, 2250000, NULL, 'VNĐ', 1, 7),
(14, 2, 'Doanh nghiệp nâng cao', NULL, '24 tháng', 24, 4050000, NULL, 'VNĐ', 1, 8),
(15, 2, 'Doanh nghiệp nâng cao', NULL, '36 tháng', 36, 5700000, NULL, 'VNĐ', 1, 9),
(16, 3, 'HD300', NULL, '1 năm', 12, 421000, NULL, 'VNĐ', 1, 1),
(17, 3, 'HD500', NULL, '1 năm', 12, 589000, NULL, 'VNĐ', 1, 2),
(18, 3, 'HD1.000', NULL, '1 năm', 12, 940000, NULL, 'VNĐ', 1, 3),
(19, 3, 'HD2.000', NULL, '1 năm', 12, 1404000, NULL, 'VNĐ', 1, 4),
(20, 3, 'HD5.000', NULL, '1 năm', 12, 3018000, NULL, 'VNĐ', 1, 5),
(21, 3, 'HD10.000', NULL, '1 năm', 12, 5054000, NULL, 'VNĐ', 1, 6),
(22, 3, 'HDMax', NULL, '1 năm', 12, NULL, NULL, 'VNĐ', 1, 7);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lien_he`
--

CREATE TABLE `lien_he` (
  `id_lien_he` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `dich_vu_quan_tam` varchar(100) DEFAULT NULL,
  `noi_dung` text DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 0 COMMENT '0: chưa xử lý, 1: đã xử lý',
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lua_chon_cau_hoi`
--

CREATE TABLE `lua_chon_cau_hoi` (
  `id_lua_chon` int(11) NOT NULL,
  `id_cau_hoi` int(11) NOT NULL,
  `noi_dung_lua_chon` varchar(255) NOT NULL,
  `gia_tri_lua_chon` varchar(50) NOT NULL,
  `dich_vu_goi_y` varchar(50) DEFAULT NULL,
  `thu_tu` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lua_chon_cau_hoi`
--

INSERT INTO `lua_chon_cau_hoi` (`id_lua_chon`, `id_cau_hoi`, `noi_dung_lua_chon`, `gia_tri_lua_chon`, `dich_vu_goi_y`, `thu_tu`) VALUES
(1, 1, 'Khai thuế, bảo hiểm, hải quan', 'tax', 'ca', 1),
(2, 1, 'Xuất hóa đơn bán hàng cho khách', 'selling', 'invoice', 2),
(3, 1, 'Ký kết hợp đồng điện tử linh hoạt', 'contract', 'smartca', 3),
(4, 1, 'Cần tích hợp đầy đủ hệ sinh thái số', 'full', 'all', 4),
(5, 2, 'Có, thường xuyên ký hồ sơ ngoài văn phòng', 'yes', 'smartca', 1),
(6, 2, 'Ít, chủ yếu làm việc tại máy tính văn phòng', 'no', 'ca', 2),
(7, 3, 'Sản xuất, thương mại dịch vụ', 'trade', 'invoice', 1),
(8, 3, 'Hộ kinh doanh cá thể', 'household', 'ca', 2),
(9, 3, 'Tổ chức hành chính sự nghiệp', 'state', 'all', 3);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `danh_muc_dich_vu`
--
ALTER TABLE `danh_muc_dich_vu`
  ADD PRIMARY KEY (`id_danh_muc`);

--
-- Chỉ mục cho bảng `danh_sach_cau_hoi`
--
ALTER TABLE `danh_sach_cau_hoi`
  ADD PRIMARY KEY (`id_cau_hoi`);

--
-- Chỉ mục cho bảng `dich_vu`
--
ALTER TABLE `dich_vu`
  ADD PRIMARY KEY (`id_dich_vu`),
  ADD KEY `id_danh_muc` (`id_danh_muc`);

--
-- Chỉ mục cho bảng `goi_cuoc`
--
ALTER TABLE `goi_cuoc`
  ADD PRIMARY KEY (`id_goi_cuoc`),
  ADD KEY `id_dich_vu` (`id_dich_vu`);

--
-- Chỉ mục cho bảng `lien_he`
--
ALTER TABLE `lien_he`
  ADD PRIMARY KEY (`id_lien_he`);

--
-- Chỉ mục cho bảng `lua_chon_cau_hoi`
--
ALTER TABLE `lua_chon_cau_hoi`
  ADD PRIMARY KEY (`id_lua_chon`),
  ADD KEY `id_cau_hoi` (`id_cau_hoi`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `danh_muc_dich_vu`
--
ALTER TABLE `danh_muc_dich_vu`
  MODIFY `id_danh_muc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `danh_sach_cau_hoi`
--
ALTER TABLE `danh_sach_cau_hoi`
  MODIFY `id_cau_hoi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `dich_vu`
--
ALTER TABLE `dich_vu`
  MODIFY `id_dich_vu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `goi_cuoc`
--
ALTER TABLE `goi_cuoc`
  MODIFY `id_goi_cuoc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `lien_he`
--
ALTER TABLE `lien_he`
  MODIFY `id_lien_he` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lua_chon_cau_hoi`
--
ALTER TABLE `lua_chon_cau_hoi`
  MODIFY `id_lua_chon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `dich_vu`
--
ALTER TABLE `dich_vu`
  ADD CONSTRAINT `dich_vu_ibfk_1` FOREIGN KEY (`id_danh_muc`) REFERENCES `danh_muc_dich_vu` (`id_danh_muc`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `goi_cuoc`
--
ALTER TABLE `goi_cuoc`
  ADD CONSTRAINT `goi_cuoc_ibfk_1` FOREIGN KEY (`id_dich_vu`) REFERENCES `dich_vu` (`id_dich_vu`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `lua_chon_cau_hoi`
--
ALTER TABLE `lua_chon_cau_hoi`
  ADD CONSTRAINT `lua_chon_cau_hoi_ibfk_1` FOREIGN KEY (`id_cau_hoi`) REFERENCES `danh_sach_cau_hoi` (`id_cau_hoi`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
