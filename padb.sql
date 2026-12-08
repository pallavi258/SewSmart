-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2025 at 06:42 PM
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
-- Database: `padb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`) VALUES
(0, 'admin@example.com', '$2y$10$D6Zcq2FVWvtF/qbu2RSVoua.mV52gvVNA6L9fv7vOsIxNSlBWVLH6');

-- --------------------------------------------------------

--
-- Table structure for table `assigned`
--

CREATE TABLE `assigned` (
  `aid` int(200) NOT NULL,
  `tailor_id` varchar(200) NOT NULL,
  `order_id` varchar(200) NOT NULL,
  `design_id` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `tname` varchar(200) NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `alert` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assigned`
--

INSERT INTO `assigned` (`aid`, `tailor_id`, `order_id`, `design_id`, `email`, `tname`, `status`, `alert`) VALUES
(18, '11 ', '76', 'BL-1023', 'navita@gmail.com', 'Deepa Tailor', 'Completed', ''),
(19, '11 ', '75', 'BL-1023', 'navita@gmail.com', 'Deepa Tailor', 'Completed', ''),
(20, '11 ', '74', 'BL-3055', 'navita@gmail.com', 'Deepa Tailor', 'Completed', ''),
(22, '11 ', '78', ' SK-2045', 'pooja123@gmail.com', 'Deepa Tailor', 'Completed', ''),
(23, '11 ', '73', 'BL-3051', 'pooja123@gmail.com', 'Deepa Tailor', 'Completed', ''),
(24, '11 ', '79', 'FLB-5118', 'pooja123@gmail.com', 'Deepa Tailor', 'Completed', ''),
(25, '8 ', '81', 'BL-3051', 'pooja123@gmail.com', 'Anita Tailor', 'Pending', ''),
(26, '11 ', '70', 'BL-1023', 'navita@gmail.com', 'Deepa Tailor', 'Completed', ''),
(27, '8 ', '71', 'FLB-5118', 'shreya@gmail.com', 'Anita Tailor', 'Pending', ''),
(28, '7 ', '72', 'RS-3087', 'alisha@gmail.com', 'Pooja Tailor', 'Pending', ''),
(29, '11 ', '77', 'RS-3087', 'pooja123@gmail.com', 'Deepa Tailor', 'Pending', ''),
(30, '8 ', '85', 'BL-2048', 'pooja123@gmail.com', 'Anita Tailor', 'Pending', ''),
(31, '12 ', '86', ' SK-2045', 'tanuja@gmail.com', 'Pavitra Tailor', 'Completed', ''),
(32, '8 ', '87', 'GN-7204', 'preeti@gmail.com', 'Anita Tailor', 'Completed', ''),
(33, '11 ', '82', 'BL-3051', 'pooja123@gmail.com', 'Deepa Tailor', 'Pending', '');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `cust_id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone_no` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`cust_id`, `email`, `name`, `address`, `phone_no`, `password`, `created_at`) VALUES
(4, 'res@gmail.com', 'reshma', 'karwar', '9904681253', '$2y$10$tdQZU2Q4uhgO.MGoE3jQY.Tnd3er4dOEwz5vprMBYZQ8G080b7Lda', '2025-06-19 11:36:38'),
(39, 'alisha@gmail.com', 'Alisha', 'Kumta', '9521643258', '$2y$10$7qdHoq//DyXd4V4z0L9PY.jZKR2TsWL9mNgTUGO5b5aof1tGArdpu', '2025-06-21 16:37:20'),
(40, 'pooja123@gmail.com', 'Pooja', 'Kumta', '9452361758', '$2y$10$vqcL0yIMbWcP2S3kyUmeSuci0J/DbmgPw6LfeGfaBtxCOstQMWuMi', '2025-06-21 17:23:29'),
(41, 'tanuja@gmail.com', 'Tanuja', 'Siddhapor', '9456325845', '$2y$10$Ayda68mIaUOJHnGh6emoIu/ETziXDnrPE6UJgmBVFo13.siBXd8WC', '2025-06-22 17:10:49'),
(42, 'preeti@gmail.com', 'Preeti', 'Ankola , Karwar', '9568452136', '$2y$10$ZymJp2a8cyYAsqny1hlBt.XSNO2mgCNGQ7JiNIkU6k7fPPI4ULnqm', '2025-06-22 19:32:30');

-- --------------------------------------------------------

--
-- Table structure for table `designs`
--

CREATE TABLE `designs` (
  `id` int(11) NOT NULL,
  `design_id` varchar(50) NOT NULL,
  `design_type` varchar(100) DEFAULT NULL,
  `fabric` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` int(200) NOT NULL,
  `design_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `designs`
--

INSERT INTO `designs` (`id`, `design_id`, `design_type`, `fabric`, `color`, `description`, `price`, `design_image`, `created_at`) VALUES
(1, 'BL-1023', 'Blouse', 'Pure Silk', 'Emerald Green with Magenta Piping', 'A stylish silk blouse featuring a boat neck with delicate hand embroidery on the sleeves and neckline with piping.', 450, 'uploads/1750240289_ff5b9c1a-0078-4571-8849-14c614bd22ea.jpg', '2025-06-18 09:51:29'),
(2, 'FLB-5118', 'Full Lehenga with Blouse', 'Velvet with Embroidered Borders', 'Midnight Blue', 'An elegant full-length velvet lehenga in deep midnight blue, designed with traditional embroidered borders . ', 850, 'uploads/1750240537_Gorgeous Rust Lehenga Choli With Dupatta Indian….jpg', '2025-06-18 09:55:37'),
(3, 'GN-7204', 'Evening/Party Gown', 'Georgette', 'Silver Embroidery with Mirror Work', 'A floor-length georgette gown in soft mauve pink, designed with a flared silhouette and elegant sequin-embroidered bodice.', 600, 'uploads/1750240893_64b389cc-c3ed-4b9c-bc40-3a5a30b69817.jpg', '2025-06-18 10:01:33'),
(4, ' SK-2045', 'Salwar Kameez', ' Georgette ', 'Bottle Green & Maroon', 'An elegant georgette salwar kameez set featuring a straight-cut kurta with intricate thread and mirror work on the yoke and sleeves.', 850, 'uploads/1750308691_f5b52487-d52d-479c-9d2e-f2dd1cdd2be2.jpg', '2025-06-19 04:51:31'),
(5, 'RS-3087', 'Ready-to-Wear Saree', ' Lycra blend', 'Emerald Green with Gold Accents', 'A contemporary ready-to-wear saree crafted in soft lycra blend fabric, designed with pre-stitched pleats for effortless draping.', 1150, 'uploads/1750308825_Saree With Belt Stitched Blouse Stitched Ready to….jpg', '2025-06-19 04:53:45'),
(21, 'BL-2048', 'Blouse', ' Raw Silk with soft cotton lining', 'Midnight Blue with Silver Threadwork', 'A chic and contemporary raw silk blouse featuring a deep V-neckline with intricate zari and bead embroidery along the neckline and sleeves.', 520, 'uploads/1750506042_08371361-204b-4c96-8b64-a6be373bb2ba.jpeg', '2025-06-21 11:40:42'),
(22, 'BL-3051', 'Lotus Neck Blouse', 'Silk with soft cotton lining', 'Rose Pink with Gold Lotus Embroidery', 'A graceful lotus neck blouse design crafted in art silk, showcasing a uniquely shaped neckline inspired by lotus petals. ', 680, 'uploads/1750506253_Beautiful lotus design crafted on the back of the….jpeg', '2025-06-21 11:44:13');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `f_id` int(100) NOT NULL,
  `Name` varchar(200) NOT NULL,
  `Email` varchar(200) NOT NULL,
  `Feedback` varchar(200) NOT NULL,
  `Date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`f_id`, `Name`, `Email`, `Feedback`, `Date`) VALUES
