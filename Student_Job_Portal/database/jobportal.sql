-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2025 at 06:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jobportal`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$l6IRa/gDkGFmB95Yg9iihuJQoOJ7jHQzTm1/qwlZjyZ2xq8b3mfbe', '2025-04-01 08:38:20');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `cover_letter` text NOT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `job_id`, `student_id`, `cover_letter`, `resume`, `status`, `applied_at`) VALUES
(12, 33, 5, 'Dear Hiring Manager,\r\nI am writing to express my interest in the Mechanical Engineer position at your organization. With a strong educational background in mechanical engineering and practical experience applying engineering principles to real-world challenges, I am confident in my ability to make valuable contributions to your team.\r\nThroughout my academic and professional career, I have developed expertise in areas including mechanical design, thermodynamics, fluid mechanics, and materials science. I am proficient with industry-standard tools such as CAD software, finite element analysis, and simulation packages that allow me to design, analyze, and optimize mechanical systems efficiently.', 'uploads/resumes/BARBRA.cv_1743529378.pdf', 'rejected', '2025-04-01 17:42:58'),
(14, 35, 6, 'dgagjofajhapoej[ptk', 'uploads/resumes/CURRICULUM_VITAE_1744174471.pdf', 'pending', '2025-04-09 04:54:31');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `employer_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `salary` varchar(50) DEFAULT NULL,
  `job_type` enum('full-time','part-time','internship','freelance') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `required_skills` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `employer_id`, `description`, `category`, `location`, `salary`, `job_type`, `created_at`, `required_skills`) VALUES
