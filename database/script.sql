--
-- Database: `gta`
--

CREATE DATABASE IF NOT EXISTS `gta` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gta`;

-- --------------------------------------------------------

DROP TABLE IF EXISTS `tp6_task_resource`;
DROP TABLE IF EXISTS `tp6_task`;
DROP TABLE IF EXISTS `tp6_user_story`;
DROP TABLE IF EXISTS `tp6_sprint`;
DROP TABLE IF EXISTS `tp6_resource`;

-- --------------------------------------------------------

--
-- Table structure for table `tp6_resource`
--

CREATE TABLE IF NOT EXISTS `tp6_resource` (
  `id_resource` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id_resource`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tp6_sprint`
--

CREATE TABLE IF NOT EXISTS `tp6_sprint` (
  `id_sprint` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_sprint`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tp6_user_story`
--

CREATE TABLE IF NOT EXISTS `tp6_user_story` (
  `id_user_story` int NOT NULL AUTO_INCREMENT,
  `description` text NOT NULL,
  PRIMARY KEY (`id_user_story`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tp6_task`
--

CREATE TABLE IF NOT EXISTS `tp6_task` (
  `id_task` int NOT NULL AUTO_INCREMENT,
  `title` varchar(50) NOT NULL,
  `description` text NULL,
  `status` enum('Nouveau','En cours','A tester','Terminé') NOT NULL DEFAULT 'Nouveau',
  `id_user_story` INT NULL,
  `id_sprint` INT NULL,
  PRIMARY KEY (`id_task`),
  FOREIGN KEY(`id_user_story`) REFERENCES tp6_user_story(`id_user_story`),
  FOREIGN KEY(`id_sprint`) REFERENCES tp6_sprint(`id_sprint`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tp6_task_resource`
--

CREATE TABLE IF NOT EXISTS `tp6_task_resource` (
  `id_task` INT NOT NULL,
  `id_resource` INT NOT NULL,
  PRIMARY KEY(`id_task`, `id_resource`),
  FOREIGN KEY(`id_task`) REFERENCES tp6_task(id_task),
  FOREIGN KEY(`id_resource`) REFERENCES tp6_resource(`id_resource`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
