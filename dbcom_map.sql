-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 28, 2026 at 06:40 PM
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
-- Database: `dbcom_map`
--

-- --------------------------------------------------------

--
-- Table structure for table `assessments`
--

CREATE TABLE `assessments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_ik` double NOT NULL,
  `category` varchar(255) NOT NULL,
  `strongest_dimension` varchar(255) DEFAULT NULL,
  `weakest_dimension` varchar(255) DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assessments`
--

INSERT INTO `assessments` (`id`, `user_id`, `total_ik`, `category`, `strongest_dimension`, `weakest_dimension`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 36.4, 'beginner', 'Analisis Kebutuhan', 'Pemeliharaan & DevOps', '2025-10-15 03:00:00', '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(2, 1, 41.8, 'intermediate', 'Analisis Kebutuhan', 'Terminologi Teknis China', '2026-01-08 07:30:00', '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(3, 1, 47.2, 'intermediate', 'Implementasi & Pemrograman', 'Pemeliharaan & DevOps', '2026-03-20 02:15:00', '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(4, 1, 52.5, 'intermediate', 'Implementasi & Pemrograman', 'Terminologi Teknis China', '2026-05-12 09:45:00', '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(5, 3, 49.41, 'intermediate', 'Perancangan Sistem', 'Implementasi & Pemrograman', '2026-06-28 06:20:02', '2026-06-28 06:20:02', '2026-06-28 06:20:02');

-- --------------------------------------------------------

--
-- Table structure for table `assessment_scores`
--

CREATE TABLE `assessment_scores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `assessment_id` bigint(20) UNSIGNED NOT NULL,
  `dimension_id` bigint(20) UNSIGNED NOT NULL,
  `score` double NOT NULL,
  `gap_percentage` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assessment_scores`
--

INSERT INTO `assessment_scores` (`id`, `assessment_id`, `dimension_id`, `score`, `gap_percentage`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 50, -37.5, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(2, 1, 2, 40, -50, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(3, 1, 3, 45, -47.1, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(4, 1, 4, 35, -56.3, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(5, 1, 5, 20, -75, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(6, 1, 6, 15, -80, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(7, 2, 1, 57, -28.8, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(8, 2, 2, 48, -40, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(9, 2, 3, 52, -38.8, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(10, 2, 4, 40, -50, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(11, 2, 5, 28, -65, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(12, 2, 6, 18, -76, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(13, 3, 1, 62, -22.5, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(14, 3, 2, 55, -31.3, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(15, 3, 3, 60, -29.4, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(16, 3, 4, 48, -40, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(17, 3, 5, 32, -60, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(18, 3, 6, 25, -66.7, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(19, 4, 1, 65.5, -18.1, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(20, 4, 2, 62, -22.5, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(21, 4, 3, 70.5, -17.1, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(22, 4, 4, 56, -30, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(23, 4, 5, 53, -33.8, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(24, 4, 6, 41, -45.3, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(25, 5, 1, 48.21, -39.7, '2026-06-28 06:20:02', '2026-06-28 06:20:02'),
(26, 5, 2, 51.79, -35.3, '2026-06-28 06:20:02', '2026-06-28 06:20:02'),
(27, 5, 3, 50, -41.2, '2026-06-28 06:20:02', '2026-06-28 06:20:02'),
(28, 5, 4, 48.21, -39.7, '2026-06-28 06:20:02', '2026-06-28 06:20:02'),
(29, 5, 5, 50, -37.5, '2026-06-28 06:20:02', '2026-06-28 06:20:02'),
(30, 5, 6, 48.21, -35.7, '2026-06-28 06:20:02', '2026-06-28 06:20:02');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dimensions`
--

CREATE TABLE `dimensions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `weight` double NOT NULL,
  `industry_standard` int(11) NOT NULL,
  `item_count` int(11) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dimensions`
--

