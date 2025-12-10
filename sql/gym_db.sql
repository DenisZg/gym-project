-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 07:13 PM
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
-- Database: `gym_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `status` enum('confirmed','cancelled','completed') DEFAULT 'confirmed',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `trainer_id` int(11) DEFAULT NULL,
  `duration_minutes` int(11) DEFAULT 60,
  `max_capacity` int(11) DEFAULT 20,
  `price` decimal(8,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `description`, `trainer_id`, `duration_minutes`, `max_capacity`, `price`, `is_active`, `created_at`) VALUES
(1, 'Antrenament intensiv HIIT', 'Antrenament pe intervale de intensitate ridicata pentru arderea maxima a caloriilor si conditionare', 3, 45, 15, 15.00, 1, '2025-12-04 09:57:04'),
(2, 'Vinyasa Flow Yoga', 'Flux dinamic de yoga, axat pe respiratie si miscare', 2, 60, 20, 12.00, 1, '2025-12-04 09:57:04'),
(3, 'Forta si Conditionare', 'Creste masa musculara si imbunatateste forta generala prin exercitii compuse', 1, 60, 12, 18.00, 1, '2025-12-04 09:57:04'),
(4, 'Fitness pentru incepatori', 'Introducere perfecta in fitness pentru incepatori', 4, 45, 10, 10.00, 1, '2025-12-04 09:57:04'),
(5, 'Powerlifting avansat', 'Antrenament tehnic pentru powerlifteri avansati', 1, 75, 8, 25.00, 1, '2025-12-04 09:57:04'),
(6, 'Meditatie atenta', 'Practici pentru reducerea stresului si mindfulness', 2, 30, 25, 8.00, 1, '2025-12-04 09:57:04');

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `model` varchar(50) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `warranty_expires` date DEFAULT NULL,
  `maintenance_date` date DEFAULT NULL,
  `status` enum('active','maintenance','retired') DEFAULT 'active',
  `location` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`id`, `name`, `category`, `brand`, `model`, `purchase_date`, `warranty_expires`, `maintenance_date`, `status`, `location`, `notes`, `created_at`) VALUES
(1, 'Treadmill Pro X1', 'Cardio', 'FitnessPro', 'X1-2024', '2024-01-15', NULL, NULL, 'active', 'Cardio Floor - Section A', NULL, '2025-12-04 09:57:04'),
(2, 'Power Rack Elite', 'Strength', 'IronMax', 'Elite-500', '2024-02-01', NULL, NULL, 'active', 'Weight Training Area', NULL, '2025-12-04 09:57:04'),
(3, 'Elliptical CrossTrainer', 'Cardio', 'CardioMax', 'CT-3000', '2024-01-20', NULL, NULL, 'active', 'Cardio Floor - Section B', NULL, '2025-12-04 09:57:04'),
(4, 'Adjustable Dumbbells', 'Strength', 'FlexWeight', 'ADJ-50', '2024-03-01', NULL, NULL, 'active', 'Free Weight Area', NULL, '2025-12-04 09:57:04');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `caption` varchar(500) DEFAULT NULL,
  `category` varchar(50) DEFAULT 'general',
  `file_size` int(11) DEFAULT NULL,
  `dimensions` varchar(20) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `uploaded_by` int(11) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `filename`, `original_name`, `caption`, `category`, `file_size`, `dimensions`, `is_featured`, `uploaded_by`, `uploaded_at`) VALUES
(1, 'gym-main-floor.jpg', 'gym-main-floor.jpg', '„Sala noastra principala, spatioasa, cu echipamente de ultima generatie', 'facility', NULL, NULL, 1, 1, '2025-12-04 09:57:04'),
(2, 'cardio-section.jpg', 'cardio-section.jpg', 'Sectiunea de cardio cu benzi de alergat, biciclete eliptice si biciclete stationare', 'equipment', NULL, NULL, 0, 1, '2025-12-04 09:57:04'),
(3, 'weight-training.jpg', 'weight-training.jpg', 'Zona de greutati libere si antrenament de forta', 'equipment', NULL, NULL, 1, 1, '2025-12-04 09:57:04'),
(4, 'yoga-studio.jpg', 'yoga-studio.jpg', 'Studio-ul de yoga si meditatie linistit', 'facility', NULL, NULL, 0, 1, '2025-12-04 09:57:04'),
(5, 'group-class.jpg', 'group-class.jpg', 'Curs de fitness de grup plin de energie in actiune', 'classes', NULL, NULL, 1, 1, '2025-12-04 09:57:04'),
(6, 'locker-rooms.jpg', 'locker-rooms.jpg', 'Vestiare curate si moderne', 'facility', NULL, NULL, 0, 1, '2025-12-04 09:57:04'),
(7, 'personal-training.jpg', 'personal-training.jpg', 'Sesiune de antrenament personal unu-la-unu', 'training', NULL, NULL, 0, 1, '2025-12-04 09:57:04'),
(8, 'swimming-pool.jpg', 'swimming-pool.jpg', 'Piscina interioara de 25 de metri', 'facility', NULL, NULL, 1, 1, '2025-12-04 09:57:04');

-- --------------------------------------------------------

--
-- Table structure for table `memberships`
--

CREATE TABLE `memberships` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration_days` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `is_popular` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memberships`
--

INSERT INTO `memberships` (`id`, `name`, `price`, `duration_days`, `description`, `features`, `is_popular`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Basic Monthly', 599.00, 30, 'Perfect pentru incepatori care isi incep calatoria in fitness', '[\"Acces la echipamentele de sala\", \"Acces la vestiar\", \"Evaluare fizica de baza\"]', 0, 1, '2025-12-04 09:57:04', '2025-12-10 15:40:53'),
(2, 'Premium Monthly', 999.00, 30, 'Planul nostru cel mai popular, cu beneficii si cursuri suplimentare', '[\"Acces la echipamentele de sala\", \"Cursuri de grup nelimitate\", \"Consultatie cu antrenor personal\", \"Acces la vestiar\", \"Indrumare nutritionala\"]', 1, 1, '2025-12-04 09:57:04', '2025-12-10 15:40:46'),
(3, 'VIP Annual', 7999.00, 365, 'Cel mai avantajos plan, cu beneficii exclusive si acces prioritar', '[\"Acces la echipamentele de sala\", \"Cursuri de grup nelimitate\", \"Sesiuni lunare de antrenament personal\", \"Vestiar VIP\", \"Planificare nutritionala a meselor\", \"Permise pentru invitati\", \"Rezervare prioritara\"]', 0, 1, '2025-12-04 09:57:04', '2025-12-10 15:41:30'),
(4, 'Student Monthly', 399.00, 30, 'Tarif special redus pentru studenti cu legitimatie valabila', '[\"Acces la echipamentele de sala\", \"Acces la vestiar\", \"Evenimente pentru comunitatea studentilor\"]', 0, 1, '2025-12-04 09:57:04', '2025-12-10 15:41:52');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `ip_address`, `user_agent`, `is_read`, `replied_at`, `created_at`) VALUES
(1, 'Gherman Anatol', 'gherman.anatol@email.com', '+1-555-0301', 'Interesat de antrenament personal', 'Salut, sunt interesat sa aflu mai multe despre pachetele voastre de antrenament personal. Poate sa ma contacteze cineva cu detalii despre preturi si disponibilitate? Multumesc!', '192.168.1.100', NULL, 0, NULL, '2025-12-04 09:57:04'),
(2, 'Bragoi Mihai', 'bragoi.mihai@email.com', '+1-555-0302', 'Programul cursurilor de grup', 'Imi puteti trimite, va rog, programul actual al cursurilor de grup? Sunt interesat in special de cursurile de yoga si HIIT. Multumesc!', '192.168.1.101', NULL, 1, NULL, '2025-12-04 09:57:04'),
(3, 'Levinta Cristian', 'levinta.cristian@email.com', '+1-555-0303', 'Intrebare despre abonament', '„Ma mut in zona luna viitoare si caut o sala buna. Oferiti abonamente de proba sau bilete pentru o zi, ca sa pot verifica facilitatile inainte?', '192.168.1.102', NULL, 0, NULL, '2025-12-04 09:57:04');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `unsubscribed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`, `name`, `is_active`, `subscribed_at`, `unsubscribed_at`) VALUES
(1, 'fitness.lover@email.com', 'Fitness Enthusiast', 1, '2025-12-04 09:57:04', NULL),
(2, 'healthy.living@email.com', 'Health Seeker', 1, '2025-12-04 09:57:04', NULL),
(3, 'workout.buddy@email.com', 'Workout Partner', 1, '2025-12-04 09:57:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_role` varchar(100) DEFAULT 'Member',
  `message` text NOT NULL,
  `rating` int(11) DEFAULT 5 CHECK (`rating` >= 1 and `rating` <= 5),
  `user_image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_approved` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `user_name`, `user_role`, `message`, `rating`, `user_image`, `is_featured`, `is_approved`, `created_at`) VALUES
