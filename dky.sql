-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 08, 2025 lúc 07:19 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `dangky`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dky`
--

CREATE TABLE `dky` (
  `id` int(100) NOT NULL,
  `hoten` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `dky`
--

INSERT INTO `dky` (`id`, `hoten`, `email`, `username`, `password`) VALUES
(0, '', 'giaptai@gmail.com', 'abv', '$2y$10$xg2GJbRhAGNp6pLxP71qHuji5/p4Y6atrSUqKqD5Bsc5/Jn5mbEWO'),
(0, '', 'giaptai@gmail.com', 'abc', '$2y$10$UGrLFdx5uVMun21.Yzfs6ehUm9ip8zW8kJBH2iE00ufdk4J5cmxfi'),
(0, '', 'giaptai@gmail.com', 'abccc', '$2y$10$smka7Yh3tIdK545EwfTMOe/mfHo1qGzzu3TcSIV6yTz9W/wTLAERO'),
(0, '', 'giaptai@gmail.com', 'abccb', '$2y$10$qW8/QuCRHHWDxMcfVyIiT.tchcgW/GPQXKhy/QHBxwyIq46HgnELe');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
