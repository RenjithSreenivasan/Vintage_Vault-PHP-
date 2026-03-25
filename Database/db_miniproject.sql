-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 25, 2026 at 04:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_miniproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_adminreg`
--

CREATE TABLE `tbl_adminreg` (
  `Admin_id` int(11) NOT NULL,
  `Admin_name` varchar(100) NOT NULL,
  `Admin_email` varchar(100) NOT NULL,
  `Admin_contact` varchar(100) NOT NULL,
  `Admin_password` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_adminreg`
--

INSERT INTO `tbl_adminreg` (`Admin_id`, `Admin_name`, `Admin_email`, `Admin_contact`, `Admin_password`) VALUES
(5, 'Renjith sreenivasan', 'renjithsreenivasan49@gmail.com', '8606217184', 'Admin@123');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_auction`
--

CREATE TABLE `tbl_auction` (
  `auction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `starting_time` varchar(100) NOT NULL,
  `auction_discription` varchar(300) NOT NULL,
  `auction_status` int(20) DEFAULT 0,
  `auction_date_time` varchar(100) NOT NULL,
  `total_amound` int(200) NOT NULL,
  `grand_total` varchar(100) NOT NULL,
  `bid_id` int(11) NOT NULL,
  `last_bid_time` datetime DEFAULT NULL,
  `end_time` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_auction`
--

INSERT INTO `tbl_auction` (`auction_id`, `product_id`, `seller_id`, `user_id`, `starting_time`, `auction_discription`, `auction_status`, `auction_date_time`, `total_amound`, `grand_total`, `bid_id`, `last_bid_time`, `end_time`) VALUES
(1, 1, 2, 2, '17:00', 'orginal ford mustang gt 1965', 2, '2025-10-14', 11000000, '9840000', 6, '2025-09-20 18:08:59', '2025-09-20 14:38:36'),
(2, 5, 4, 2, '12:00', 'Widely regarded as the rarest Pokémon card in existence,real', 2, '2025-09-14', 500000, '615000', 20, '0000-00-00 00:00:00', '2025-11-19 05:38:09'),
(3, 2, 2, 2, '10:00', 'real', 2, '2025-09-15', 30000, '73800', 22, '2025-11-19 13:10:59', '2025-11-19 08:41:41'),
(4, 6, 5, 2, '12:34', '8 Hand Painted Vintage Paris Cityscape Oil Paintings, Original Parisian Artworks, 20th Century Street Night Scene Wall Art, City of Lights ', 0, '2025-09-15', 60000, '73800', 13, '0000-00-00 00:00:00', '2025-09-15 10:49:25'),
(5, 7, 7, 7, '10:00', ' Intel Core Ultra 9 285K , NVIDIA RTX 5090 32GB, 128GB RAM DDR5 ,1TB M.2 NVME Gen4 SSD  Custom PC Build verified', 2, '2025-11-18', 700000, '861000', 16, '0000-00-00 00:00:00', '2025-11-17 17:23:04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_auctioneer`
--

