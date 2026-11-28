-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2026 at 05:28 PM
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
-- Database: `vending_machine`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productID` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,3) NOT NULL,
  `quantityAvailable` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productID`, `name`, `price`, `quantityAvailable`) VALUES
(1, 'Cola', 2.500, 108),
(2, 'Pepsi', 6.885, 150),
(3, 'Water', 0.600, 40),
(4, 'Sprite', 2.500, 10),
(7, 'Milo', 1.300, 38),
(8, 'Coffee', 3.000, 45),
(11, 'Protein', 1.300, 40),
(12, 'Tissue', 0.800, 10);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transactionID` int(11) NOT NULL,
  `productID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `purchasePrice` decimal(10,3) NOT NULL,
  `totalAmount` decimal(10,3) NOT NULL,
  `purchaseTime` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transactionID`, `productID`, `userID`, `quantity`, `purchasePrice`, `totalAmount`, `purchaseTime`) VALUES
(1, 1, 1, 2, 3.990, 7.980, '2026-11-28 11:06:29'),
(2, 1, 2, 4, 3.990, 15.960, '2026-11-28 11:36:39'),
(3, 1, 2, 1, 3.990, 3.990, '2026-11-28 11:36:56'),
(4, 1, 2, 1, 3.990, 3.990, '2026-11-28 11:36:59'),
(5, 1, 1, 2, 3.990, 7.980, '2026-11-28 12:16:07'),
(6, 1, 1, 1, 3.990, 3.990, '2026-11-28 12:42:41'),
(7, 4, 1, 10, 2.500, 25.000, '2026-11-28 12:42:58'),
(8, 1, 1, 1, 2.500, 2.500, '2026-11-28 13:44:50'),
(9, 7, 1, 7, 1.300, 9.100, '2026-11-28 13:56:02'),
(10, 3, 1, 10, 1.200, 12.000, '2026-11-28 13:56:15'),
(11, 1, 2, 11, 2.500, 27.500, '2026-11-28 13:57:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `passcode` varchar(255) NOT NULL,
  `role` enum('Admin','User') NOT NULL DEFAULT 'User'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `name`, `email`, `passcode`, `role`) VALUES
(1, 'Admin User', 'admin@vending.com', '$2y$10$nxWvdzzaVrEs9u0t/yQtZeSeX9ePXAlWkfj9APYls8qtyfvHooqbG', 'Admin'),
(2, 'Regular User', 'user@vending.com', '$2y$10$KC71zHd/UPfG8wwAtKjY0.rqNzqnr1JcbhS5cDg4lhoQp6Nx5GkVe', 'User');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productID`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transactionID`),
  ADD KEY `productID` (`productID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transactionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`productID`) REFERENCES `products` (`productID`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