(33, 'Electromechanical Engineer', 1, 'As an Electromechanical Engineer, you will operate and maintain water infrastructure systems to ensure stable, reliable, and efficient 24/7 water supply and sewerage services. The position will entail approximately 70% fieldwork and 30% office tasks.\r\n\r\nSpecific Responsibilities Will Include, Amongst Others.\r\n• Lead in designing and implementing water and sewerage projects, ensuring compliance with industry standards and regulations.\r\n• Lead field service activities, encompassing installing, operating, maintaining, and repairing water and sewerage systems.\r\n• Develop and implement operations and maintenance plans and standard operating procedures.\r\n• Conduct on-site inspections and assessments to identify technical requirements, troubleshooting issues, and develop solutions.\r\n• Conduct routine maintenance and schedule preventive maintenance of the water and sewerage infrastructure.\r\n• Coordinate with project teams to ensure the timely and accurate implementation of water and sewerage projects.\r\n• Ensure compliance with regulatory requirements and industry standards governing water and sewerage systems.\r\n• Promote the Company’s safety practices at the workplace.', 'Engineering & Technical Jobs', 'Mombasa', '30000', 'internship', '2025-04-01 14:17:26', 'Electromechanical Engineering, Mechanical Engineering,'),
(34, 'Sales and Marketing Manager-Hospitality &Tourism Industry', 3, 'Our client is seeking an innovative and dynamic Sales and Marketing Manager to lead their branding, communications, and digital initiatives to attract guests across all segments, including tourism and travel, corporate, and group business. The ideal candidate will have proven experience in marketing and selling luxury holiday homes packages, a strong background with tours and travel companies, and expertise in media marketing strategies. This role requires a visionary leader who can craft compelling campaigns, engage high-net-worth clients, and collaborate with travel agencies, corporate clients, and online platforms to maximize bookings and brand presence.\r\n\r\nKey Responsibilities:\r\n• Develop and execute innovative sales and marketing strategies to promote our luxury holiday destinations.\r\n• Build and maintain strong relationships with travel agencies, tour operators, corporate clients, and high-end travelers.\r\n• Manage and optimize digital marketing campaigns, including SEO, PPC, social media, and influencer partnerships.\r\n• Oversee content creation for websites, blogs, brochures, and media channels to ensure brand consistency and engagement.\r\n• Develops and implements new sales strategies, tactics and action plans for account base.\r\n• Develop strategic partnerships with airlines, hotels, and other industry stakeholders to enhance service offerings.\r\n• Lead targeted sales efforts, including B2B and B2C sales, luxury travel exhibitions, and private client networking events.\r\n• Analyze market trends, competitor activities, and customer preferences to refine sales strategies.\r\n• Monitor and report on sales performance, return on investment ROI, and marketing effectiveness.\r\n• Ensure seamless customer experience from inquiry to booking, enhancing guest satisfaction and retention.\r\n\r\nRequirements\r\n\r\nKey Qualifications:\r\n• Bachelor\'s degree in Marketing, Business, Hospitality, or a related field.\r\n• Proven experience in marketing and selling luxury travel packages with a strong network in the travel industry.\r\n• 3 to 5 years of experience in a similar role within the hospitality space or high-end tours and travel companies.\r\n• Expertise in digital marketing, brand management, and media outreach.\r\n• Strong negotiation, presentation, and relationship-building skills.\r\n• Ability to analyze data and market trends to develop competitive strategies.\r\n• Proficiency in CRM software, online booking platforms, and digital advertising tools.\r\n• Experience in working with tours and travel companies.\r\n• Exceptional communication and leadership skills, with a passion for luxury travel.\r\n• Experience in working with international clients and understanding the luxury travel market.', 'Hospitality & Tourism', 'Embu', '10000ksh', 'internship', '2025-04-02 09:27:20', 'digital advertising, digital marketing, brand management'),
(35, 'Pharmaceutical Technologist,', 2, 'Responsibilities\r\n• Receive, verify prescriptions and dispense drugs in a timely manner within approved standards and procedures.\r\n• Contact the physician immediately for inaccuracy and illegibility in a prescription order, document errors and communicate them to the nursing and pharmacy staff\r\n• Verify expiry dates of drugs prior to dispensing medication to patients/customers.\r\n• Check that every label placed on the medications contains the correct patient name, drug, quantity and directions.\r\n• Compound extemporaneous preparations and mix certain intravenous medications as per laid down procedures.\r\n• Counsel patients on drug administration and use of devices for optimum wellness and recovery.\r\nRequirements\r\n• Diploma in Pharmaceutical Technology from a recognized institution\r\n• Practicing License from the Pharmacy and Poisons Board.\r\n• 1 year working experience in a busy facility, preferably a hospital\r\n• Computer literate\r\n• Able to communicate with medical professionals\r\n• Able to work with a team of people from various backgrounds and training\r\n• Excellent customer service skills and empathetic to patients of all ages\r\n• Good interpersonal skills\r\n• Culturally sensitive\r\n• Able to keep up with pharmaceutical developments and Continuous Medical Education programmes.', 'Healthcare & Medical', 'Nairobi', '20000-50000', 'part-time', '2025-04-09 04:33:51', 'computer skills, pharmaceutical'),
(36, 'Pharmaceutical Technologist,', 2, 'Responsibilities\r\n• Receive, verify prescriptions and dispense drugs in a timely manner within approved standards and procedures.\r\n• Contact the physician immediately for inaccuracy and illegibility in a prescription order, document errors and communicate them to the nursing and pharmacy staff\r\n• Verify expiry dates of drugs prior to dispensing medication to patients/customers.\r\n• Check that every label placed on the medications contains the correct patient name, drug, quantity and directions.\r\n• Compound extemporaneous preparations and mix certain intravenous medications as per laid down procedures.\r\n• Counsel patients on drug administration and use of devices for optimum wellness and recovery.\r\nRequirements\r\n• Diploma in Pharmaceutical Technology from a recognized institution\r\n• Practicing License from the Pharmacy and Poisons Board.\r\n• 1 year working experience in a busy facility, preferably a hospital\r\n• Computer literate\r\n• Able to communicate with medical professionals\r\n• Able to work with a team of people from various backgrounds and training\r\n• Excellent customer service skills and empathetic to patients of all ages\r\n• Good interpersonal skills\r\n• Culturally sensitive\r\n• Able to keep up with pharmaceutical developments and Continuous Medical Education programmes.', 'Healthcare & Medical', 'Nairobi', '20000-50000', 'part-time', '2025-04-09 04:33:51', 'computer skills, pharmaceutical');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message_notifications`
--

CREATE TABLE `message_notifications` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `notified` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `user_type` varchar(50) NOT NULL DEFAULT 'seeker',
  `approved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `email`, `password`, `first_name`, `last_name`, `user_type`, `approved`) VALUES
(3, 'edwinbaro@gmail.com', '$2y$10$5T2tVuCckCdVUzI6P7uCVORVZxFVNHJey3o29PfiF0lxSVsxMtryO', 'Edwin', 'Andrew', 'seeker', 1),
(5, 'juniormorias@gmail.com', '$2y$10$gOJlm39M8S4r0hjU6V4SO.ah8N14XcaKYGv1LJqVZz5z5OkHWGkYq', 'junior', 'moriasi', 'seeker', 0),
(6, 'fred123@gmail.com', '$2y$10$K6/3KlW44Fq3XwwqhdNPEuxrUa4ys.2HXkoCwp6P8IRNGj73tlzaG', 'fred', 'ouma', 'seeker', 0);