(1, 'Tutunaru Sergiu', 'Premium Member', 'Ma mut in zona luna viitoare si caut o sala buna. Oferiti abonamente de proba sau bilete pentru o zi, ca sa pot verifica locatia inainte?', 5, NULL, 1, 1, '2025-12-04 09:57:04'),
(2, 'Caldare Dan', 'VIP Member', '„Abonamentul VIP merita fiecare banut. Accesul la sesiuni de antrenament personal si rezervarile prioritare m-au ajutat sa raman consecvent cu antrenamentele. Am slabit 13 kg si ma simt mai puternic ca niciodata!', 5, NULL, 1, 1, '2025-12-04 09:57:04'),
(3, 'Zgurean Valeria', 'Basic Member', 'Fiind la inceput in fitness, la inceput m-am simtit intimidat. Dar personalul de aici m-a facut sa ma simt binevenit din prima zi. Abonamentul de baza imi ofera tot ce am nevoie pentru a-mi atinge obiectivele fara sa cheltuiesc prea mult.', 5, NULL, 1, 1, '2025-12-04 09:57:04'),
(4, 'Scutaru Sorin', 'Student Member', 'Reducerea pentru studenti imi permite sa-mi permit un abonament de calitate la sala in timpul facultatii. Foarte avantajos si imi plac evenimentele pentru comunitatea studentilor pe care le organizeaza.', 4, NULL, 0, 1, '2025-12-04 09:57:04'),
(5, 'Mocanu Alexandra', 'Premium Member', 'Cursurile de grup sunt fantastice! Am incercat totul, de la HIIT la yoga, iar fiecare instructor aduce multa energie si profesionalism. A devenit punctul culminant al zilei mele.', 5, NULL, 1, 1, '2025-12-04 09:57:04'),
(6, 'Zosim Vadim', 'VIP Member', 'Ma antrenez in sali diferite de 15 ani si aceasta este, de departe, cea mai buna. Facilitati curate, echipamente moderne si un personal care chiar se preocupa sa te ajute sa reusesti.', 5, NULL, 0, 1, '2025-12-04 09:57:04');

