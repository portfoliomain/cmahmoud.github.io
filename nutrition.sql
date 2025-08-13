-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: :3307
-- Generation Time: Oct 29, 2024 at 06:41 PM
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
-- Database: `nutrition`
--

-- --------------------------------------------------------

--
-- Table structure for table `auto_plan`
--

CREATE TABLE `auto_plan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `weight` decimal(5,2) NOT NULL,
  `height` decimal(5,2) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `activity_level` enum('sedentary','lightly_active','moderately_active','very_active','extra_active') NOT NULL,
  `daily_calories` decimal(8,2) NOT NULL,
  `protein` decimal(8,2) NOT NULL,
  `fats` decimal(8,2) NOT NULL,
  `carbs` decimal(8,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meal_plans`
--

CREATE TABLE `meal_plans` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `items` longtext DEFAULT NULL,
  `image_url` text DEFAULT NULL,
  `receiver_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_plans`
--

INSERT INTO `meal_plans` (`id`, `name`, `user_id`, `plan_data`, `created_at`, `items`, `image_url`, `receiver_id`) VALUES
(1, 'test', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"1\",\"time\":\"Pre-workout\"}}}', '2024-10-15 14:26:45', NULL, NULL, NULL),
(2, 'test', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"1\",\"time\":\"Pre-workout\"}}}', '2024-10-15 14:27:43', NULL, NULL, NULL),
(3, 'fv', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 14:41:48', NULL, NULL, NULL),
(4, 'd', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"2\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 15:01:57', NULL, NULL, NULL),
(5, 'cc', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 15:13:27', NULL, NULL, NULL),
(6, 'cc', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"1\",\"time\":\"Pre-workout\"}}}', '2024-10-15 15:15:43', NULL, NULL, NULL),
(9, 'cccc', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"4\",\"time\":\"Pre-breakfast\"},\"Broccoli\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Carrot\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Spinach\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Bell_Pepper\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Fruits\":{\"Apple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Banana\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Orange\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Strawberry\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Pineapple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Proteins\":{\"Chicken_Breast\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Tofu\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Beef\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Salmon\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Eggs\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Grains\":{\"Brown_Rice\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Quinoa\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Oats\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Whole_Wheat_Bread\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Dairy\":{\"Greek_Yogurt\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Milk\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cheese\":{\"day\":\"4\",\"time\":\"Pre-breakfast\"},\"Butter\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cottage_Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 16:32:11', NULL, NULL, NULL),
(10, 'new', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Broccoli\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Carrot\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Spinach\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Kale\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Fruits\":{\"Apple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Banana\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Orange\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Strawberry\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Grapes\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Proteins\":{\"Chicken_Breast\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Salmon\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Tofu\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Eggs\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Lentils\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Grains\":{\"Brown_Rice\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Quinoa\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Oats\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Whole_Wheat_Bread\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Barley\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 16:43:42', NULL, NULL, NULL),
(11, 'neww', 1, '{\"Vegetables\":{\"Carrot\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Spinach\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Kale\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Fruits\":{\"Apple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Banana\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Orange\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Strawberry\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Grapes\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Proteins\":{\"Chicken_Breast\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Salmon\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Tofu\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Eggs\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Lentils\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Grains\":{\"Brown_Rice\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Quinoa\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Oats\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Whole_Wheat_Bread\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Barley\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 16:48:20', NULL, NULL, NULL),
(12, 'ىث', 1, '{\"Vegetables\":{\"Carrot\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Spinach\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Kale\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Fruits\":{\"Apple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Banana\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Orange\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Strawberry\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Grapes\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Proteins\":{\"Chicken_Breast\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Salmon\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Tofu\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Eggs\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Lentils\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Grains\":{\"Brown_Rice\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Quinoa\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Oats\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Whole_Wheat_Bread\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Barley\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 16:58:24', NULL, NULL, NULL),
(13, 'فف', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"3\",\"time\":\"Pre-breakfast\"},\"Broccoli\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Carrot\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Spinach\":{\"day\":\"4\",\"time\":\"Pre-breakfast\"},\"Bell_Pepper\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Fruits\":{\"Apple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Banana\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Orange\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Strawberry\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Pineapple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Proteins\":{\"Chicken_Breast\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Tofu\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Beef\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Salmon\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Eggs\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Grains\":{\"Brown_Rice\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Quinoa\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Oats\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Whole_Wheat_Bread\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Dairy\":{\"Greek_Yogurt\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Milk\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Butter\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cottage_Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 17:28:07', NULL, NULL, NULL),
(14, 'd', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Broccoli\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Carrot\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Spinach\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Bell_Pepper\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Fruits\":{\"Apple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Banana\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Orange\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Strawberry\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Pineapple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Proteins\":{\"Chicken_Breast\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Tofu\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Beef\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Salmon\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Eggs\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Grains\":{\"Brown_Rice\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Quinoa\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Oats\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Whole_Wheat_Bread\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Dairy\":{\"Greek_Yogurt\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Milk\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Butter\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cottage_Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 17:55:36', NULL, NULL, NULL),
(15, 'deq', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"3\",\"time\":\"Pre-workout\"},\"Broccoli\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Carrot\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Spinach\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Bell_Pepper\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Fruits\":{\"Apple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Banana\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Orange\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Strawberry\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Pineapple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Proteins\":{\"Chicken_Breast\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Tofu\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Beef\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Salmon\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Eggs\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Grains\":{\"Brown_Rice\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Quinoa\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Oats\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Whole_Wheat_Bread\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Dairy\":{\"Greek_Yogurt\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Milk\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Butter\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cottage_Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 18:15:10', NULL, NULL, NULL),
(16, 'd', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Broccoli\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Carrot\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Spinach\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Bell_Pepper\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Fruits\":{\"Apple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Banana\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Orange\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Strawberry\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Pineapple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Proteins\":{\"Chicken_Breast\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Tofu\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Beef\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Salmon\":{\"day\":\"6\",\"time\":\"Pre-workout\"},\"Eggs\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Grains\":{\"Brown_Rice\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Quinoa\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Oats\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Whole_Wheat_Bread\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Dairy\":{\"Greek_Yogurt\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Milk\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Butter\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cottage_Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 20:08:28', NULL, NULL, NULL),
(17, 'ddddd', 1, '{\"Vegetables\":{\"Artichoke\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Broccoli\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Carrot\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Spinach\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Bell_Pepper\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Fruits\":{\"Apple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Banana\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Orange\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Strawberry\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Pineapple\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Proteins\":{\"Chicken_Breast\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Tofu\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Beef\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Salmon\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Eggs\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Grains\":{\"Brown_Rice\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Quinoa\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Oats\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Whole_Wheat_Bread\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}},\"Dairy\":{\"Greek_Yogurt\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Milk\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"},\"Cheese\":{\"day\":\"6\",\"time\":\"Pre-breakfast\"},\"Butter\":{\"day\":\"1\",\"time\":\"Pre-workout\"},\"Cottage_Cheese\":{\"day\":\"1\",\"time\":\"Pre-breakfast\"}}}', '2024-10-15 20:09:45', NULL, NULL, NULL),
(18, 'ttttttt', 1, '\"[{\"name\":\"Artichoke\",\"day\":\"Day 4\",\"time\":\"Pre-breakfast\"}]\"', '2024-10-15 20:23:21', NULL, NULL, NULL),
(19, 'ف', 1, '\"[{\"name\":\"Artichoke\",\"day\":\"Day 3\",\"time\":\"Pre-workout\"}]\"', '2024-10-17 09:12:14', NULL, NULL, NULL),
(20, 'tttttt', 1, '\"[{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\"},{\"name\":\"Broccoli\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\"},{\"name\":\"Carrot\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\"}]\"', '2024-10-17 09:49:45', NULL, NULL, NULL),
(21, 'tttttttr', 1, '\"[{\"name\":\"Artichoke\",\"day\":\"Day 2\",\"time\":\"Pre-workout\"},{\"name\":\"Broccoli\",\"day\":\"Day 4\",\"time\":\"Pre-breakfast\"},{\"name\":\"Carrot\",\"day\":\"Day 5\",\"time\":\"Pre-breakfast\"}]\"', '2024-10-17 09:50:41', NULL, NULL, NULL),
(22, 'test-style', 1, '[]', '2024-10-18 17:56:43', NULL, NULL, NULL),
(23, 'test-stylee', 1, '[]', '2024-10-18 17:58:03', NULL, NULL, NULL),
(24, 'fdsf', 1, '[]', '2024-10-18 17:58:38', NULL, NULL, NULL),
(25, 'dsa', 1, '[]', '2024-10-18 17:59:04', NULL, NULL, NULL),
(26, 'nnn', 1, '[]', '2024-10-18 18:18:14', NULL, NULL, NULL),
(27, 'dsa', 1, '[]', '2024-10-18 18:20:17', NULL, NULL, NULL),
(28, 'uuuuu', 1, '[]', '2024-10-18 18:20:56', NULL, NULL, NULL),
(29, 'df', 1, '[]', '2024-10-18 18:22:22', NULL, NULL, NULL),
(30, 'sdwwwww', 1, '[]', '2024-10-18 18:23:41', NULL, NULL, NULL),
(31, 'dddddddd', 1, '[]', '2024-10-18 18:25:35', NULL, NULL, NULL),
(32, 'dff', 1, '\"[\"Cream\",\"Butter\"]\"', '2024-10-18 18:32:35', NULL, NULL, NULL),
(33, 'dff', 1, '\"[\"Yogurt\",\"Cheese\",\"Milk\"]\"', '2024-10-18 18:33:28', NULL, NULL, NULL),
(34, 'rrrrrrrrr', 1, '\"[{\"name\":\"Cream\",\"day\":\"Day 1\",\"time\":\"Pre-workout\"},{\"name\":\"Cheese\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\"}]\"', '2024-10-18 18:36:49', NULL, NULL, NULL),
(35, 'plan', 1, '\"[{\"name\":\"Lettuce\",\"day\":\"Day 1\",\"time\":\"Pre-workout\"}]\"', '2024-10-19 10:20:16', NULL, NULL, NULL),
(36, 'Cream', 1, 'Day 1 - Pre-breakfast', '2024-10-19 10:35:34', NULL, 'http://localhost:81/nutsis/images/cream.jpg', NULL),
(37, 'Cream', 1, '{\"day\":\"Day 2\",\"time\":\"Pre-workout\"}', '2024-10-19 10:46:57', NULL, 'http://localhost:81/nutsis/images/cream.jpg', NULL),
(38, 'Butter', 1, '{\"day\":\"Day 1\",\"time\":\"Post-workout\"}', '2024-10-19 10:47:49', NULL, 'http://localhost:81/nutsis/images/Butter.jpg', NULL),
(39, 'Yogurt', 1, '{\"day\":\"Day 3\",\"time\":\"Pre-workout\"}', '2024-10-19 10:47:49', NULL, 'http://localhost:81/nutsis/images/Yogurt.jpg', NULL),
(40, 'Cream', 1, '{\"day\":\"Day 2\",\"time\":\"Pre-workout\"}', '2024-10-19 10:47:49', NULL, 'http://localhost:81/nutsis/images/cream.jpg', NULL),
(42, 'f', 1, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\"}]', '2024-10-20 12:31:07', NULL, NULL, NULL),
(43, 'ffwq', 1, '[{\"name\":\"Arugula\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\"},{\"name\":\"Artichokeeqeee\",\"day\":\"Day 12\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\"}]', '2024-10-20 17:57:12', NULL, NULL, NULL),
(44, 'e', 1, '[{\"name\":\"Arugula\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\"},{\"name\":\"Asparaguseeeeeeeeeeeeee\",\"day\":\"Day 1e\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1591726177513-478b79b1e8b8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YXNwYXJhZ3VzJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\"}]', '2024-10-20 19:31:01', NULL, NULL, NULL),
(45, 'final', 1, '[{\"name\":\"Bell Pepper\",\"day\":\"Day 2\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1572721794563-b799a41226ac?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YmVsbCUyMHBlcHBlciUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\"},{\"name\":\"Beetroot\",\"day\":\"Day 1\",\"time\":\"Pre-workoutt\",\"image_url\":\"https://images.unsplash.com/photo-1587486912758-4367d2015d6c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YmVldHJvb3QlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D\"}]', '2024-10-21 07:24:41', NULL, NULL, NULL),
(46, 'finall', 1, '[{\"name\":\"Chardu062855333333\",\"day\":\"Day 3\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1519995672084-d21490e86ba6?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8Y2hhcmQlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D\"}]', '2024-10-21 07:43:59', NULL, NULL, '6'),
(48, 'cx', 1, '[{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\"}]', '2024-10-23 11:27:55', NULL, NULL, '3'),
(49, 'ddsf', 1, '[{\"name\":\"Cream\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://localhost:81/nutsis/images/cream.jpg\"}]', '2024-10-25 13:07:12', NULL, NULL, NULL),
(50, 'sad', 1, '[{\"name\":\"Cashe\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://localhost:81/nutsis/images/cashews.jpg\"}]', '2024-10-25 16:17:26', NULL, NULL, '7'),
(51, 'dq', 1, '[]', '2024-10-26 08:21:25', NULL, NULL, NULL),
(52, 'asd', 1, '[{\"name\":\"Hazelnuts\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://localhost:81/nutsis/images/hazelnuts.jpg\"}]', '2024-10-27 09:46:42', NULL, NULL, '7'),
(53, 'sadsada', 1, '[{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\"}]', '2024-10-27 09:49:12', NULL, NULL, NULL),
(54, 'finale', 1, '[{\"name\":\"Cream\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://localhost:81/nutsis/images/cream.jpg\"},{\"name\":\"Beef (lean cuts)\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1695683948382-868cd8d516fe?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fGJlZWYlMjAobGVhbiUyMGN1dHMpJTIwcHJvdGVpbnxlbnwwfHwwfHx8Mg%3D%3D\"}]', '2024-10-27 19:26:22', NULL, NULL, NULL),
(55, 'finale', 1, '[{\"name\":\"Egg Whites\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1713176679386-fc0ad35e56f8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fGVnZ3MlMjBwcm90ZWlufGVufDB8fDB8fHwy\"},{\"name\":\"Shrimp\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1578069744397-2f3942a02a7b?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fHNocmltcCUyMHByb3RlaW58ZW58MHx8MHx8fDI%3D\"}]', '2024-10-27 19:28:18', NULL, NULL, NULL),
(56, 'ca', 1, '[{\"name\":\"BroPeanut Butterccoli\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1624684244440-1130c3b65783?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8cGVhbnV0JTIwYnV0dGVyfGVufDB8fDB8fHwy\"}]', '2024-10-27 19:44:45', NULL, NULL, NULL),
(57, 'sad', 1, '[{\"name\":\"Arugula - u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 19:46:05', NULL, NULL, NULL),
(58, 'c', 1, '[{\"name\":\"Arugulad\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 19:48:40', NULL, NULL, NULL),
(59, 'sad', 1, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://cdn.mafrservices.com/sys-master-root/h48/hc2/35139577151518/32613_main.jpg?im=Resize=400\"},{\"name\":\"Arugula - u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 19:54:15', NULL, NULL, NULL),
(60, 'sada', 1, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://cdn.mafrservices.com/sys-master-root/h48/hc2/35139577151518/32613_main.jpg?im=Resize=400\"},{\"name\":\"Arugula - u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"},{\"name\":\"Guava\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1689996647099-a7a0b67fd2f6?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8Z3VhdmElMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D\"}]', '2024-10-27 19:57:18', NULL, NULL, NULL),
(61, 'ad', 1, '[{\"name\":\"Arugula - u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 20:05:17', NULL, NULL, NULL),
(62, 'd', 1, '[{\"name\":\"Arugula - u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 20:06:41', NULL, NULL, NULL),
(63, 'sd', 1, '[{\"name\":\"Arugula - u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 20:10:24', NULL, NULL, NULL),
(64, 'dassd', 1, '[{\"name\":\"u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 20:11:08', NULL, NULL, NULL),
(65, 'a', 1, '[{\"name\":\"Arugula - u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 20:11:48', NULL, NULL, '2'),
(66, 'sad', 1, '[{\"name\":\"\",\"day\":\"Day 3\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 20:14:26', NULL, NULL, NULL),
(67, 'sad', 1, '[{\"name\":\"Arugula - u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 20:16:22', NULL, NULL, NULL),
(68, 'd', 1, '[{\"name\":\"Arugula - u0627u0644u062cu0631u062cu064au0631\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"}]', '2024-10-27 20:18:43', NULL, NULL, NULL),
(69, 'sad', 1, '[{\"name\":\"Arugula\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"http://www.oboormarket.org.eg/item_picture/33.jpg\"},{\"name\":\"Asparagus\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://cdn.mafrservices.com/sys-master-root/h7c/heb/35139576823838/32762_main.jpg?im=Resize=400\"}]', '2024-10-27 20:19:26', NULL, NULL, '6'),
(70, 'FSDF', 1, '[{\"name\":\"Potato for Frying - u0628u0637u0627u0637u0633 u0644u0644u0642u0644u064a\",\"day\":\"Day 1\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://cdn.mafrservices.com/sys-master-root/hb2/h51/35139573841950/157967_main.jpg?im=Resize=400\"}]', '2024-10-28 15:27:55', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `training_plan`
--

CREATE TABLE `training_plan` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `day` varchar(50) NOT NULL,
  `exercise` varchar(255) NOT NULL,
  `extra` varchar(255) DEFAULT NULL,
  `exercise_name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `sets` varchar(50) DEFAULT NULL,
  `reps` varchar(50) DEFAULT NULL,
  `rpe` varchar(50) DEFAULT NULL,
  `rest` varchar(50) DEFAULT NULL,
  `technique` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `training_plan`
--

INSERT INTO `training_plan` (`id`, `client_id`, `day`, `exercise`, `extra`, `exercise_name`, `image`, `video`, `sets`, `reps`, `rpe`, `rest`, `technique`, `created_at`, `updated_at`) VALUES
(331, 6, 'First Day', 'Dumbbell Pullover', '', 'Dumbbell Pulloverrrrrr', 'gifs/Dumbbell-Pullover.png', 'https://www.youtube.com/watch?v=3CWi-gooWuo', '4', '4', '4', '4', '', '2024-10-28 15:35:15', '2024-10-29 10:21:03'),
(332, 3, 'First Day', 'Dumbbell Pullover', '', 'Dumbbell Pullover', 'gifs/Dumbbell-Pullover.png', 'videos/Dumbbell-Pullover.mp4', '4', '4', '4', '4', '', '2024-10-28 17:23:29', '2024-10-28 17:23:29'),
(333, 1, 'First Day', 'Dumbbell Pulloverd', '', 'Dumbbell Pullovere', 'uploads/412879300_380172914531111_886881956556150559_n.jpg', '', '43', '4', '4', '4', '', '2024-10-28 17:49:31', '2024-10-29 10:37:21'),
(334, 1, 'First Day', 'Dumbbell Pullover', '', 'Dumbbell Pulloverdeee', 'uploads/379673206_826336012835637_8953335969529865941_n.jpg', 'https://youtu.be/EW-aj-aJf10', '4', '4', '4', '43', '424', '2024-10-28 18:30:37', '2024-10-29 10:37:02'),
(335, 1, 'First Day', 'Dumbbell Pullover', '', 'Dumbbell Pulloveree', 'uploads/cream.jpg', 'https://youtu.be/EW-aj-aJf10', '43222222', '4', '4', '433', '33', '2024-10-28 18:59:55', '2024-10-28 19:41:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client') NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `image`, `created_at`, `user_id`) VALUES
(1, 'coach', 'afathy.eldiary@gmail.com', '$2y$10$H1n4i4WzVxLppVbEnMAvVeO9z4xmAT1Jkb2FXCOBtqnDp23kghzfy', 'admin', 'almondButter.jpg', '2024-10-15 14:25:38', NULL),
(2, 'client', 'c@gmail.com', '$2y$10$a8/a5VphwmQO9JGJlS3hUehnige/UEhTdhLpIdjzlDIWmt0Pz6SWS', 'client', 'peanut.jpg', '2024-10-15 14:28:21', NULL),
(3, 'userr', 'user@gmail.com', '$2y$10$Ak.zP.XnQuEndoaFemtAqOPugH3HVy7aZZPVjUf0uMxQ8JaoMyquC', 'client', '42158-min.jpg', '2024-10-20 13:46:01', NULL),
(4, 'user1', 'user11@gmail.com', '$2y$10$c.fqLSBTEgqPqtpmxiBZBOElwm1iRRJbx8TaLRAsMW6k2HZhlZ5PW', 'client', '42158-min.jpg', '2024-10-21 16:11:51', NULL),
(5, 'user3', 'user3@gmail.com', '$2y$10$L6yIDO0lmSHc8Z48xnaa1eR8z85ZnZpuw6XQMq421VWBo6eF4XHI6', 'client', 'Yogurt.jpg', '2024-10-21 17:10:00', NULL),
(6, 'user4', 'user4@gmail.com', '$2y$10$vBrUi300BuU/GlWVjm9HPe.Ezjn4PdJJ0rYic05USLBqkzRytg8ey', 'client', '42158-min.jpg', '2024-10-21 17:19:58', NULL),
(7, 'plan', 'plan@gmail.com', '$2y$10$L2/zHpqm91El7dpKjDXanuKDZFY8tEkL4nRlqZBtuaQrJd8ZUWCN2', 'client', 'cashews.jpg', '2024-10-26 09:38:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users_plan`
--

CREATE TABLE `users_plan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `plan_data` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `state` varchar(10) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_plan`
--

INSERT INTO `users_plan` (`id`, `user_id`, `plan_id`, `plan_data`, `created_at`, `state`) VALUES
(1, 3, 42, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"done\",\"id\":\"1\"},{\"name\":\"Arugula\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"pending\",\"id\":\"1\"},{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\",\"state\":\"pending\",\"id\":\"1\"}]', '2024-10-20 15:17:52', 'done'),
(2, 3, 42, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"done\",\"id\":\"1\"},{\"name\":\"Arugula\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"pending\",\"id\":\"1\"},{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\",\"state\":\"pending\",\"id\":\"1\"}]', '2024-10-20 17:56:48', 'pending'),
(3, 3, 43, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"done\",\"id\":\"1\"},{\"name\":\"Arugula\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"pending\",\"id\":\"1\"},{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\",\"state\":\"pending\",\"id\":\"1\"}]', '2024-10-20 17:57:19', 'pending'),
(4, 3, 43, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"done\",\"id\":\"1\"},{\"name\":\"Arugula\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"pending\",\"id\":\"1\"},{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\",\"state\":\"pending\",\"id\":\"1\"}]', '2024-10-20 18:26:04', 'pending'),
(5, 3, 43, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"done\",\"id\":\"1\"},{\"name\":\"Arugula\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"pending\",\"id\":\"1\"},{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\",\"state\":\"pending\",\"id\":\"1\"}]', '2024-10-20 18:34:13', 'pending'),
(6, 3, 43, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"done\",\"id\":\"1\"},{\"name\":\"Arugula\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"pending\",\"id\":\"1\"},{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\",\"state\":\"pending\",\"id\":\"1\"}]', '2024-10-20 19:00:49', 'pending'),
(7, 3, 43, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"done\",\"id\":\"1\"},{\"name\":\"Arugula\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"pending\",\"id\":\"1\"},{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\",\"state\":\"pending\",\"id\":\"1\"}]', '2024-10-20 19:01:12', 'pending'),
(8, 3, 44, '[{\"name\":\"Bok Choy\",\"day\":\"Day 1\",\"time\":\"Pre-workout\",\"image_url\":\"https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"done\",\"id\":\"1\"},{\"name\":\"Arugula\",\"day\":\"Day 2\",\"time\":\"Pre-breakfast\",\"image_url\":\"https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D\",\"state\":\"pending\",\"id\":\"1\"},{\"name\":\"Artichoke\",\"day\":\"Day 1\",\"time\":\"Post-workout\",\"image_url\":\"https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy\",\"state\":\"pending\",\"id\":\"1\"}]', '2024-10-20 19:31:11', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `user_nutrition_plans`
--

CREATE TABLE `user_nutrition_plans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `weight` float NOT NULL,
  `height` float NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `activity_level` enum('sedentary','lightly_active','moderately_active','very_active','extra_active') NOT NULL,
  `calories` int(11) NOT NULL,
  `protein` int(11) NOT NULL,
  `fats` float NOT NULL,
  `carbs` float NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_nutrition_plans`
--

INSERT INTO `user_nutrition_plans` (`id`, `user_id`, `name`, `age`, `weight`, `height`, `gender`, `activity_level`, `calories`, `protein`, `fats`, `carbs`, `created_at`) VALUES
(1, 1, 'asdsad', 24, 150, 120, 'male', 'sedentary', 3080, 231, 85.55, 346.478, '2024-10-27 13:50:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auto_plan`
--
ALTER TABLE `auto_plan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `meal_plans`
--
ALTER TABLE `meal_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `training_plan`
--
ALTER TABLE `training_plan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `users_plan`
--
ALTER TABLE `users_plan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `user_nutrition_plans`
--
ALTER TABLE `user_nutrition_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auto_plan`
--
ALTER TABLE `auto_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meal_plans`
--
ALTER TABLE `meal_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `training_plan`
--
ALTER TABLE `training_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=336;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users_plan`
--
ALTER TABLE `users_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_nutrition_plans`
--
ALTER TABLE `user_nutrition_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auto_plan`
--
ALTER TABLE `auto_plan`
  ADD CONSTRAINT `auto_plan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `meal_plans`
--
ALTER TABLE `meal_plans`
  ADD CONSTRAINT `meal_plans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `users_plan`
--
ALTER TABLE `users_plan`
  ADD CONSTRAINT `users_plan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `users_plan_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `meal_plans` (`id`);

--
-- Constraints for table `user_nutrition_plans`
--
ALTER TABLE `user_nutrition_plans`
  ADD CONSTRAINT `user_nutrition_plans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