(58, 'Roopa', 'roopa@gmail.com', 'Excellent work good experience', '2025-06-20'),
(59, 'tanu', 'tanu12@gmail.com', 'The blouse fits perfectly and the stitching is neat. It looks exactly like the pictures. Very happy with the purchase.', '2025-06-21'),
(60, 'sanjana', 'sanjana@gmail.com', 'Affordable and looks high-end. The quality exceeded my expectations for the price.', '2025-06-21'),
(61, 'Ankita', 'ankita@gmail.com', 'I’ve been using the platform and really love the concept! I find it very helpful for organizing my sewings and exploring new patterns.', '2025-06-22');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(100) NOT NULL,
  `chest` float NOT NULL,
  `waist` float NOT NULL,
  `length` float NOT NULL,
  `sleeve_length` float NOT NULL,
  `quantity` int(11) NOT NULL,
  `order_date` date NOT NULL,
  `design_id` varchar(100) NOT NULL,
  `design_image` varchar(300) NOT NULL,
  `email` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `order_status` enum('Pending','Accepted','Declined','Assigned') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `chest`, `waist`, `length`, `sleeve_length`, `quantity`, `order_date`, `design_id`, `design_image`, `email`, `status`, `order_status`) VALUES
(70, 23, 27, 16, 4, 1, '2025-07-04', 'BL-1023', 'uploads/1750240289_ff5b9c1a-0078-4571-8849-14c614bd22ea.jpg', 'navita@gmail.com', '', ''),
(71, 26, 28, 15, 5, 1, '2025-07-12', 'FLB-5118', 'uploads/1750240537_Gorgeous Rust Lehenga Choli With Dupatta Indian….jpg', 'shreya@gmail.com', '', ''),
(72, 23, 28, 15, 34, 1, '2025-06-10', 'RS-3087', 'uploads/1750308825_Saree With Belt Stitched Blouse Stitched Ready to….jpg', 'alisha@gmail.com', '', ''),
(73, 23, 30, 13, 7, 1, '2025-07-11', 'BL-3051', 'uploads/1750506253_Beautiful lotus design crafted on the back of the….jpeg', 'pooja123@gmail.com', '', ''),
(75, 23, 23, 23, 23, 1, '2025-07-11', 'BL-1023', 'uploads/1750240289_ff5b9c1a-0078-4571-8849-14c614bd22ea.jpg', 'navita@gmail.com', '1', ''),
(79, 34, 23, 34, 23, 2, '4556-05-04', 'FLB-5118', 'uploads/1750240537_Gorgeous Rust Lehenga Choli With Dupatta Indian….jpg', 'pooja123@gmail.com', '', ''),
(82, 23, 28, 13, 6, 1, '2025-07-10', 'BL-3051', 'uploads/1750506253_Beautiful lotus design crafted on the back of the….jpeg', 'pooja123@gmail.com', '', ''),
(83, 23, 29, 15, 4, 1, '2025-07-12', 'BL-3051', 'uploads/1750506253_Beautiful lotus design crafted on the back of the….jpeg', 'pooja123@gmail.com', '', ''),
(84, 28, 31, 15, 7, 1, '2025-07-11', 'GN-7204', 'uploads/1750240893_64b389cc-c3ed-4b9c-bc40-3a5a30b69817.jpg', 'pooja123@gmail.com', '', ''),
(85, 23, 34, 34, 34, 3, '2025-07-12', 'BL-2048', 'uploads/1750506042_08371361-204b-4c96-8b64-a6be373bb2ba.jpeg', 'pooja123@gmail.com', '', ''),
(86, 23, 32, 14, 6, 1, '2025-06-22', ' SK-2045', 'uploads/1750308691_f5b52487-d52d-479c-9d2e-f2dd1cdd2be2.jpg', 'tanuja@gmail.com', '', ''),
(87, 28, 30, 32, 4, 1, '2025-06-18', 'GN-7204', 'uploads/1750240893_64b389cc-c3ed-4b9c-bc40-3a5a30b69817.jpg', 'preeti@gmail.com', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tailor`
--

CREATE TABLE `tailor` (
  `tailor_id` int(11) NOT NULL,
  `cust_id` int(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tname` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone_no` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `order_id` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tailor`
--

INSERT INTO `tailor` (`tailor_id`, `cust_id`, `email`, `tname`, `address`, `phone_no`, `password`, `created_at`, `order_id`) VALUES
(7, NULL, 'pooja@gmail.com', 'Pooja Tailor', 'Karwar', '9658741236', '$2y$10$/KjyWontfggo0W9tcYQ64e9sIXZVLqg7ozqOWhCf5oT4K.I5fum0C', '2025-06-19 16:40:21', ''),
(8, NULL, 'anita@gmail.com', 'Anita Tailor', 'Ankola', '9412856325', '$2y$10$YNS6vqrbqj.fEiLgA11IdOL7FTl/dr5n.i1fFt3mCLGWQ7NT0mrwi', '2025-06-19 16:41:11', ''),
(11, NULL, 'deepa@gmail.com', 'Deepa Tailor', 'karwar', '9563251458', '$2y$10$1QxVyy7n3UNbsKN1cDG5HuoWX1cZfeU7ifmZ6ipjtwJ7/UYN1lBiy', '2025-06-21 18:53:50', ''),
(12, NULL, 'pavitra@gmail.com', 'Pavitra Tailor', 'Kodibag , Karwar', '9465214568', '$2y$10$Qx1gFY2L/HgAI9VTkN1/b.CAZH/6TAxzxrUN88LUvFHMjxQxE/BTW', '2025-06-22 17:09:13', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assigned`
--
ALTER TABLE `assigned`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`cust_id`);

--
-- Indexes for table `designs`
--
ALTER TABLE `designs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_design_id` (`design_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`f_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `tailor`
--
ALTER TABLE `tailor`
  ADD PRIMARY KEY (`tailor_id`),
  ADD KEY `cust_id` (`cust_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assigned`
--
ALTER TABLE `assigned`
  MODIFY `aid` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `cust_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `designs`
--
ALTER TABLE `designs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `f_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `tailor`
--
ALTER TABLE `tailor`
  MODIFY `tailor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tailor`
--
ALTER TABLE `tailor`
  ADD CONSTRAINT `tailor_ibfk_1` FOREIGN KEY (`cust_id`) REFERENCES `customer` (`cust_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