-- --------------------------------------------------------

--
-- Table structure for table `trainers`
--

CREATE TABLE `trainers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `specialization` varchar(200) DEFAULT NULL,
  `experience_years` int(11) DEFAULT 0,
  `description` text DEFAULT NULL,
  `certifications` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `hourly_rate` decimal(8,2) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainers`
--

INSERT INTO `trainers` (`id`, `name`, `specialization`, `experience_years`, `description`, `certifications`, `image`, `email`, `phone`, `hourly_rate`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Zgurean Denis', 'Antrenament de forta si powerlifting', 8, 'Antrenor personal certificat, specializat in antrenament de forta si powerlifting. Alex a ajutat sute de clienti sa-si atinga obiectivele de forta si sa concureze la nivel national.', 'ACSM-CPT, NSCA-CSCS, USA Powerlifting Coach', 'zgurean-denis.jpg', 'zgurean.denis@gmail.com', '+1-555-0201', 75.00, 1, '2025-12-04 09:57:04', '2025-12-10 17:03:20'),
(2, 'Buciuscan Carolina', 'Yoga & Mindfulness', 6, 'Instructor de yoga cu experienta, specializat in Hatha, Vinyasa si yoga restaurativa. Maria aduce mindfulness si meditatie in fiecare sesiune.', 'RYT-500, YACEP, Mindfulness-Based Stress Reduction', 'buciuscan-carolina.jpg', 'buciuscan.carolina@fitnessgym.com', '+1-555-0202', 65.00, 1, '2025-12-04 09:57:04', '2025-12-10 16:58:31'),
(3, 'Isachi Daniel', 'HIIT si antrenament cardio', 10, 'Antrenor plin de energie, specializat in antrenamente HIIT si conditionare cardiovasculara. David creeaza sesiuni de antrenament provocatoare si placute.', 'NASM-CPT, HIIT Specialist, Group Fitness Instructor', 'isachi-daniel.jpg', 'isachi.daniel@fitnessgym.com', '+1-555-0203', 70.00, 1, '2025-12-04 09:57:04', '2025-12-10 17:03:27'),
(4, 'Calus Ana', 'Nutritie si managementul greutatii', 7, 'Nutritionista inregistrata si antrenoare certificata, axata pe gestionarea sustenabila a greutatii si consiliere nutritionala pentru performanta optima.', 'RD, NASM-CPT, Precision Nutrition Coach', 'calus-ana.jpg', 'calus.ana@fitnessgym.com', '+1-555-0204', 80.00, 1, '2025-12-04 09:57:04', '2025-12-10 16:59:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `emergency_contact` varchar(100) DEFAULT NULL,
  `emergency_phone` varchar(30) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `address`, `date_of_birth`, `emergency_contact`, `emergency_phone`, `profile_image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@fitnessgym.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '+1-555-0101', '123 Strada Admin, Chisinau, MD-2001', NULL, NULL, NULL, NULL, 1, '2025-12-04 09:57:04', '2025-12-10 15:51:43'),
(2, 'Carolina Buciuscan', 'carolina.buciuscan@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1-555-0102', '456 Aleea Member, Chisinau, MD-2002', NULL, NULL, NULL, NULL, 1, '2025-12-04 09:57:04', '2025-12-10 15:52:12'),
(3, 'Calus Ana', 'calus.ana@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1-555-0103', '789 Bulevardul Fitness, Chisinau, MD-2003', NULL, NULL, NULL, NULL, 1, '2025-12-04 09:57:04', '2025-12-10 15:52:34'),
(4, 'Levinta Cristian', 'levinta.cristian@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1-555-0104', '321 Strada Health, Chisinau, MD-2004', NULL, NULL, NULL, NULL, 1, '2025-12-04 09:57:04', '2025-12-10 15:52:55'),
(6, 'Veverita Anatolie', 'veverita.anatolie@gmail.com', '$2y$10$ym1s9qC6WjPMJ/7U0MT6SuZjxX4Y3vmhpPzPk4WtTc6.uSfxEecfe', 'user', '', '', NULL, NULL, NULL, NULL, 1, '2025-12-10 17:20:55', '2025-12-10 17:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `user_memberships`
--

CREATE TABLE `user_memberships` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `membership_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `payment_status` enum('pending','paid','cancelled','refunded') DEFAULT 'pending',
  `payment_amount` decimal(10,2) DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_memberships`
--

INSERT INTO `user_memberships` (`id`, `user_id`, `membership_id`, `start_date`, `end_date`, `payment_status`, `payment_amount`, `payment_date`, `is_active`, `created_at`) VALUES
(1, 2, 2, '2024-12-01', '2024-12-31', 'paid', 49.99, '2025-12-04 09:57:04', 1, '2025-12-04 09:57:04'),
(2, 3, 1, '2024-11-15', '2024-12-15', 'paid', 29.99, '2025-12-04 09:57:04', 1, '2025-12-04 09:57:04'),
(3, 4, 3, '2024-01-01', '2024-12-31', 'paid', 499.99, '2025-12-04 09:57:04', 1, '2025-12-04 09:57:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_booking` (`user_id`,`class_id`,`booking_date`,`booking_time`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `idx_bookings_date` (`booking_date`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`),
  ADD KEY `idx_gallery_category` (`category`);

--
-- Indexes for table `memberships`
--
ALTER TABLE `memberships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_messages_read` (`is_read`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- Indexes for table `user_memberships`
--
ALTER TABLE `user_memberships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `membership_id` (`membership_id`),
  ADD KEY `idx_user_memberships_active` (`is_active`,`end_date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `memberships`
--
ALTER TABLE `memberships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_memberships`
--
ALTER TABLE `user_memberships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `gallery`
--
ALTER TABLE `gallery`
  ADD CONSTRAINT `gallery_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_memberships`
--
ALTER TABLE `user_memberships`
  ADD CONSTRAINT `user_memberships_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_memberships_ibfk_2` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
