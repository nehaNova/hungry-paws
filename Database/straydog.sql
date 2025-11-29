-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 15, 2024 at 01:29 PM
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
-- Database: `straydog`
--

-- --------------------------------------------------------

--
-- Table structure for table `adopt`
--

CREATE TABLE `adopt` (
  `id` int(11) NOT NULL,
  `animal_name` varchar(50) NOT NULL,
  `gender` varchar(25) NOT NULL,
  `city` varchar(50) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(25) NOT NULL,
  `image` varchar(250) NOT NULL,
  `breed_name` varchar(50) NOT NULL,
  `helth_condition` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `age` varchar(50) NOT NULL,
  `color` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adopt`
--

INSERT INTO `adopt` (`id`, `animal_name`, `gender`, `city`, `date`, `status`, `image`, `breed_name`, `helth_condition`, `description`, `age`, `color`) VALUES
(1, 'Mili', 'Female', 'Mangalore', '2023-05-10 18:02:21', 'Available', 'starter/pet/mili.jpeg', 'Indian Pariah Dog', 'Healthy', 'Mili, the cute eyed pupper will fill your home with her sweetness. She is supaw friendly, and her bonus point is that Mili is so cute. But, her foster parents are no longer able to take care of her. So, she is now looking for a forever home where she can play around and be cute. If you feel you are the one please come forward. Share and spread the word. Pre and post-adoption house checks and other adoption formalities are mandatory. Available for adoption in Gurgaon. ', '8 months and 9 days old', 'Brown'),
(2, 'Luna', 'Choose', 'New Delhi', '2023-05-10 18:02:21', 'Available', 'starter/pet/Luna.jpeg', 'Indian Pariah Dog', 'Luna is a very nice girl. She\'s playful and friendly, and she\'s currently looking for a forever home', 'Luna is a very nice girl. She\'s playful and friendly, and she\'s currently looking for a forever home where she gets the love, plus the treatos. If you feel you are the one please come forward. Share and spread the word. Pre and post-adoption house checks and other adoption formalities are mandatory. Available for adoption in Delhi/NCR.', ' 5 months and 11 days old', 'White and Bloack'),
(3, 'Chingi', 'Male', 'Mangalore', '2023-05-10 18:02:21', 'Available', 'starter/pet/Chingi.jpg', 'Indian Pariah Dog', 'Healthy, Vaccinated', 'Chingi is a very pretty girl. She\'s playful and friendly. And she sleeps peacefully in the night. Chingi is currently looking for a forever home. If you feel you are the one please come forward. Share and spread the word. Pre and post-adoption house checks and other adoption formalities are mandatory. Available for adoption in Delhi/NCR.', '4 months and 14 days old', 'White and Brown'),
(4, 'Barfi', 'Female', 'Udupi', '2023-05-10 18:02:21', 'Available', 'starter/pet/barfi.jpg', 'Indian Pariah Dog', 'Healthy, Dewormed, Vaccin', 'Barfi is a very nice and playful pupper. If you feel you are the one please come forward. Share and spread the word. Pre and post-adoption house checks and other adoption formalities are mandatory. Available for adoption in Delhi/NCR. ', '4 months and 1 day old', 'White and Brown'),
(5, 'Sandy', 'Female', 'Mangalore', '2024-05-13 15:10:30', 'Available', 'starter/pet/pexels-nicolecedik-5667223.jpg', 'Pit Bull', 'The health condition of a Pitbull can vary based on various factors such as genetics, diet, exercise', 'QDwfcaed', '2', 'Black');

-- --------------------------------------------------------

--
-- Table structure for table `adopt_request`
--

CREATE TABLE `adopt_request` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adopt_request`
--

INSERT INTO `adopt_request` (`id`, `user_id`, `pet_id`, `date`, `status`) VALUES
(1, 1, 4, '2023-05-10 18:02:21', 'True'),
(2, 1, 5, '2024-05-13 16:51:53', 'True');

-- --------------------------------------------------------

--
-- Table structure for table `donation`
--

CREATE TABLE `donation` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `amount` int(50) NOT NULL,
  `description` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`id`, `userid`, `amount`, `description`, `date`, `status`) VALUES
(1, 1, 500, 'donation for help stray dog', '2023-05-10 18:02:21', '1');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(500) NOT NULL,
  `image` varchar(500) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `image`, `date`, `status`) VALUES
(1, 'Gallery1', 'starter/gallery/happy-dogs-before-after-adoption-47-5a9527c140d44__880.jpg', '2023-05-10 18:02:21', 1),
(2, 'Gallery2', 'starter/gallery/happy-dogs-before-after-adoption-8-5a9535f46aab5__880.jpg', '2023-05-10 18:02:21', 1),
(3, 'Gallery3', 'starter/gallery/happy-dogs-before-after-adoption-16-5a95360519ced__880.jpg', '2023-05-10 18:02:21', 1),
(4, 'Gallery4', 'starter/gallery/happy-dogs-before-after-adoption-42-5a951dd406651__880.jpg', '2023-05-10 18:02:21', 1),
(5, 'Gallery5', 'starter/gallery/happy-dogs-before-after-adoption-27-5a95366047502__880.jpg', '2023-05-10 18:02:21', 1),
(6, 'Gallery6', 'starter/gallery/happy-dogs-before-after-adoption-72-5a9532165f31e__880.jpg', '2023-05-10 18:02:21', 1),
(7, 'Gallery7', 'starter/gallery/happy-dogs-before-after-adoption-6-5a9536c921b69__880.jpg', '2023-05-10 18:02:21', 1),
(8, 'Gallery8', 'starter/gallery/happy-dogs-before-after-adoption-43-5a951e57cb9ee__880.jpg', '2023-05-10 18:02:21', 1),
(9, 'Gallery9', 'starter/gallery/happy-dogs-before-after-adoption-1-5a950adac7bf0__880.jpg', '2023-05-10 18:02:21', 1),
(10, 'gallery10', 'starter/gallery/pexels-chevanon-1108099.jpg', '2024-05-13 16:13:13', 1);

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(250) NOT NULL,
  `description` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `type` varchar(10) NOT NULL,
  `path` varchar(500) NOT NULL,
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`id`, `user_id`, `title`, `description`, `date`, `type`, `path`, `status`) VALUES
(1, 1, 'Our Team Did An Amazing Job.', 'This little pit bull, Tig, was found on the side of road. He couldn\'t move or walk on his own, and doctors weren\'t sure he\'d make it through the night. But with Tig\'s will to survive and help from his foster mom, watch him grow up to be the bounciest little pup!', '2023-05-10 18:02:21', 'Image', 'starter/post/happy-dogs-before-after-adoption-73-5a953247bb830__880.jpg', 1),
(2, 1, 'Dog Rescue Story', 'Elsa was completely bald and roaming the streets of Romania with her friend Hugo. When rescuers approached her, she walked right up to them and asked for help!', '2023-05-10 18:02:21', 'Video', 'starter/post/videoplayback (4).mp4', 1);