CREATE TABLE `tbl_auctioneer` (
  `organisation_id` int(11) NOT NULL,
  `organisation_name` varchar(100) NOT NULL,
  `organisation_email` varchar(100) NOT NULL,
  `oganisation_contact` varchar(11) NOT NULL,
  `oganisation_password` varchar(100) NOT NULL,
  `oganisation_addresss` varchar(300) NOT NULL,
  `place_id` int(11) NOT NULL,
  `oganisation_photo` varchar(500) NOT NULL,
  `gst` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_auctioneer`
--

INSERT INTO `tbl_auctioneer` (`organisation_id`, `organisation_name`, `organisation_email`, `oganisation_contact`, `oganisation_password`, `oganisation_addresss`, `place_id`, `oganisation_photo`, `gst`) VALUES
(1, 'Shaiju Damodaran', 'godofthundert032@gmail.com', '9526999521', 'God@234', 'Chandrakanth  H ,Aroor, Alappuzha, Kerala, India', 7, 'auctioneer.jpeg', '22AAAAA0000A1Z5');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bid`
--

CREATE TABLE `tbl_bid` (
  `bid_id` int(11) NOT NULL,
  `auction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bid_amound` varchar(100) NOT NULL,
  `bid_time` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_bid`
--

INSERT INTO `tbl_bid` (`bid_id`, `auction_id`, `user_id`, `bid_amound`, `bid_time`) VALUES
(1, 1, 2, '6000000', '2025-09-17 15:18:32'),
(2, 1, 2, '7000000', '2025-09-17 15:19:59'),
(3, 1, 4, '8000000', '2025-09-20 18:07:24'),
(4, 1, 2, '9000000', '2025-09-20 18:08:01'),
(5, 1, 4, '10000000', '2025-09-20 18:08:16'),
(6, 1, 2, '11000000', '2025-09-20 18:08:29'),
(7, 5, 4, '410000', '2025-11-17 21:48:43'),
(8, 5, 7, '420000', '2025-11-17 21:49:08'),
(9, 5, 4, '450000', '2025-11-17 21:49:31'),
(10, 5, 7, '470000', '2025-11-17 21:49:40'),
(11, 5, 4, '500000', '2025-11-17 21:49:57'),
(12, 5, 7, '520000', '2025-11-17 21:50:09'),
(13, 5, 4, '540000', '2025-11-17 21:50:16'),
(14, 5, 7, '600000', '2025-11-17 21:50:26'),
(15, 5, 4, '650000', '2025-11-17 21:50:40'),
(16, 5, 7, '700000', '2025-11-17 21:50:48'),
(17, 2, 2, '300000', '2025-11-19 10:06:29'),
(18, 2, 2, '350000', '2025-11-19 10:06:50'),
(19, 2, 5, '400000', '2025-11-19 10:07:37'),
(20, 2, 2, '500000', '2025-11-19 10:07:59'),
(21, 3, 7, '20000', '2025-11-19 13:09:50'),
(22, 3, 2, '30000', '2025-11-19 13:10:29');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(1, 'Automobiles'),
(2, 'Jewelry'),
(3, 'Clocks'),
(4, 'Paintings'),
(5, 'Sculptures'),
(6, 'Musical Instruments'),
(7, 'Artifacts'),
(8, 'Manuscripts'),
(9, 'Weapons'),
(10, 'Scientific Instruments'),
(12, 'Collectibles'),
(13, 'Electronics');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(100) NOT NULL,
  `complaint_content` varchar(500) NOT NULL,
  `complaint_status` int(10) NOT NULL DEFAULT 0,
  `complaint_reply` varchar(500) NOT NULL,
  `user_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_status`, `complaint_reply`, `user_id`, `seller_id`) VALUES
(1, 'SLOW', 'slow replay', 0, 'we will improve\r\n', 0, 2),
(2, 'time', 'need more time', 0, 'ok we understand', 2, 0),
(3, 'tecnical', 'lag issue\r\n', 0, 'we will fix\r\n', 7, 0),
(4, 'fast', 'need faster response\r\n', 0, '', 0, 7);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(20) NOT NULL,
  `district_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(1, 'Thiruvananthapuram'),
(2, 'Kollam'),
(3, 'Pathanamthitta'),
(4, 'Alappuzha'),
(5, 'Kottayam'),
(6, 'Idukki'),
(7, 'Ernakulam'),
(8, 'Thrissur'),
(9, 'Palakkad'),
(10, 'Malappuram'),
(11, 'Kozhikode'),
(12, 'Wayanad'),
(13, 'Kannur'),
(14, 'Kasaragod');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `feedback_datetime` varchar(100) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `feedback_condent` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `user_id`, `feedback_datetime`, `seller_id`, `feedback_condent`) VALUES
(1, 0, '2025-09-12 13:17:02', 2, 'GOOD WEBSTE'),
(2, 2, '2025-09-15 17:32:16', 0, 'good website ,fast,real and rare productes\r\n'),
(3, 2, '2025-09-15 17:32:27', 0, 'good'),
(4, 7, '2025-11-17 21:24:56', 0, 'good website'),
(5, 0, '2025-11-17 21:32:03', 7, 'user friendly website');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payment`
--

CREATE TABLE `tbl_payment` (
  `payment_id` int(11) NOT NULL,
  `auction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bid_id` int(11) NOT NULL,
  `payment_status` int(11) NOT NULL,
  `payment_date` varchar(100) NOT NULL,
  `amound` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_payment`
--

INSERT INTO `tbl_payment` (`payment_id`, `auction_id`, `user_id`, `bid_id`, `payment_status`, `payment_date`, `amound`) VALUES
(1, 1, 2, 3, 1, '0000-00-00 00:00:00', 9840000),
(2, 3, 3, 8, 1, '0000-00-00 00:00:00', 73800),
(3, 4, 2, 13, 1, '0000-00-00 00:00:00', 73800),
(4, 1, 2, 2, 1, '0000-00-00 00:00:00', 9840000),
(5, 5, 7, 16, 1, '0000-00-00 00:00:00', 861000),
(6, 2, 2, 20, 1, '0000-00-00 00:00:00', 615000),
(7, 3, 2, 22, 1, '2025-11-19 13:10:59', 73800);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(100) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(1, 'Varkala', 1),
(2, 'Neyyattinkara', 1),
(3, 'Paravur', 2),
(4, 'Punalur', 2),
(5, 'Adoor', 3),
(6, 'Kozhencherry', 3),
(7, 'Cherthala', 4),
(8, 'Ambalappuzha', 4),
(9, 'Pala', 5),
(10, 'Changanassery', 5),
(11, 'Kattappana', 6),
(12, 'Munnar', 6),
(13, 'Aluva', 7),
(14, 'Kochi', 7),
(15, 'Guruvayur', 8),
(16, 'Irinjalakuda', 8),
(17, 'Ottapalam', 9),
(18, 'Chittur', 9),
(19, 'Manjeri', 10),
(20, 'Tirur', 10),
(21, 'Vatakara', 11),
(22, 'Koyilandy', 11),
(23, 'Kalpetta', 12),
(24, 'Mananthavady', 12),
(25, 'Thalassery', 13),
(26, 'Payyanur', 13),
(27, 'Kanhangad', 14),
(28, 'Nileshwaram', 14);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `product_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_discription` varchar(500) NOT NULL,
  `product_image` varchar(500) NOT NULL,
  `starting_price` varchar(100) NOT NULL,
  `reverse_price` varchar(100) NOT NULL,
  `status` varchar(100) DEFAULT '0',
  `created_at` varchar(100) NOT NULL,
  `count` int(100) NOT NULL,
  `subcategory_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`product_id`, `seller_id`, `product_name`, `product_discription`, `product_image`, `starting_price`, `reverse_price`, `status`, `created_at`, `count`, `subcategory_id`) VALUES
(1, 2, 'Ford Mustang GT ', 'The 1965 Ford Mustang GT Hardtop is an iconic American muscle car\r\n\r\n', 'jakob-owens-U_2kP7bkFKw-unsplash.jpg', '5000000', '10000000', '1', '2025-09-12', 1, 1),
(2, 2, 'Puja Numismatic Coin', 'Nisara Collectibles - PARSHWANATH East India Company One Anna 1818 Rare Coin ', 'Nisara-Collectibles-PARSHWANATH-East-India-SDL244930996-2-465d9.png', '10000', '30000', '1', '2025-09-12', 1, 17),
(3, 3, 'Aranmula Kannadi AM11308', 'The Aranmula Kannadi AM11308 is a handcrafted metal mirror from Kerala, India, renowned for its unique reflective surface made from a secret alloy.', 'image_fd9d1b29-16dc-4ec3-a2a2-5d436c72d503.webp', '4850', '80000', '1', '2025-09-12 13:24:20', 1, 26),
(4, 3, 'Rudra Veena', 'The Rudra Veen is a traditional Indian string instrument used in classical music, known for its deep, resonant sound and ancient association with spiritual and meditative practices.\r\n', 'rudra-veena.webp', '140,000', '300000', '1', '2025-09-12 13:37:41', 1, 27),
(5, 4, 'Pikachu Illustrator', 'Widely regarded as the rarest Pokémon card in existence', 's-l500.jpg', '250000', '300000', '1', '2025-09-13 19:23:38', 1, 28),
(6, 5, 'Vintage Paris Cityscap', '8 Hand Painted Vintage Paris Cityscape Oil Paintings, Original Parisian Artworks, 20th Century Street Night Scene Wall Art, City of Lights ', 'il_1588xN.7177047090_6uoa.webp', '23000', '40000', '1', '2025-09-15 14:12:20', 1, 10),
(7, 7, 'NeroX BD48', ' Intel Core Ultra 9 285K , NVIDIA RTX 5090 32GB, 128GB RAM DDR5 ,1TB M.2 NVME Gen4 SSD  Custom PC Build', 'shopping.webp', '400000', '600000', '1', '2025-11-17 21:38:46', 1, 29);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller`
--

CREATE TABLE `tbl_seller` (
  `seller_id` int(11) NOT NULL,
  `seller_name` varchar(100) NOT NULL,
  `seller_email` varchar(200) NOT NULL,
  `seller_contact` varchar(100) NOT NULL,
  `seller_aadhaar` varchar(100) NOT NULL,
  `seller_address` varchar(300) NOT NULL,
  `seller_gender` varchar(10) NOT NULL,
  `seller_dob` varchar(100) NOT NULL,
  `place_id` int(100) NOT NULL,
  `seller_photo` varchar(500) NOT NULL,
  `seller_password` varchar(100) NOT NULL,
  `seller_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seller`
--

INSERT INTO `tbl_seller` (`seller_id`, `seller_name`, `seller_email`, `seller_contact`, `seller_aadhaar`, `seller_address`, `seller_gender`, `seller_dob`, `place_id`, `seller_photo`, `seller_password`, `seller_status`) VALUES
(1, 'Anandhu Reji', 'anandhu@gmail.com', '8075841753', '123456789012', 'H valayanchirangara p.o, Airapuram,kerala  ,683556', 'Male', '2005', 13, 'user_68c2bbf183bcf7.34210712.jpg', 'Anandhu@123', 1),
(2, 'Mohammad Nihad', 'nihad@gmail.com', '9876543210', '567812349012', 'MRC H, Kalliassery ,kannur', 'Male', '1999', 25, 'user_68c2bdcabbf9f0.04562767.jpeg', 'Thoppi@123', 1),
(3, 'Seethal p', 'seethal@gmail.com', '7736907195', '345678901234', 'Peppathy (H),Varappetty P.O, Varappetty', 'Female', '2004', 11, 'user_68c2c1fdb008c6.93733005.jpg', 'Seethal@123', 1),
(4, 'Renjith rs', 'renjirenjith750@gmail.com', '9522793325', '123456789142', 'mundakal h varkala ,kerala', 'Male', '2004', 1, 'user_68c5756f909547.38187438.jpg', 'Renjithrs@124', 1),
(5, 'Vishnupriya Vijesh', 'vishnupriyavijeshh@gmail.com', '9061172598', '838600002344', 'Kunnappilly h ,kottappady po,kerala', 'Female', '2003', 14, 'user_68c7d0036948c3.78071550.jpg', 'Vishnu@123', 1),
(7, 'Sayip op', 'sayip@gmail.com', '9061172598', '223245446789', 'Povathingal H Guruvayur thrissur', 'Male', '2000', 15, 'user_691b466203f611.29552619.jpg', 'Sayip@123', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL,
  `subcategory_name` varchar(100) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `subcategory_name`, `category_id`) VALUES
(1, 'Cars', 1),
(2, 'Motorcycles', 1),
(3, 'Trucks', 1),
(4, 'Necklaces', 2),
(5, 'Rings', 2),
(6, 'Crown', 2),
(7, 'Wall Clocks', 3),
(8, 'Pocket Watches', 3),
(9, 'Watches', 3),
(10, 'Oil Paintings', 4),
(11, 'Watercolors', 4),
(12, 'Portraits', 4),
(13, 'Wood Carvings', 5),
(14, 'Figurines', 5),
(15, 'Pianos', 6),
(16, 'Gramophones', 6),
(17, 'Ritual Objects', 7),
(18, 'Pottery', 7),
(19, 'Old Books', 8),
(20, 'Diaries', 8),
(21, 'Swords', 9),
(22, 'Firearms', 9),
(23, 'Armor', 9),
(24, 'Telescopes', 10),
(25, 'Compasses', 10),
(26, 'Cultural', 7),
(27, 'Veena', 6),
(28, 'Cards', 12),
(29, 'Computers or Laptops', 13);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_type`
--

CREATE TABLE `tbl_type` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_type`
--

INSERT INTO `tbl_type` (`type_id`, `type_name`) VALUES
(2, 'fire'),
(5, 'water '),
(6, 'icecream'),
(8, 'thunder');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_contact` varchar(100) NOT NULL,
  `user_address` varchar(300) NOT NULL,
  `user_gender` varchar(100) NOT NULL,
  `user_dob` varchar(100) NOT NULL,
  `place_id` int(11) NOT NULL,
  `user_photo` varchar(500) NOT NULL,
  `user_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_address`, `user_gender`, `user_dob`, `place_id`, `user_photo`, `user_password`) VALUES
(1, 'Sreejith Sreenivasan', 'Sreejith@gmail.com', '7025359010', 'chembakasseriyil h ponjassery po thandekkad', 'Male', '2000-07-20', 13, 'IMG-20211219-WA0002.jpg', 'Sreejith@123'),
(2, 'Aparna Suresh', 'aparna3410@gmail.com', '7902829246', 'malikayal h guruyaur,kerala', 'Female', '2004-11-18', 15, 'aparna.jpg', 'Aparna@123'),
(3, 'Jifin pj', 'jifin@gmail.com', '8111872779', 'onnammayil ,perumbavoor,kerala', 'Male', '2005-05-05', 13, 'WhatsApp Image 2025-09-13 at 18.57.13_aaadc45b.jpg', 'Jifin@123'),
(4, 'Eldhose viju', 'eldhose@gmail.com', '7034248452', 'madathummali h paravur,kerala', 'Male', '2005-01-01', 3, 'photo_2025-02-03_11-37-46.jpg', 'Eldhose@123'),
(5, 'Amritha suku', 'amirthasuku3@gmail.com', '9048057934', 'Anikattukudy h ,cheruvatoor ,kothamangalam', 'Female', '2005-01-04', 13, 'WhatsApp Image 2025-09-16 at 13.43.36_af7aa61b.jpg', 'Suku@123'),
(7, 'Dilin Dinesan', 'dilindinesanu@gmail.com', '7894630281', 'Parunthvittil Eranakulam Kochi', 'Male', '1999-05-01', 14, 'images.jpg', 'Eagle@123'),
(8, 'Arjun', 'arjun@gmail.com', '7894630281', 'chemmanur,Ernakulam', 'Male', '2004-12-14', 13, 'MESSI.jpg', 'Arjun@123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_adminreg`
--
ALTER TABLE `tbl_adminreg`
  ADD PRIMARY KEY (`Admin_id`);

--
-- Indexes for table `tbl_auction`
--
ALTER TABLE `tbl_auction`
  ADD PRIMARY KEY (`auction_id`);

--
-- Indexes for table `tbl_auctioneer`
--
ALTER TABLE `tbl_auctioneer`
  ADD PRIMARY KEY (`organisation_id`);

--
-- Indexes for table `tbl_bid`
--
ALTER TABLE `tbl_bid`
  ADD PRIMARY KEY (`bid_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tbl_seller`
--
ALTER TABLE `tbl_seller`
  ADD PRIMARY KEY (`seller_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_type`
--
ALTER TABLE `tbl_type`
  ADD PRIMARY KEY (`type_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_adminreg`
--
ALTER TABLE `tbl_adminreg`
  MODIFY `Admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_auction`
--
ALTER TABLE `tbl_auction`
  MODIFY `auction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_auctioneer`
--
ALTER TABLE `tbl_auctioneer`
  MODIFY `organisation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_bid`
--
ALTER TABLE `tbl_bid`
  MODIFY `bid_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_seller`
--
ALTER TABLE `tbl_seller`
  MODIFY `seller_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_type`
--
ALTER TABLE `tbl_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
