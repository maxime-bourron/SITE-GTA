--
-- Database: `gta`
--

USE `gta`;

-- --------------------------------------------------------

--
-- Dumping data for table `tp6_resource`
--

INSERT INTO `tp6_resource` (`id_resource`, `name`, `first_name`) VALUES
(1, 'Vance', 'Silas'),
(2, 'Durand', 'Paul'),
(3, 'Bertrant', 'Rémi'),
(4, 'Mcalister', 'Kévin'),
(5, 'Henry', 'Mathilde'),
(6, 'Didier', 'Marine'),
(7, 'Mortetti', 'Romain'),
(8, 'Vance', 'Silace'),
(9, 'Ryze', 'Maz'),
(10, 'McCharty', 'Josh');

-- --------------------------------------------------------

--
-- Dumping data for table `tp6_sprint`
--

INSERT INTO `tp6_sprint` (`id_sprint`, `name`, `start_date`, `end_date`, `is_archived`) VALUES
(1, 'Compréhension', '2026-10-22', '2026-10-26', 0),
(2, 'Développement', '2026-10-27', '2026-10-31', 0),
(3, 'Phase de test', '2026-11-01', '2026-11-04', 0),
(4, 'Phase de rendu', '2026-11-04', '2026-11-05', 0),
(5, 'Analyse', '2026-09-01', '2026-09-10', 1),
(6, 'Production', '2026-09-20', '2026-09-25', 1),
(7, 'Dev', '2026-09-10', '2026-09-20', 1),
(8, 'Commercialisation', '2026-09-25', '2026-09-30', 1),
(9, 'Recrutement', '2025-10-22', '2025-10-26', 1),
(10, 'Licenciement', '2025-10-27', '2025-10-31', 1);

-- --------------------------------------------------------

--
-- Dumping data for table `tp6_user_story`
--

INSERT INTO `tp6_user_story` (`id_user_story`, `description`) VALUES
(1, 'Le client veut une gestion complète des tâches'),
(2, 'Le client veut une gestion complète des user stories'),
(3, 'Le client veut une gestion complète des sprints'),
(4, 'Le client veut une gestion des tâches via un workflow visuel'),
(5, 'Le client veut une gestion de connexion'),
(6, 'Le client veut de la documentation'),
(7, 'Le client veut la gestion des ressources humaines'),
(8, 'Le client veut une automatisation des fiches de paie'),
(9, 'Le client veut une gestion du temps par tâches'),
(10, 'Le client veut des notifications');

-- --------------------------------------------------------

--
-- Dumping data for table `tp6_task`
--

INSERT INTO `tp6_task` (`id_task`, `title`, `description`, `status`, `id_user_story`, `id_sprint`) VALUES
(1, 'Créer la BDD', NULL, 'Terminé', NULL, 1),
(2, 'Créer le jeu de test', NULL, 'En cours', NULL, 1),
(3, 'Création du projet', NULL, 'A tester', NULL, 2),
(4, 'Voir la liste des tâches', NULL, 'Nouveau', 1, 2),
(5, 'Voir la liste des user stories', NULL, 'Nouveau', 2, 2),
(6, 'Voir la liste des sprints', NULL, 'Nouveau', 3, 2),
(7, 'Ajouter une tâche', NULL, 'Nouveau', 1, 2),
(8, 'Ajouter une user story', NULL, 'Nouveau', 2, 2),
(9, 'Ajouter un sprint', NULL, 'Nouveau', 3, 2),
(10, 'Modifier une tâche', NULL, 'Nouveau', 1, 2),
(11, 'Modifier une user story', NULL, 'Nouveau', 2, 2),
(12, 'Modifier un sprint', NULL, 'Nouveau', 3, 2),
(13, 'Supprimer une tâche', NULL, 'Nouveau', 1, 2),
(14, 'Supprimer une user story', NULL, 'Nouveau', 2, 2),
(15, 'Archiver un sprint', NULL, 'Nouveau', 3, 2),
(16, 'Affecter des tâches à une user story', NULL, 'Nouveau', 2, 2),
(17, 'Affecter des tâches à un sprint', NULL, 'Nouveau', 3, 2),
(18, 'Voir le workflow', NULL, 'Nouveau', 4, 2),
(19, 'Modifier le statut d\'une tâche', NULL, 'Nouveau', 4, NULL),
(20, 'Système de navigation', NULL, 'Nouveau', NULL, NULL),
(21, 'Tester toutes les fonctionnalités', NULL, 'Nouveau', NULL, 3);

-- --------------------------------------------------------

--
-- Dumping data for table `tp6_task_resource`
--

INSERT INTO `tp6_task_resource` (`id_task`, `id_resource`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(21, 2);