INSERT INTO `dimensions` (`id`, `name`, `slug`, `description`, `weight`, `industry_standard`, `item_count`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Analisis Kebutuhan', 'analisis', 'Kemampuan mengidentifikasi, menganalisis, dan mendokumentasikan kebutuhan perangkat lunak dari stakeholder.', 0.15, 80, 14, 1, '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(2, 'Perancangan Sistem', 'perancangan', 'Kemampuan merancang arsitektur, basis data, dan antarmuka sistem perangkat lunak.', 0.17, 80, 14, 2, '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(3, 'Implementasi & Pemrograman', 'implementasi', 'Kemampuan menulis kode, menerapkan algoritma, dan menggunakan framework pengembangan modern.', 0.2, 85, 15, 3, '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(4, 'Pengujian Perangkat Lunak', 'pengujian', 'Kemampuan merancang dan menjalankan pengujian perangkat lunak secara sistematis.', 0.18, 80, 14, 4, '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(5, 'Pemeliharaan & DevOps', 'devops', 'Kemampuan mengelola deployment, monitoring, CI/CD pipeline, dan pemeliharaan sistem.', 0.13, 80, 14, 5, '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(6, 'Terminologi Teknis China', 'china-tech', 'Ekosistem teknologi China: WeChat Mini-Program, Dubbo, Yunxiao, Alibaba Cloud, dll.', 0.17, 75, 14, 6, '2026-06-26 02:36:43', '2026-06-26 02:36:43');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_01_01_000001_create_dimensions_table', 1),
(5, '2025_01_01_000002_create_questions_table', 1),
(6, '2025_01_01_000003_create_assessments_table', 1),
(7, '2025_01_01_000004_create_assessment_scores_table', 1),
(8, '2025_01_01_000005_create_recommendations_table', 1),
(9, '2026_06_28_083915_add_avatar_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dimension_id` bigint(20) UNSIGNED NOT NULL,
  `order` int(11) NOT NULL,
  `text` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `dimension_id`, `order`, `text`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Saya mampu mengidentifikasi stakeholder utama dalam proyek perangkat lunak.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(2, 1, 2, 'Saya mampu melakukan wawancara kebutuhan (requirements elicitation) dengan pengguna akhir.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(3, 1, 3, 'Saya memahami perbedaan antara kebutuhan fungsional dan non-fungsional.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(4, 1, 4, 'Saya mampu membuat dokumen Software Requirements Specification (SRS).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(5, 1, 5, 'Saya mampu menggunakan teknik Use Case Diagram untuk memodelkan kebutuhan.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(6, 1, 6, 'Saya memahami konsep User Story dan Acceptance Criteria dalam Agile.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(7, 1, 7, 'Saya mampu melakukan analisis kelayakan (feasibility analysis) proyek.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(8, 1, 8, 'Saya mampu memprioritaskan kebutuhan menggunakan metode MoSCoW atau serupa.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(9, 1, 9, 'Saya memahami teknik prototyping untuk validasi kebutuhan.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(10, 1, 10, 'Saya mampu mengelola perubahan kebutuhan (requirements change management).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(11, 1, 11, 'Saya mampu menggunakan tools manajemen kebutuhan seperti JIRA atau Trello.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(12, 1, 12, 'Saya memahami konsep traceability matrix untuk melacak kebutuhan.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(13, 1, 13, 'Saya mampu menganalisis kebutuhan keamanan dan privasi sistem.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(14, 1, 14, 'Saya mampu membuat Business Process Model menggunakan BPMN atau flowchart.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(15, 2, 1, 'Saya mampu merancang arsitektur perangkat lunak (monolithic, microservices, SOA).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(16, 2, 2, 'Saya memahami dan mampu menerapkan Design Pattern (Singleton, Factory, Observer, dll.).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(17, 2, 3, 'Saya mampu membuat Entity-Relationship Diagram (ERD) untuk desain database.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(18, 2, 4, 'Saya mampu merancang RESTful API dengan endpoint yang terstruktur.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(19, 2, 5, 'Saya memahami prinsip SOLID dalam perancangan berorientasi objek.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(20, 2, 6, 'Saya mampu membuat Class Diagram dan Sequence Diagram menggunakan UML.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(21, 2, 7, 'Saya mampu merancang skema database relasional yang ternormalisasi.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(22, 2, 8, 'Saya memahami konsep Domain-Driven Design (DDD).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(23, 2, 9, 'Saya mampu merancang antarmuka pengguna (UI/UX) yang user-friendly.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(24, 2, 10, 'Saya memahami konsep caching strategy (Redis, Memcached) dalam desain sistem.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(25, 2, 11, 'Saya mampu merancang sistem dengan skalabilitas horizontal dan vertikal.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(26, 2, 12, 'Saya memahami konsep event-driven architecture.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(27, 2, 13, 'Saya mampu membuat wireframe dan mockup menggunakan tools desain.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(28, 2, 14, 'Saya memahami prinsip Clean Architecture dan layered architecture.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(29, 3, 1, 'Saya menguasai minimal satu bahasa pemrograman backend (Java, Python, PHP, Go, dll.).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(30, 3, 2, 'Saya menguasai minimal satu bahasa/framework frontend (React, Vue, Angular, dll.).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(31, 3, 3, 'Saya mampu mengimplementasikan operasi CRUD lengkap pada aplikasi web.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(32, 3, 4, 'Saya memahami dan mampu menerapkan konsep OOP (Encapsulation, Inheritance, Polymorphism).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(33, 3, 5, 'Saya mampu menggunakan version control system (Git) secara efektif.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(34, 3, 6, 'Saya mampu mengimplementasikan autentikasi dan otorisasi (OAuth, JWT, Session).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(35, 3, 7, 'Saya memahami konsep asynchronous programming dan callback/promise/async-await.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(36, 3, 8, 'Saya mampu mengimplementasikan koneksi database menggunakan ORM (Eloquent, Hibernate, dll.).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(37, 3, 9, 'Saya mampu menulis kode yang bersih, terdokumentasi, dan mengikuti coding standards.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(38, 3, 10, 'Saya mampu mengimplementasikan error handling dan logging yang baik.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(39, 3, 11, 'Saya memahami struktur data dan algoritma dasar (sorting, searching, tree, graph).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(40, 3, 12, 'Saya mampu menggunakan package manager (npm, composer, pip) dan dependency management.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(41, 3, 13, 'Saya mampu mengimplementasikan real-time communication (WebSocket, SSE).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(42, 3, 14, 'Saya memahami konsep containerization menggunakan Docker.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(43, 3, 15, 'Saya mampu melakukan code review dan refactoring kode legacy.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(44, 4, 1, 'Saya memahami perbedaan antara Unit Test, Integration Test, dan E2E Test.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(45, 4, 2, 'Saya mampu menulis unit test menggunakan framework testing (PHPUnit, JUnit, Jest, dll.).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(46, 4, 3, 'Saya memahami konsep Test-Driven Development (TDD).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(47, 4, 4, 'Saya mampu menggunakan tools automated testing (Selenium, Cypress, Playwright).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(48, 4, 5, 'Saya memahami teknik black-box dan white-box testing.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(49, 4, 6, 'Saya mampu melakukan performance testing dan load testing.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(50, 4, 7, 'Saya memahami konsep code coverage dan mampu menganalisis hasilnya.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(51, 4, 8, 'Saya mampu membuat test plan dan test case yang komprehensif.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(52, 4, 9, 'Saya memahami konsep regression testing dan smoke testing.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(53, 4, 10, 'Saya mampu menggunakan tools bug tracking untuk melaporkan dan melacak defect.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(54, 4, 11, 'Saya mampu melakukan security testing dasar (SQL injection, XSS, CSRF).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(55, 4, 12, 'Saya memahami konsep mocking dan stubbing dalam pengujian.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(56, 4, 13, 'Saya mampu melakukan API testing menggunakan Postman atau tools serupa.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(57, 4, 14, 'Saya memahami konsep Continuous Testing dalam pipeline CI/CD.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(58, 5, 1, 'Saya mampu melakukan deployment aplikasi ke server production.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(59, 5, 2, 'Saya memahami konsep CI/CD pipeline dan mampu mengkonfigurasinya.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(60, 5, 3, 'Saya mampu menggunakan tools monitoring (Prometheus, Grafana, New Relic).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(61, 5, 4, 'Saya memahami konsep Infrastructure as Code (Terraform, Ansible).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(62, 5, 5, 'Saya mampu mengelola server Linux dan melakukan administrasi sistem dasar.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(63, 5, 6, 'Saya memahami konsep cloud computing (AWS, GCP, Azure) dan layanannya.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(64, 5, 7, 'Saya mampu mengkonfigurasi reverse proxy dan load balancer (Nginx, HAProxy).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(65, 5, 8, 'Saya mampu mengelola database di production (backup, restore, migration).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(66, 5, 9, 'Saya memahami konsep Blue-Green Deployment dan Canary Release.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(67, 5, 10, 'Saya mampu melakukan troubleshooting dan debugging pada production environment.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(68, 5, 11, 'Saya memahami konsep container orchestration (Kubernetes, Docker Swarm).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(69, 5, 12, 'Saya mampu mengelola environment variables dan secrets management.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(70, 5, 13, 'Saya memahami konsep disaster recovery dan business continuity planning.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(71, 5, 14, 'Saya mampu mengimplementasikan centralized logging (ELK Stack, Graylog).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(72, 6, 1, 'Saya memahami konsep dan arsitektur WeChat Mini-Program (微信小程序).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(73, 6, 2, 'Saya mampu mengembangkan atau memodifikasi WeChat Mini-Program.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(74, 6, 3, 'Saya memahami arsitektur microservice framework Dubbo (Apache Dubbo).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(75, 6, 4, 'Saya mampu menggunakan atau mengkonfigurasi layanan berbasis Dubbo.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(76, 6, 5, 'Saya memahami ekosistem Alibaba Cloud (Aliyun/阿里云) dan layanan utamanya.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(77, 6, 6, 'Saya mampu menggunakan platform DevOps Yunxiao (云效) untuk CI/CD.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(78, 6, 7, 'Saya memahami konsep Alipay Mini-Program dan perbedaannya dengan WeChat.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(79, 6, 8, 'Saya memahami arsitektur dan penggunaan framework Spring Cloud Alibaba.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(80, 6, 9, 'Saya mampu menggunakan Nacos untuk service discovery dan konfigurasi.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(81, 6, 10, 'Saya memahami konsep dan penggunaan message queue RocketMQ.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(82, 6, 11, 'Saya memahami terminologi pengembangan di ekosistem Tencent Cloud.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(83, 6, 12, 'Saya mampu menggunakan Ant Design atau WeUI untuk frontend development.', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(84, 6, 13, 'Saya memahami regulasi dan standar keamanan data di China (PIPL/个人信息保护法).', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(85, 6, 14, 'Saya memahami perbedaan ekosistem tech stack China vs. Western dalam konteks SDLC.', '2026-06-26 02:36:43', '2026-06-26 02:36:43');

-- --------------------------------------------------------

--
-- Table structure for table `recommendations`
--

CREATE TABLE `recommendations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dimension_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(255) NOT NULL DEFAULT 'star',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recommendations`
--

INSERT INTO `recommendations` (`id`, `dimension_id`, `title`, `description`, `icon`, `created_at`, `updated_at`) VALUES
(1, 1, 'Pelajari Teknik Requirements Elicitation', 'Ikuti kursus online tentang Business Analysis dan teknik wawancara stakeholder untuk meningkatkan kemampuan analisis kebutuhan.', 'clipboard-list', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(2, 1, 'Praktikkan User Story Mapping', 'Gunakan tools seperti Miro atau FigJam untuk membuat User Story Map dari proyek nyata.', 'map', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(3, 1, 'Buat Portfolio SRS', 'Dokumentasikan minimal 3 proyek dengan SRS lengkap menggunakan standar IEEE 830.', 'document-text', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(4, 2, 'Kuasai Design Patterns', 'Pelajari buku \"Head First Design Patterns\" dan implementasikan setiap pattern dalam proyek kecil.', 'puzzle-piece', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(5, 2, 'Latihan Merancang System Design', 'Ikuti platform seperti SystemDesignPrimer di GitHub untuk berlatih merancang sistem berskala besar.', 'server', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(6, 2, 'Bangun RESTful API dari Nol', 'Buat API lengkap dengan dokumentasi Swagger/OpenAPI untuk portofolio.', 'code-bracket', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(7, 3, 'Kontribusi ke Open Source', 'Berkontribusi ke proyek open source di GitHub untuk meningkatkan keterampilan kolaborasi dan coding.', 'globe-alt', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(8, 3, 'Ikuti Coding Challenge Harian', 'Selesaikan tantangan di LeetCode atau HackerRank untuk mengasah algoritma dan struktur data.', 'academic-cap', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(9, 3, 'Bangun Full-Stack Project', 'Buat aplikasi full-stack lengkap dengan frontend, backend, database, dan deployment.', 'rocket-launch', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(10, 4, 'Terapkan TDD pada Proyek Baru', 'Mulai proyek baru dengan pendekatan Test-Driven Development untuk membangun kebiasaan testing.', 'shield-check', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(11, 4, 'Pelajari Automation Testing', 'Kuasai Cypress atau Playwright untuk E2E testing dan integrasikan ke pipeline CI/CD.', 'cog', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(12, 4, 'Buat Test Plan Komprehensif', 'Dokumentasikan test strategy lengkap untuk proyek portofolio dengan coverage > 80%.', 'document-check', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(13, 5, 'Setup Pipeline CI/CD', 'Buat pipeline CI/CD menggunakan GitHub Actions atau GitLab CI untuk proyek personal.', 'arrow-path', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(14, 5, 'Pelajari Docker & Kubernetes', 'Containerize aplikasi dengan Docker dan deploy ke Kubernetes cluster (minikube).', 'cube', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(15, 5, 'Praktikkan Cloud Deployment', 'Deploy aplikasi ke AWS/GCP/Azure menggunakan layanan managed dan dokumentasikan prosesnya.', 'cloud', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(16, 6, 'Pelajari WeChat Mini-Program', 'Ikuti dokumentasi resmi WeChat dan buat Mini-Program sederhana menggunakan WXML dan WXSS.', 'device-phone-mobile', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(17, 6, 'Eksplorasi Ekosistem Alibaba Cloud', 'Daftar akun Alibaba Cloud gratis dan coba layanan utama seperti ECS, OSS, dan Yunxiao.', 'cloud', '2026-06-26 02:36:43', '2026-06-26 02:36:43'),
(18, 6, 'Setup Pipeline CI/CD dengan Yunxiao', 'Konfigurasi pipeline deployment otomatis menggunakan platform Yunxiao (云效).', 'arrow-path', '2026-06-26 02:36:43', '2026-06-26 02:36:43');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('qKYwm89os8nANZscbNm36GwWCmZ8Daqh3PUP0ff8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTnVVZ3hYT1BMVnRtZ0hWYUdGNkJvZUd0QnFvdnBkc1lSc000OTl0VCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJsYW5kaW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782652599),
('TSY2EtHaSBQyZ6JmYecKrTIb35U28OH33GW6cTjr', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOTlQMmNJVXd2Sk9yajM1QVpybXVjUXl0eDB1ZkZMRXZGTkhIWWhhMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJsYW5kaW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mzt9', 1782659101),
('uNMZsJmBS8Md5ZHn8eiTlqRpwnremRqbbc5JGAWL', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWWhRQTBqWTZLaGx3dWR4d2tsTVBlMVBIQzhVSjJ3YmRna3lEZ3ZKNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJsYW5kaW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782652598);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'Mahasiswa',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `avatar`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Ayu Ramadhani', 'ayu@compmap.test', NULL, '$2y$12$Nwx9jFU5C.g1N9H.xB2WP.KbCEZ4NjpqtpJo6EFciWqXSxTS4e9IC', NULL, 'Mahasiswa', NULL, '2026-06-26 02:36:44', '2026-06-26 02:36:44'),
(3, 'Samalona Simanjuntak', 'samalonasimanjuntak2697@gmail.com', NULL, '$2y$12$rV.H25dDe6XfHTSqB2Rs1u9aCT08RHL0NgVo0JwbF/e8.SuwtNlAi', 'avatars/jk1tVdXNhAFHRbe1tQ6yibEI3Stk377wa763nWlt.png', 'Mahasiswa', NULL, '2026-06-28 01:34:22', '2026-06-28 01:43:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assessments`
--
ALTER TABLE `assessments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assessments_user_id_foreign` (`user_id`);

--
-- Indexes for table `assessment_scores`
--
ALTER TABLE `assessment_scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assessment_scores_assessment_id_foreign` (`assessment_id`),
  ADD KEY `assessment_scores_dimension_id_foreign` (`dimension_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `dimensions`
--
ALTER TABLE `dimensions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dimensions_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `questions_dimension_id_foreign` (`dimension_id`);

--
-- Indexes for table `recommendations`
--
ALTER TABLE `recommendations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recommendations_dimension_id_foreign` (`dimension_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assessments`
--
ALTER TABLE `assessments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `assessment_scores`
--
ALTER TABLE `assessment_scores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `dimensions`
--
ALTER TABLE `dimensions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `recommendations`
--
ALTER TABLE `recommendations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assessments`
--
ALTER TABLE `assessments`
  ADD CONSTRAINT `assessments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assessment_scores`
--
ALTER TABLE `assessment_scores`
  ADD CONSTRAINT `assessment_scores_assessment_id_foreign` FOREIGN KEY (`assessment_id`) REFERENCES `assessments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assessment_scores_dimension_id_foreign` FOREIGN KEY (`dimension_id`) REFERENCES `dimensions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_dimension_id_foreign` FOREIGN KEY (`dimension_id`) REFERENCES `dimensions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recommendations`
--
ALTER TABLE `recommendations`
  ADD CONSTRAINT `recommendations_dimension_id_foreign` FOREIGN KEY (`dimension_id`) REFERENCES `dimensions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
