-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.0.30 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Volcando datos para la tabla prueba_colegio.asistencias_docentes: ~0 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.asistencias_estudiantes: ~0 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.cursos: ~18 rows (aproximadamente)
-- Cursos Migrados 

-- Volcando datos para la tabla prueba_colegio.curso_materia: ~210 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.docentes: ~31 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.estudiantes: ~602 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.failed_jobs: ~0 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.horarios_libres: ~0 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.item_inventario: ~0 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.materias: ~11 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.migrations: ~0 rows (aproximadamente)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
	(3, '2014_10_12_100000_create_password_resets_table', 1),
	(4, '2019_08_19_000000_create_failed_jobs_table', 1),
	(5, '2019_12_14_000001_create_personal_access_tokens_table', 1);

-- Volcando datos para la tabla prueba_colegio.notas: ~0 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.password_resets: ~0 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.password_reset_tokens: ~0 rows (aproximadamente)
INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
	('alex@gmail.com', '$2y$12$OgftakQQgbSgBCpIWcasbeVb1rZF5OL56be4UQC8bhagRBe2V56Fe', '2025-05-21 15:23:53');

-- Volcando datos para la tabla prueba_colegio.personal_access_tokens: ~0 rows (aproximadamente)

-- Volcando datos para la tabla prueba_colegio.roles: ~5 rows (aproximadamente)
INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
	(1, 'admin', '2025-05-15 03:43:57', '2025-05-15 03:43:57'),
	(2, 'directora', '2025-05-15 03:43:57', '2025-05-15 03:43:57'),
	(3, 'secretaria', '2025-05-15 03:43:57', '2025-05-15 03:43:57'),
	(4, 'regente', '2025-05-15 03:43:57', '2025-05-15 03:43:57'),
	(5, 'profesor', '2025-05-15 03:43:57', '2025-05-20 04:45:38');

-- Volcando datos para la tabla prueba_colegio.users: ~5 rows (aproximadamente)
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(2, 1, 'alex', 'alex@gmail.com', NULL, '$2y$12$3ykB9UUejTn.EWEIlBAA3.c6EeD39Eq4dty.S5ewhP1vo7nj5emYS', NULL, '2025-05-15 19:18:48', '2025-06-05 16:12:59'),
	(3, 2, 'directoraprueba', 'directoraprueba@gmail.com', NULL, '$2y$12$XakDZO9nj9oAs7WNavINxub1IAF9WTg0nclXPr9.2lxzh9tctVBNy', NULL, '2025-05-15 19:57:14', '2025-06-05 16:14:21'),
	(4, 4, 'regenteprueba', 'regenteprueba@gmail.com', NULL, '$2y$12$fpDVONEkAg2NQyry51d0bemBymasrkksZPwbEu4q/U8xFx4ZGbL/a', NULL, '2025-05-15 19:57:43', '2025-06-05 16:15:42'),
	(5, 3, 'secretariaprueba', 'secretariaprueba@gmail.com', NULL, '$2y$12$ER9G6EZTLyBB7fGKWySs3uwlDpsaeMa6/isk/8TtCJTBmq0i2BPuK', NULL, '2025-05-15 19:58:12', '2025-06-05 16:15:54'),
	(9, 5, 'docenteprueba', 'docenteprueba@gmail.com', NULL, '$2y$12$Usu4r2Thz0JjnuDg8sC2YuIX14KGLZ8.zvQ0Om87YEId49FglBAB6', NULL, '2025-06-05 16:18:11', '2025-06-05 16:18:11');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