-- --------------------------------------------------------

--
-- Table structure for table `student_preferences`
--

CREATE TABLE `student_preferences` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `preferred_categories` varchar(255) DEFAULT NULL,
  `preferred_location` varchar(255) DEFAULT NULL,
  `salary_range` varchar(50) DEFAULT NULL,
  `job_type` enum('Full-time','Part-time','Internship','Freelance') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_profiles`
--

CREATE TABLE `student_profiles` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `employment_availability` varchar(255) DEFAULT NULL,
  `about_me` text DEFAULT NULL,
  `work_experience` text DEFAULT NULL,
  `education` text DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `preferred_categories` varchar(255) DEFAULT NULL,
  `preferred_location` varchar(255) DEFAULT NULL,
  `salary_range` varchar(50) DEFAULT NULL,
  `job_type` enum('Full-time','Part-time','Internship','Freelance') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_profiles`
--

INSERT INTO `student_profiles` (`id`, `student_id`, `employment_availability`, `about_me`, `work_experience`, `education`, `skills`, `created_at`, `updated_at`, `preferred_categories`, `preferred_location`, `salary_range`, `job_type`) VALUES
(3, 3, 'immediately, I am actively applying', '', '', '', 'physician, computer  skills', '2025-03-31 16:24:31', '2025-04-01 14:13:43', 'Healthcare & Medical (Nursing Assistant, Medical Research, Pharmacy)', 'Nairobi', '20000-50000', 'Internship'),
(4, 5, 'immediately, I am actively applying', 'Am a student at Technical univesity of Kenya', 'none', 'Diploma in Mechanical engineering', 'Electromechanical Engineering, Mechanical Engineer..', '2025-04-01 15:15:16', '2025-04-01 15:15:16', 'Engineering & Technical Jobs (Mechanical, Electrical, Civil Engineering)', 'Mombasa', '20000-50000', 'Internship'),
(5, 6, 'immediately, I am actively applying', 'am a hardworking ', 'Kmtc', '', 'computer skills, pharmaceuticals', '2025-04-09 04:40:02', '2025-04-09 04:52:26', 'Healthcare & Medical (Nursing Assistant, Medical Research, Pharmacy)', 'Nairobi', '20000-50000', 'Part-time');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('student','employer') NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `website` varchar(150) DEFAULT NULL,
  `num_employees` varchar(20) DEFAULT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `company_type` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `county` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `approved` tinyint(1) DEFAULT 0,
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `user_type`, `first_name`, `last_name`, `company_name`, `phone`, `website`, `num_employees`, `industry`, `company_type`, `address`, `county`, `description`, `approved`, `profile_picture`) VALUES
(1, 'paimosi@gmail.com', '$2y$10$qNVeor2qthvy/OQMhg1rLer.kly4BGykXrbAMhbD8zkSINZhXIt2W', 'employer', 'pilot', 'mosigo', 'Paimosi limited', '+254 793755280', 'www.paimosi.ac.ke', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL),
(2, 'theandrew@gmail.com', '$2y$10$OeN8CsfWzTVZ/1aKD4s4WewKRP5qPKfdVKLUcU7EbSUnzeRwlPT9y', 'employer', 'makase', 'more', 'makase limited enterprise', '+254 793755280', 'www.paimosi.ac.ke', NULL, 'Healthcare / Medical', 'Recruiting Firm', '1432', 'Nairobi', 'we value intergrity', 1, NULL),
(3, 'moifam@gmail.com', '$2y$10$t/2Cll1UOt98tMjkFxtzYOy3HZ2IDsXUh8OzO7z/zexs/KnTlkL06', 'employer', 'Andrew', 'Okemwa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_id` (`job_id`),
  ADD KEY `fk_student` (`student_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_fk` (`employer_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `fk_sender_id` (`sender_id`);

--
-- Indexes for table `message_notifications`
--
ALTER TABLE `message_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `message_id` (`message_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `student_preferences`
--
ALTER TABLE `student_preferences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message_notifications`
--
ALTER TABLE `message_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `student_preferences`
--
ALTER TABLE `student_preferences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `student_profiles`
--
ALTER TABLE `student_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `users_fk` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_sender_id` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_notifications`
--
ALTER TABLE `message_notifications`
  ADD CONSTRAINT `message_notifications_ibfk_1` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `message_notifications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_preferences`
--
ALTER TABLE `student_preferences`
  ADD CONSTRAINT `student_preferences_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD CONSTRAINT `student_profiles_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
