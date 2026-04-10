-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost
-- Thời gian đã tạo: Th4 09, 2026 lúc 05:08 PM
-- Phiên bản máy phục vụ: 8.4.7
-- Phiên bản PHP: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `vau`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_city`
--

CREATE TABLE `table_city` (
  `id` int NOT NULL,
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugvi` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `level` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `code` varchar(2) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `type` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_color`
--

CREATE TABLE `table_color` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nameen` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `color` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type_show` tinyint(1) DEFAULT '0',
  `type` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_congno`
--

CREATE TABLE `table_congno` (
  `id` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `id_ketoan` int DEFAULT NULL,
  `id_ctv` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ngaythanhtoan` timestamp NULL DEFAULT NULL,
  `ngaychothoadon` timestamp NULL DEFAULT NULL,
  `sohoadon` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ghichu` text COLLATE utf8mb4_general_ci,
  `hanthanhtoan` timestamp NULL DEFAULT NULL,
  `status` int DEFAULT '0',
  `sohoadon_thamchieu` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ngaytaohoadon` timestamp NULL DEFAULT NULL,
  `id_sale` int DEFAULT '0',
  `id_success` int DEFAULT '0',
  `tungay` timestamp NULL DEFAULT NULL,
  `denngay` timestamp NULL DEFAULT NULL,
  `songaythanhtoan` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_congno_daily`
--

CREATE TABLE `table_congno_daily` (
  `id` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `id_ketoan` int DEFAULT NULL,
  `id_ctv` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ngaythanhtoan` timestamp NULL DEFAULT NULL,
  `ngaychothoadon` timestamp NULL DEFAULT NULL,
  `sohoadon` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ghichu` text COLLATE utf8mb4_general_ci,
  `hanthanhtoan` timestamp NULL DEFAULT NULL,
  `status` int DEFAULT '0',
  `sohoadon_thamchieu` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ngaytaohoadon` timestamp NULL DEFAULT NULL,
  `id_sale` int DEFAULT '0',
  `id_success` int DEFAULT '0',
  `tungay` timestamp NULL DEFAULT NULL,
  `denngay` timestamp NULL DEFAULT NULL,
  `songaythanhtoan` int DEFAULT NULL,
  `id_daily` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_congno_daily_detail`
--

CREATE TABLE `table_congno_daily_detail` (
  `id` int NOT NULL,
  `id_congno` int DEFAULT NULL,
  `id_order` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_congno_detail`
--

CREATE TABLE `table_congno_detail` (
  `id` int NOT NULL,
  `id_congno` int DEFAULT NULL,
  `id_order` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_contact`
--

CREATE TABLE `table_contact` (
  `id` int UNSIGNED NOT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file_attach` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `content` mediumtext COLLATE utf8mb4_general_ci,
  `notes` mediumtext COLLATE utf8mb4_general_ci,
  `address` mediumtext COLLATE utf8mb4_general_ci,
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `numb` int DEFAULT '0',
  `type` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_counter`
--

CREATE TABLE `table_counter` (
  `id` int NOT NULL,
  `tm` int DEFAULT '0',
  `ip` varchar(39) COLLATE utf8mb4_general_ci DEFAULT '0.0.0.0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `os` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `browser` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `device` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_district`
--

CREATE TABLE `table_district` (
  `id` int NOT NULL,
  `id_city` int DEFAULT '0',
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugvi` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `code` varchar(3) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `level` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_excel`
--

CREATE TABLE `table_excel` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_gallery`
--

CREATE TABLE `table_gallery` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `id_properties` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hash` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nameen` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_color` int DEFAULT '0',
  `file_attach` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link_video` mediumtext COLLATE utf8mb4_general_ci,
  `numb` int DEFAULT '0',
  `type` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type_parent` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `com` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `date_updated` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_id_tracking`
--

CREATE TABLE `table_id_tracking` (
  `id` int NOT NULL,
  `id_order` int DEFAULT NULL,
  `id_package` int DEFAULT NULL,
  `tracking_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tracking_numbers` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `courier_code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_kiemhang`
--

CREATE TABLE `table_kiemhang` (
  `id` int NOT NULL,
  `id_package` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `note` text COLLATE utf8mb4_general_ci
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_kiemhang_photo`
--

CREATE TABLE `table_kiemhang_photo` (
  `id` int NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_package` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_link`
--

CREATE TABLE `table_link` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `slugvi` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugen` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nameen` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_general_ci,
  `type` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type_parent` text COLLATE utf8mb4_general_ci,
  `type_link` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link` text COLLATE utf8mb4_general_ci,
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `numb` int DEFAULT '0',
  `table` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `field` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_member`
--

CREATE TABLE `table_member` (
  `id` int UNSIGNED NOT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fullname` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `id_sale` int DEFAULT '0',
  `id_ctv` int DEFAULT '0',
  `id_khachhang` int DEFAULT '0',
  `id_province` int DEFAULT '0',
  `id_ward` int DEFAULT '0',
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_news`
--

CREATE TABLE `table_news` (
  `id` int UNSIGNED NOT NULL,
  `id_list` int DEFAULT '0',
  `id_item` int DEFAULT '0',
  `id_cat` int DEFAULT '0',
  `id_sub` int DEFAULT '0',
  `id_parent` int NOT NULL DEFAULT '0',
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `slugvi` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugen` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contenten` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `contentvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `descen` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `descvi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `nameen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `namevi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `date_publish` timestamp NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `view` int DEFAULT '0',
  `positionen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `positionvi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `options2` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `id_country` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `id_dichvu` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `id_user` int DEFAULT '0',
  `noibo` int DEFAULT '0',
  `khachhang` int DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_orders`
--

CREATE TABLE `table_orders` (
  `id` bigint UNSIGNED NOT NULL,
  `id_bill` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_sale` int DEFAULT '0',
  `id_manager` int DEFAULT '0',
  `id_ctv` int DEFAULT '0',
  `id_ketoan` int DEFAULT '0',
  `id_ops` int DEFAULT '0',
  `id_cs` int DEFAULT '0',
  `id_customer` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `info_ctv` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `info_sender` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `info_receiver` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `info_pickup` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `bill_status` int DEFAULT '416',
  `dichvu` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `payment` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `id_create` int DEFAULT '0',
  `payment_status` int DEFAULT '0',
  `payment_status_ncc` int NOT NULL DEFAULT '0',
  `shipper_status` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `ngaynhanhang` timestamp NULL DEFAULT NULL,
  `ngayxuathang` timestamp NULL DEFAULT NULL,
  `ngaygiaohang` timestamp NULL DEFAULT NULL,
  `ngaygiaodukien` timestamp NULL DEFAULT NULL,
  `dim` int DEFAULT '0',
  `tracking_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo_payment_khachhang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo_payment_ncc` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hoadon_khachhang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hoadon_ncc` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dim_thucte` int DEFAULT '0',
  `dim_xuatkho` int DEFAULT NULL,
  `dim_daily` int DEFAULT '0',
  `lock_order` int DEFAULT '0',
  `last_update_info` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `last_update_dichvu` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `last_update_pickup` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `re_weight` double DEFAULT NULL,
  `ketoan_success` int DEFAULT '0',
  `sale_success` int DEFAULT '0',
  `payment_success` int DEFAULT '0',
  `ghichu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `payment_khachhang_ngaythanhtoan` timestamp NULL DEFAULT NULL,
  `payment_ncc_ngaythanhtoan` timestamp NULL DEFAULT NULL,
  `ma_daily` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_thamchieu` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mathamchieu` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trackingmore_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ref_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kiemhang_status` int DEFAULT '0' COMMENT '0: Chưa kiểm\r\n1: Đã kiểm\r\n2: Đã chốt'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_action`
--

CREATE TABLE `table_order_action` (
  `id` int NOT NULL,
  `id_order` int DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `success` int DEFAULT '0',
  `type` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_history`
--

CREATE TABLE `table_order_history` (
  `id` int NOT NULL,
  `id_order` int DEFAULT '0',
  `thoigian` timestamp NULL DEFAULT NULL,
  `trangthai` text COLLATE utf8mb4_general_ci,
  `diadiem` text COLLATE utf8mb4_general_ci,
  `ghichu` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `main` int DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_notes`
--

CREATE TABLE `table_order_notes` (
  `id` int NOT NULL,
  `id_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_user` int DEFAULT '0',
  `note` text COLLATE utf8mb4_general_ci
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_package`
--

CREATE TABLE `table_order_package` (
  `id` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `id_order` int DEFAULT '0',
  `code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `length` double DEFAULT NULL,
  `width` double DEFAULT NULL,
  `height` double DEFAULT NULL,
  `c_weight` double DEFAULT NULL,
  `v_weight` double DEFAULT NULL,
  `g_weight` double DEFAULT NULL,
  `package_type` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_package_daily`
--

CREATE TABLE `table_order_package_daily` (
  `id` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `id_order` int DEFAULT '0',
  `code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `length` double DEFAULT NULL,
  `width` double DEFAULT NULL,
  `height` double DEFAULT NULL,
  `c_weight` double DEFAULT NULL,
  `v_weight` double DEFAULT NULL,
  `g_weight` double DEFAULT NULL,
  `package_type` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_package_thucte`
--

CREATE TABLE `table_order_package_thucte` (
  `id` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `id_order` int DEFAULT '0',
  `code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `length` double DEFAULT NULL,
  `width` double DEFAULT NULL,
  `height` double DEFAULT NULL,
  `c_weight` double DEFAULT NULL,
  `v_weight` double DEFAULT NULL,
  `g_weight` double DEFAULT NULL,
  `package_type` int DEFAULT NULL,
  `mathamchieu` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_thamchieu` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tracking_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_photo`
--

CREATE TABLE `table_order_photo` (
  `id` int NOT NULL,
  `id_order` int NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `numb` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_photo_pickup`
--

CREATE TABLE `table_order_photo_pickup` (
  `id` int NOT NULL,
  `id_order` int NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `numb` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_photo_thucte`
--

CREATE TABLE `table_order_photo_thucte` (
  `id` int NOT NULL,
  `id_order` int NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `numb` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_order_photo_xuatkho`
--

CREATE TABLE `table_order_photo_xuatkho` (
  `id` int NOT NULL,
  `id_order` int NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `numb` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_packages`
--

CREATE TABLE `table_packages` (
  `id` int NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo_qr` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo_bar_code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ngayxuat` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` int DEFAULT '0',
  `id_ops` int DEFAULT '0',
  `ngaychottai` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_packages_detail`
--

CREATE TABLE `table_packages_detail` (
  `id` int NOT NULL,
  `id_order` int DEFAULT '0',
  `id_package` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_package_invoices`
--

CREATE TABLE `table_package_invoices` (
  `id` int NOT NULL,
  `package_code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_order` int DEFAULT NULL,
  `tenhang` text COLLATE utf8mb4_general_ci NOT NULL,
  `chatlieu` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `xuatxu` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hscode` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `soluong` int NOT NULL DEFAULT '0',
  `loai` int NOT NULL DEFAULT '0',
  `dongia` double NOT NULL,
  `total` double NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_package_invoices_daily`
--

CREATE TABLE `table_package_invoices_daily` (
  `id` int NOT NULL,
  `package_code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_order` int DEFAULT NULL,
  `tenhang` text COLLATE utf8mb4_general_ci NOT NULL,
  `chatlieu` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `xuatxu` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hscode` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `soluong` int NOT NULL DEFAULT '0',
  `loai` int NOT NULL DEFAULT '0',
  `dongia` double NOT NULL,
  `total` double NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_permissions`
--

CREATE TABLE `table_permissions` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_photo`
--

CREATE TABLE `table_photo` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contenten` mediumtext COLLATE utf8mb4_general_ci,
  `contentvi` mediumtext COLLATE utf8mb4_general_ci,
  `descen` mediumtext COLLATE utf8mb4_general_ci,
  `descvi` mediumtext COLLATE utf8mb4_general_ci,
  `nameen` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link` mediumtext COLLATE utf8mb4_general_ci,
  `link_video` mediumtext COLLATE utf8mb4_general_ci,
  `options` mediumtext COLLATE utf8mb4_general_ci,
  `type` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `com` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `link_redirect` text COLLATE utf8mb4_general_ci,
  `redirect` int DEFAULT '301'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_pickup`
--

CREATE TABLE `table_pickup` (
  `id` int NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  `id_shipper` int DEFAULT NULL,
  `id_status` int DEFAULT NULL,
  `id_ctv` int DEFAULT NULL,
  `info_pickup` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `price` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ngayhen` timestamp NULL DEFAULT NULL,
  `ngaynhanhang` timestamp NULL DEFAULT NULL,
  `info_khachhang` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `ghichu` text COLLATE utf8mb4_general_ci
) ;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_province`
--

CREATE TABLE `table_province` (
  `id` int NOT NULL,
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugvi` char(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_user` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_roles`
--

CREATE TABLE `table_roles` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '1',
  `root` int DEFAULT '0',
  `short_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `color` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_role_has_permissions`
--

CREATE TABLE `table_role_has_permissions` (
  `role_id` int UNSIGNED NOT NULL,
  `permission_id` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_seo`
--

CREATE TABLE `table_seo` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `com` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `act` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `titlevi` mediumtext COLLATE utf8mb4_general_ci,
  `keywordsvi` mediumtext COLLATE utf8mb4_general_ci,
  `descriptionvi` mediumtext COLLATE utf8mb4_general_ci,
  `titleen` mediumtext COLLATE utf8mb4_general_ci,
  `keywordsen` mediumtext COLLATE utf8mb4_general_ci,
  `descriptionen` mediumtext COLLATE utf8mb4_general_ci,
  `schemavi` text COLLATE utf8mb4_general_ci,
  `schemaen` text COLLATE utf8mb4_general_ci,
  `seo_focusvi` text COLLATE utf8mb4_general_ci,
  `seo_focusen` text COLLATE utf8mb4_general_ci,
  `meta` longtext COLLATE utf8mb4_general_ci,
  `options` text COLLATE utf8mb4_general_ci
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_seopage`
--

CREATE TABLE `table_seopage` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `options` mediumtext COLLATE utf8mb4_general_ci,
  `type` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `titlevi` mediumtext COLLATE utf8mb4_general_ci,
  `keywordsvi` mediumtext COLLATE utf8mb4_general_ci,
  `descriptionvi` mediumtext COLLATE utf8mb4_general_ci,
  `titleen` mediumtext COLLATE utf8mb4_general_ci,
  `keywordsen` mediumtext COLLATE utf8mb4_general_ci,
  `descriptionen` mediumtext COLLATE utf8mb4_general_ci,
  `date_created` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_updated` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_setting`
--

CREATE TABLE `table_setting` (
  `id` int NOT NULL,
  `options` mediumtext COLLATE utf8mb4_general_ci,
  `mastertool` mediumtext COLLATE utf8mb4_general_ci,
  `headjs` mediumtext COLLATE utf8mb4_general_ci,
  `bodyjs` mediumtext COLLATE utf8mb4_general_ci,
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nameen` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `addressvi` text COLLATE utf8mb4_general_ci,
  `addressen` text COLLATE utf8mb4_general_ci,
  `analytics` mediumtext COLLATE utf8mb4_general_ci,
  `type` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_slug`
--

CREATE TABLE `table_slug` (
  `id` int UNSIGNED NOT NULL,
  `id_parent` int DEFAULT '0',
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nameen` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugvi` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugen` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `com` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `act` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `model` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `controller` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_static`
--

CREATE TABLE `table_static` (
  `id` int UNSIGNED NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `options` mediumtext COLLATE utf8mb4_general_ci,
  `slugvi` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugen` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contenten` mediumtext COLLATE utf8mb4_general_ci,
  `contentvi` mediumtext COLLATE utf8mb4_general_ci,
  `descen` mediumtext COLLATE utf8mb4_general_ci,
  `descvi` mediumtext COLLATE utf8mb4_general_ci,
  `nameen` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file_attach` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `options2` longtext COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user`
--

CREATE TABLE `table_user` (
  `id` int UNSIGNED NOT NULL,
  `id_permission` int DEFAULT '0',
  `username` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `confirm_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fullname` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `login_session` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lastlogin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` tinyint(1) DEFAULT '1',
  `secret_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `remember_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_province` int DEFAULT NULL,
  `id_ward` int DEFAULT NULL,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `id_sale` int DEFAULT '0',
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_has_permissions`
--

CREATE TABLE `table_user_has_permissions` (
  `permission_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_has_roles`
--

CREATE TABLE `table_user_has_roles` (
  `role_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_limit`
--

CREATE TABLE `table_user_limit` (
  `id` int NOT NULL,
  `login_ip` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `login_attempts` int NOT NULL,
  `attempt_time` int NOT NULL,
  `locked_time` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_log`
--

CREATE TABLE `table_user_log` (
  `id` int UNSIGNED NOT NULL,
  `id_user` int DEFAULT '0',
  `ip` varchar(50) COLLATE utf8mb4_general_ci DEFAULT '0.0.0.0',
  `timelog` int DEFAULT '0',
  `user_agent` mediumtext COLLATE utf8mb4_general_ci,
  `login_session` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lastlogin` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `operation` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `device` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_user_online`
--

CREATE TABLE `table_user_online` (
  `session` char(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `time` int DEFAULT '0',
  `ip` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_vsvx`
--

CREATE TABLE `table_vsvx` (
  `id` int NOT NULL,
  `id_dichvu` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_ward`
--

CREATE TABLE `table_ward` (
  `id` int UNSIGNED NOT NULL,
  `id_city` int DEFAULT '0',
  `id_district` int DEFAULT '0',
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugvi` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `code` varchar(5) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `level` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_updated` int DEFAULT '0',
  `date_created` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ship_price` double DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_user` int DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `table_wards`
--

CREATE TABLE `table_wards` (
  `id` int NOT NULL,
  `parent_code` int DEFAULT NULL,
  `namevi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slugvi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `numb` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_user` int DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `table_city`
--
ALTER TABLE `table_city`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slug` (`slugvi`);
ALTER TABLE `table_city` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_color`
--
ALTER TABLE `table_color`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_congno`
--
ALTER TABLE `table_congno`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_congno_daily`
--
ALTER TABLE `table_congno_daily`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_congno_daily_detail`
--
ALTER TABLE `table_congno_daily_detail`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_congno_detail`
--
ALTER TABLE `table_congno_detail`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_contact`
--
ALTER TABLE `table_contact`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_contact` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_counter`
--
ALTER TABLE `table_counter`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_district`
--
ALTER TABLE `table_district`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_city` (`id_city`),
  ADD KEY `slug` (`slugvi`);
ALTER TABLE `table_district` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_excel`
--
ALTER TABLE `table_excel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_gallery`
--
ALTER TABLE `table_gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `id_properties` (`id_properties`),
  ADD KEY `id_color` (`id_color`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_gallery` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_id_tracking`
--
ALTER TABLE `table_id_tracking`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_kiemhang`
--
ALTER TABLE `table_kiemhang`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_kiemhang_photo`
--
ALTER TABLE `table_kiemhang_photo`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_link`
--
ALTER TABLE `table_link`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_link` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_member`
--
ALTER TABLE `table_member`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_news`
--
ALTER TABLE `table_news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_list` (`id_list`),
  ADD KEY `id_item` (`id_item`),
  ADD KEY `id_cat` (`id_cat`),
  ADD KEY `id_sub` (`id_sub`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `date_publish` (`date_publish`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_news` ADD FULLTEXT KEY `status` (`status`);
ALTER TABLE `table_news` ADD FULLTEXT KEY `namevi` (`namevi`);

--
-- Chỉ mục cho bảng `table_orders`
--
ALTER TABLE `table_orders`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_action`
--
ALTER TABLE `table_order_action`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_history`
--
ALTER TABLE `table_order_history`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_notes`
--
ALTER TABLE `table_order_notes`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_package`
--
ALTER TABLE `table_order_package`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_package_daily`
--
ALTER TABLE `table_order_package_daily`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_package_thucte`
--
ALTER TABLE `table_order_package_thucte`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_photo`
--
ALTER TABLE `table_order_photo`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_photo_pickup`
--
ALTER TABLE `table_order_photo_pickup`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_photo_thucte`
--
ALTER TABLE `table_order_photo_thucte`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_order_photo_xuatkho`
--
ALTER TABLE `table_order_photo_xuatkho`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_packages`
--
ALTER TABLE `table_packages`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_packages_detail`
--
ALTER TABLE `table_packages_detail`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_package_invoices`
--
ALTER TABLE `table_package_invoices`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_package_invoices_daily`
--
ALTER TABLE `table_package_invoices_daily`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_permissions`
--
ALTER TABLE `table_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Chỉ mục cho bảng `table_photo`
--
ALTER TABLE `table_photo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_photo` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_pickup`
--
ALTER TABLE `table_pickup`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_province`
--
ALTER TABLE `table_province`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_roles`
--
ALTER TABLE `table_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Chỉ mục cho bảng `table_role_has_permissions`
--
ALTER TABLE `table_role_has_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `role_has_permissions_permission_id_foreign` (`permission_id`);

--
-- Chỉ mục cho bảng `table_seo`
--
ALTER TABLE `table_seo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_seopage`
--
ALTER TABLE `table_seopage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_setting`
--
ALTER TABLE `table_setting`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_slug`
--
ALTER TABLE `table_slug`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_parent` (`id_parent`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);

--
-- Chỉ mục cho bảng `table_static`
--
ALTER TABLE `table_static`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slugvi` (`slugvi`),
  ADD KEY `slugen` (`slugen`),
  ADD KEY `type` (`type`);
ALTER TABLE `table_static` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_user`
--
ALTER TABLE `table_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_permission` (`id_permission`);
ALTER TABLE `table_user` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_user_has_permissions`
--
ALTER TABLE `table_user_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`user_id`);

--
-- Chỉ mục cho bảng `table_user_has_roles`
--
ALTER TABLE `table_user_has_roles`
  ADD PRIMARY KEY (`role_id`,`user_id`);

--
-- Chỉ mục cho bảng `table_user_limit`
--
ALTER TABLE `table_user_limit`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_user_log`
--
ALTER TABLE `table_user_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Chỉ mục cho bảng `table_vsvx`
--
ALTER TABLE `table_vsvx`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `table_ward`
--
ALTER TABLE `table_ward`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_city` (`id_city`),
  ADD KEY `id_district` (`id_district`),
  ADD KEY `slug` (`slugvi`);
ALTER TABLE `table_ward` ADD FULLTEXT KEY `status` (`status`);

--
-- Chỉ mục cho bảng `table_wards`
--
ALTER TABLE `table_wards`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `table_city`
--
ALTER TABLE `table_city`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_color`
--
ALTER TABLE `table_color`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_congno`
--
ALTER TABLE `table_congno`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_congno_daily`
--
ALTER TABLE `table_congno_daily`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_congno_daily_detail`
--
ALTER TABLE `table_congno_daily_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_congno_detail`
--
ALTER TABLE `table_congno_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_contact`
--
ALTER TABLE `table_contact`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_counter`
--
ALTER TABLE `table_counter`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_district`
--
ALTER TABLE `table_district`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_excel`
--
ALTER TABLE `table_excel`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_gallery`
--
ALTER TABLE `table_gallery`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_id_tracking`
--
ALTER TABLE `table_id_tracking`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_kiemhang`
--
ALTER TABLE `table_kiemhang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_kiemhang_photo`
--
ALTER TABLE `table_kiemhang_photo`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_link`
--
ALTER TABLE `table_link`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_member`
--
ALTER TABLE `table_member`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_news`
--
ALTER TABLE `table_news`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_orders`
--
ALTER TABLE `table_orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_action`
--
ALTER TABLE `table_order_action`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_history`
--
ALTER TABLE `table_order_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_notes`
--
ALTER TABLE `table_order_notes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_package`
--
ALTER TABLE `table_order_package`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_package_daily`
--
ALTER TABLE `table_order_package_daily`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_package_thucte`
--
ALTER TABLE `table_order_package_thucte`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_photo`
--
ALTER TABLE `table_order_photo`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_photo_pickup`
--
ALTER TABLE `table_order_photo_pickup`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_photo_thucte`
--
ALTER TABLE `table_order_photo_thucte`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_order_photo_xuatkho`
--
ALTER TABLE `table_order_photo_xuatkho`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_packages`
--
ALTER TABLE `table_packages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_packages_detail`
--
ALTER TABLE `table_packages_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_package_invoices`
--
ALTER TABLE `table_package_invoices`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_package_invoices_daily`
--
ALTER TABLE `table_package_invoices_daily`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_permissions`
--
ALTER TABLE `table_permissions`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_photo`
--
ALTER TABLE `table_photo`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_pickup`
--
ALTER TABLE `table_pickup`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_province`
--
ALTER TABLE `table_province`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_roles`
--
ALTER TABLE `table_roles`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_seo`
--
ALTER TABLE `table_seo`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_seopage`
--
ALTER TABLE `table_seopage`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_setting`
--
ALTER TABLE `table_setting`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_slug`
--
ALTER TABLE `table_slug`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_static`
--
ALTER TABLE `table_static`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_user`
--
ALTER TABLE `table_user`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_user_limit`
--
ALTER TABLE `table_user_limit`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_user_log`
--
ALTER TABLE `table_user_log`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_vsvx`
--
ALTER TABLE `table_vsvx`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_ward`
--
ALTER TABLE `table_ward`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `table_wards`
--
ALTER TABLE `table_wards`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `table_role_has_permissions`
--
ALTER TABLE `table_role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `table_permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `table_roles` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `table_user_has_permissions`
--
ALTER TABLE `table_user_has_permissions`
  ADD CONSTRAINT `user_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `table_permissions` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `table_user_has_roles`
--
ALTER TABLE `table_user_has_roles`
  ADD CONSTRAINT `user_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `table_roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