-- --------------------------------------------------------

--
-- Table structure for table `rescue`
--

CREATE TABLE `rescue` (
  `id` int(11) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(500) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(45) NOT NULL,
  `uid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rescue`
--

INSERT INTO `rescue` (`id`, `description`, `image`, `date`, `status`, `uid`) VALUES
(1, 'This is the story of kitkat, who survived this cold, harsh world, from being sickly, weak, starved and full of maggots to a completely well healed, healthy and active pup full of life', '1715599203.jpg', '2024-05-13 16:50:03', 'Active', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `contact` varchar(25) NOT NULL,
  `password` varchar(50) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(45) NOT NULL,
  `token` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `contact`, `password`, `created_date`, `status`, `token`) VALUES
(1, 'gowrisharma', 'gowrisharma@gmail.com', '8527419635', 'gowrisharma@123', '2024-05-13 12:45:20', 'Active', '');

-- --------------------------------------------------------

--
-- Table structure for table `vaccine`
--

CREATE TABLE `vaccine` (
  `id` int(15) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `createddate` datetime NOT NULL DEFAULT current_timestamp(),
  `image` varchar(200) NOT NULL,
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccine`
--

INSERT INTO `vaccine` (`id`, `title`, `description`, `createddate`, `image`, `status`) VALUES
(1, 'Understanding Chronic Pain', 'Pain can affect all of us. It is estimated that one in three people experience some type of ongoing, chronic pain. Acute pain is protective, alerts you to an injury and usually a symptom of the underlying disease typically lasting for upto 30 days. Chronic pain is pathological and usually a disease in itself.', '2023-05-10 18:02:21', 'starter/vaccine/time-vaccinate-concept-syringe-bottles-vaccine-timer-clock-coronavirus-vaccination-immunization-concept-fight-pandemic-realistic-illustration-white_149267-1191.jpg', 1),
(2, 'Irritable Bowel Syndrome: Symptoms and Diagnosis', 'Pain can affect all of us. It is estimated that one in three people experience some type of ongoing, chronic pain. Acute pain is protective, alerts you to an injury and usually a symptom of the underlying disease typically lasting for upto 30 days. Chronic pain is pathological and usually a disease in itself.', '2023-05-10 18:02:21', 'starter/vaccine/veterinary-concept-illustration_114360-3007.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `veterinary`
--

CREATE TABLE `veterinary` (
  `id` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `contact` varchar(15) NOT NULL,
  `latitude` varchar(50) NOT NULL,
  `longitude` varchar(50) NOT NULL,
  `status` varchar(45) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `veterinary`
--

INSERT INTO `veterinary` (`id`, `name`, `address`, `contact`, `latitude`, `longitude`, `status`, `created_date`) VALUES
(1, ' Dr. Yashaswi Naravi', 'Charles Pinto Compound, Behind Karnataka Bank, Kulashekara, Mangaluru, Karnataka 575005', '9844548311', '12.446786', '23.078189', 'Active', '2024-05-13 16:57:43');

-- --------------------------------------------------------

--
-- Table structure for table `volunteer`
--

CREATE TABLE `volunteer` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `contact` varchar(25) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` varchar(25) NOT NULL,
  `date_of_birth` date NOT NULL,
  `address` text NOT NULL,
  `profession` varchar(250) NOT NULL,
  `reason` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteer`
--

INSERT INTO `volunteer` (`id`, `name`, `contact`, `email`, `gender`, `date_of_birth`, `address`, `profession`, `reason`, `date`) VALUES
(1, 'gowrisharma', '8906589658', 'gowrisharma@gmail.com', 'Female', '1990-05-26', 'Bangalore', 'Doctor', 'I want be a social worker', '2021-05-17 18:59:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adopt`
--
ALTER TABLE `adopt`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `adopt_request`
--
ALTER TABLE `adopt_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donation`
--
ALTER TABLE `donation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rescue`
--
ALTER TABLE `rescue`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vaccine`
--
ALTER TABLE `vaccine`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `veterinary`
--
ALTER TABLE `veterinary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `volunteer`
--
ALTER TABLE `volunteer`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adopt`
--
ALTER TABLE `adopt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `adopt_request`
--
ALTER TABLE `adopt_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `donation`
--
ALTER TABLE `donation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rescue`
--
ALTER TABLE `rescue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vaccine`
--
ALTER TABLE `vaccine`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `veterinary`
--
ALTER TABLE `veterinary`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `volunteer`
--
ALTER TABLE `volunteer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
