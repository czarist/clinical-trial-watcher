/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `alert_matches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alert_matches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `alert_id` bigint unsigned NOT NULL,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `clinical_trial_change_id` bigint unsigned DEFAULT NULL,
  `reason` varchar(255) NOT NULL,
  `notified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `alert_matches_clinical_trial_id_foreign` (`clinical_trial_id`),
  KEY `alert_matches_clinical_trial_change_id_foreign` (`clinical_trial_change_id`),
  KEY `alert_matches_alert_id_notified_at_index` (`alert_id`,`notified_at`),
  CONSTRAINT `alert_matches_alert_id_foreign` FOREIGN KEY (`alert_id`) REFERENCES `alerts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `alert_matches_clinical_trial_change_id_foreign` FOREIGN KEY (`clinical_trial_change_id`) REFERENCES `clinical_trial_changes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `alert_matches_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `alerts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alerts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `team_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `criteria` json NOT NULL,
  `frequency` varchar(255) NOT NULL DEFAULT 'daily',
  `notify_status_changes` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `ai_digest_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `ai_digest_frequency` varchar(255) NOT NULL DEFAULT 'weekly',
  `ai_digest_language` varchar(10) NOT NULL DEFAULT 'en',
  `last_notified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `alerts_user_id_foreign` (`user_id`),
  KEY `alerts_is_active_frequency_index` (`is_active`,`frequency`),
  KEY `alerts_team_id_foreign` (`team_id`),
  KEY `alerts_ai_digest_enabled_ai_digest_frequency_index` (`ai_digest_enabled`,`ai_digest_frequency`),
  CONSTRAINT `alerts_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `alerts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `change_summaries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `change_summaries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cache_key` varchar(64) NOT NULL,
  `clinical_trial_change_id` bigint unsigned NOT NULL,
  `language` varchar(10) NOT NULL,
  `prompt_version` varchar(40) NOT NULL,
  `model` varchar(255) DEFAULT NULL,
  `summary` text NOT NULL,
  `input_tokens` int unsigned DEFAULT NULL,
  `output_tokens` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `change_summaries_cache_key_unique` (`cache_key`),
  KEY `change_summaries_clinical_trial_change_id_foreign` (`clinical_trial_change_id`),
  CONSTRAINT `change_summaries_clinical_trial_change_id_foreign` FOREIGN KEY (`clinical_trial_change_id`) REFERENCES `clinical_trial_changes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_arm_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_arm_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `label` text NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `description` text,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_arm_groups_clinical_trial_id_foreign` (`clinical_trial_id`),
  CONSTRAINT `clinical_trial_arm_groups_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_changes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_changes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `import_run_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `previous_status` varchar(255) DEFAULT NULL,
  `new_status` varchar(255) DEFAULT NULL,
  `details` json DEFAULT NULL,
  `fingerprint` varchar(64) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clinical_trial_changes_fingerprint_unique` (`fingerprint`),
  KEY `clinical_trial_changes_import_run_id_type_index` (`import_run_id`,`type`),
  KEY `clinical_trial_changes_clinical_trial_id_created_at_index` (`clinical_trial_id`,`created_at`),
  CONSTRAINT `clinical_trial_changes_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE,
  CONSTRAINT `clinical_trial_changes_import_run_id_foreign` FOREIGN KEY (`import_run_id`) REFERENCES `import_runs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_collaborators`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_collaborators` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `class` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_collaborators_clinical_trial_id_foreign` (`clinical_trial_id`),
  CONSTRAINT `clinical_trial_collaborators_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_conditions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_conditions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `condition` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_conditions_clinical_trial_id_foreign` (`clinical_trial_id`),
  KEY `clinical_trial_conditions_condition_index` (`condition`),
  CONSTRAINT `clinical_trial_conditions_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_identifiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_identifiers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `scheme` varchar(20) NOT NULL,
  `value` varchar(100) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clinical_trial_identifiers_clinical_trial_id_scheme_value_unique` (`clinical_trial_id`,`scheme`,`value`),
  KEY `clinical_trial_identifiers_scheme_value_index` (`scheme`,`value`),
  CONSTRAINT `clinical_trial_identifiers_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_interventions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_interventions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `name` text NOT NULL,
  `description` text,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_interventions_clinical_trial_id_foreign` (`clinical_trial_id`),
  CONSTRAINT `clinical_trial_interventions_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_keywords`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_keywords` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `keyword` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_keywords_clinical_trial_id_foreign` (`clinical_trial_id`),
  KEY `clinical_trial_keywords_keyword_index` (`keyword`),
  CONSTRAINT `clinical_trial_keywords_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_links` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `linked_trial_id` bigint unsigned NOT NULL,
  `scheme` varchar(20) NOT NULL,
  `value` varchar(100) NOT NULL,
  `status` varchar(20) NOT NULL,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clinical_trial_links_clinical_trial_id_linked_trial_id_unique` (`clinical_trial_id`,`linked_trial_id`),
  KEY `clinical_trial_links_reviewed_by_foreign` (`reviewed_by`),
  KEY `clinical_trial_links_linked_trial_id_index` (`linked_trial_id`),
  KEY `clinical_trial_links_status_index` (`status`),
  CONSTRAINT `clinical_trial_links_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE,
  CONSTRAINT `clinical_trial_links_linked_trial_id_foreign` FOREIGN KEY (`linked_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE,
  CONSTRAINT `clinical_trial_links_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `facility` text,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `zip` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_locations_clinical_trial_id_foreign` (`clinical_trial_id`),
  KEY `clinical_trial_locations_country_index` (`country`),
  KEY `clinical_trial_locations_city_index` (`city`),
  CONSTRAINT `clinical_trial_locations_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_mesh_terms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_mesh_terms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `mesh_id` varchar(255) DEFAULT NULL,
  `term` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_mesh_terms_clinical_trial_id_foreign` (`clinical_trial_id`),
  KEY `clinical_trial_mesh_terms_term_index` (`term`),
  CONSTRAINT `clinical_trial_mesh_terms_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_outcomes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_outcomes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `type` varchar(255) NOT NULL,
  `measure` text NOT NULL,
  `description` text,
  `time_frame` text,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_outcomes_clinical_trial_id_foreign` (`clinical_trial_id`),
  CONSTRAINT `clinical_trial_outcomes_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_references`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_references` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `pmid` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `citation` text,
  `url` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_references_clinical_trial_id_foreign` (`clinical_trial_id`),
  CONSTRAINT `clinical_trial_references_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_secondary_ids`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_secondary_ids` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `secondary_id` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `domain` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `clinical_trial_secondary_ids_clinical_trial_id_foreign` (`clinical_trial_id`),
  CONSTRAINT `clinical_trial_secondary_ids_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trial_translations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trial_translations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinical_trial_id` bigint unsigned NOT NULL,
  `locale` varchar(8) NOT NULL,
  `source_hash` char(40) NOT NULL,
  `source_language` varchar(8) DEFAULT NULL,
  `same_language` tinyint(1) NOT NULL DEFAULT '0',
  `fields` json DEFAULT NULL,
  `translator` varchar(32) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clinical_trial_translations_clinical_trial_id_locale_unique` (`clinical_trial_id`,`locale`),
  CONSTRAINT `clinical_trial_translations_clinical_trial_id_foreign` FOREIGN KEY (`clinical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clinical_trials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clinical_trials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `source` varchar(40) NOT NULL DEFAULT 'clinicaltrials_gov',
  `source_id` varchar(100) NOT NULL,
  `canonical_trial_id` bigint unsigned DEFAULT NULL,
  `nct_id` varchar(255) DEFAULT NULL,
  `org_study_id` varchar(255) DEFAULT NULL,
  `brief_title` text,
  `official_title` text,
  `acronym` varchar(255) DEFAULT NULL,
  `overall_status` varchar(255) DEFAULT NULL,
  `status_verified_date` date DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `primary_completion_date` date DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `sponsor_name` varchar(255) DEFAULT NULL,
  `sponsor_class` varchar(255) DEFAULT NULL,
  `responsible_party_type` varchar(255) DEFAULT NULL,
  `is_fda_regulated_drug` tinyint(1) NOT NULL DEFAULT '0',
  `is_fda_regulated_device` tinyint(1) NOT NULL DEFAULT '0',
  `has_expanded_access` tinyint(1) NOT NULL DEFAULT '0',
  `ipd_sharing` varchar(255) DEFAULT NULL,
  `phase` varchar(255) DEFAULT NULL,
  `study_type` varchar(255) DEFAULT NULL,
  `brief_summary` text,
  `detailed_description` longtext,
  `eligibility_criteria` longtext,
  `min_age` varchar(255) DEFAULT NULL,
  `max_age` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `enrollment_count` int DEFAULT NULL,
  `enrollment_type` varchar(255) DEFAULT NULL,
  `study_first_post_date` date DEFAULT NULL,
  `last_update_post_date` date DEFAULT NULL,
  `has_results` tinyint(1) NOT NULL DEFAULT '0',
  `raw_json` longtext,
  `raw_format` varchar(16) DEFAULT NULL,
  `raw_document` longtext,
  `raw_url` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tracked_facts` json DEFAULT NULL,
  `content_hash` char(64) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clinical_trials_source_source_id_unique` (`source`,`source_id`),
  UNIQUE KEY `clinical_trials_nct_id_unique` (`nct_id`),
  KEY `clinical_trials_overall_status_index` (`overall_status`),
  KEY `clinical_trials_phase_index` (`phase`),
  KEY `clinical_trials_study_type_index` (`study_type`),
  KEY `clinical_trials_last_update_post_date_index` (`last_update_post_date`),
  KEY `clinical_trials_start_date_index` (`start_date`),
  KEY `clinical_trials_sponsor_name_index` (`sponsor_name`),
  KEY `clinical_trials_canonical_trial_id_foreign` (`canonical_trial_id`),
  KEY `clinical_trials_canonical_last_update_post_date_index` (`canonical_trial_id`,`last_update_post_date`),
  KEY `clinical_trials_canonical_start_date_index` (`canonical_trial_id`,`start_date`),
  KEY `clinical_trials_canonical_study_first_post_date_index` (`canonical_trial_id`,`study_first_post_date`),
  FULLTEXT KEY `clinical_trials_fulltext` (`brief_title`,`official_title`,`brief_summary`),
  CONSTRAINT `clinical_trials_canonical_trial_id_foreign` FOREIGN KEY (`canonical_trial_id`) REFERENCES `clinical_trials` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `digest_deliveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `digest_deliveries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `digest_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `claimed_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `digest_deliveries_digest_id_user_id_unique` (`digest_id`,`user_id`),
  KEY `digest_deliveries_user_id_foreign` (`user_id`),
  CONSTRAINT `digest_deliveries_digest_id_foreign` FOREIGN KEY (`digest_id`) REFERENCES `digests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `digest_deliveries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `digest_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `digest_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `digest_id` bigint unsigned NOT NULL,
  `clinical_trial_change_id` bigint unsigned NOT NULL,
  `change_summary_id` bigint unsigned DEFAULT NULL,
  `rank` smallint unsigned NOT NULL,
  `score` smallint unsigned NOT NULL,
  `summary_source` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `digest_items_digest_id_clinical_trial_change_id_unique` (`digest_id`,`clinical_trial_change_id`),
  KEY `digest_items_clinical_trial_change_id_foreign` (`clinical_trial_change_id`),
  KEY `digest_items_change_summary_id_foreign` (`change_summary_id`),
  CONSTRAINT `digest_items_change_summary_id_foreign` FOREIGN KEY (`change_summary_id`) REFERENCES `change_summaries` (`id`) ON DELETE SET NULL,
  CONSTRAINT `digest_items_clinical_trial_change_id_foreign` FOREIGN KEY (`clinical_trial_change_id`) REFERENCES `clinical_trial_changes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `digest_items_digest_id_foreign` FOREIGN KEY (`digest_id`) REFERENCES `digests` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `digests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `digests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `identity` varchar(255) NOT NULL,
  `alert_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `team_id` bigint unsigned DEFAULT NULL,
  `frequency` varchar(255) NOT NULL,
  `language` varchar(10) NOT NULL,
  `period_start` timestamp NOT NULL,
  `period_end` timestamp NOT NULL,
  `status` varchar(255) NOT NULL,
  `generation` varchar(255) DEFAULT NULL,
  `fallback_reason` varchar(255) DEFAULT NULL,
  `total_updates` int unsigned NOT NULL DEFAULT '0',
  `shown_updates` int unsigned NOT NULL DEFAULT '0',
  `content` json DEFAULT NULL,
  `metrics` json DEFAULT NULL,
  `generated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `digests_identity_unique` (`identity`),
  KEY `digests_alert_id_foreign` (`alert_id`),
  KEY `digests_user_id_period_end_index` (`user_id`,`period_end`),
  KEY `digests_team_id_period_end_index` (`team_id`,`period_end`),
  KEY `digests_status_index` (`status`),
  CONSTRAINT `digests_alert_id_foreign` FOREIGN KEY (`alert_id`) REFERENCES `alerts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `digests_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `digests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `import_runs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `import_runs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `source` varchar(40) NOT NULL DEFAULT 'clinicaltrials_gov',
  `status` varchar(255) NOT NULL,
  `updated_since` date DEFAULT NULL,
  `pages` int unsigned NOT NULL DEFAULT '0',
  `studies_created` int unsigned NOT NULL DEFAULT '0',
  `studies_updated` int unsigned NOT NULL DEFAULT '0',
  `studies_unchanged` int unsigned NOT NULL DEFAULT '0',
  `studies_failed` int unsigned NOT NULL DEFAULT '0',
  `field_fill_ratio` decimal(5,4) DEFAULT NULL,
  `error` text,
  `started_at` timestamp NOT NULL,
  `finished_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `import_runs_status_index` (`status`),
  KEY `import_runs_source_status_started_at_index` (`source`,`status`,`started_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permission_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_role` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `permission_role_role_id_foreign` (`role_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'usd',
  `billing_cycle` varchar(255) NOT NULL DEFAULT 'monthly',
  `stripe_price_id` varchar(255) DEFAULT NULL,
  `trial_days` smallint unsigned NOT NULL DEFAULT '0',
  `is_legacy` tinyint(1) NOT NULL DEFAULT '0',
  `features` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `plans_stripe_price_id_unique` (`stripe_price_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `registry_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registry_pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `source` varchar(64) NOT NULL,
  `url_hash` char(64) NOT NULL,
  `url` text NOT NULL,
  `status` smallint unsigned NOT NULL,
  `etag` varchar(255) DEFAULT NULL,
  `last_modified` varchar(255) DEFAULT NULL,
  `content_type` varchar(255) DEFAULT NULL,
  `content_hash` char(64) NOT NULL,
  `size` bigint unsigned NOT NULL,
  `storage_path` varchar(255) NOT NULL,
  `fetched_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `registry_pages_source_url_hash_unique` (`source`,`url_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `user_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `role_user_role_id_foreign` (`role_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `subscription_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscription_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `subscription_id` bigint unsigned NOT NULL,
  `stripe_id` varchar(255) NOT NULL,
  `stripe_product` varchar(255) NOT NULL,
  `stripe_price` varchar(255) NOT NULL,
  `meter_id` varchar(255) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `meter_event_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscription_items_stripe_id_unique` (`stripe_id`),
  KEY `subscription_items_subscription_id_stripe_price_index` (`subscription_id`,`stripe_price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `plan_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'default',
  `stripe_id` varchar(255) DEFAULT NULL,
  `stripe_status` varchar(255) NOT NULL DEFAULT 'active',
  `stripe_price` varchar(255) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscriptions_stripe_id_unique` (`stripe_id`),
  KEY `subscriptions_plan_id_foreign` (`plan_id`),
  KEY `subscriptions_user_id_stripe_status_index` (`user_id`,`stripe_status`),
  CONSTRAINT `subscriptions_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `team_invitations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_invitations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `team_id` bigint unsigned NOT NULL,
  `email` varchar(255) NOT NULL,
  `invited_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `team_invitations_team_id_email_unique` (`team_id`,`email`),
  KEY `team_invitations_invited_by_foreign` (`invited_by`),
  KEY `team_invitations_email_index` (`email`),
  CONSTRAINT `team_invitations_invited_by_foreign` FOREIGN KEY (`invited_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `team_invitations_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `team_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `role` varchar(255) NOT NULL,
  `receives_digests` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `team_members_team_id_user_id_unique` (`team_id`,`user_id`),
  KEY `team_members_user_id_foreign` (`user_id`),
  CONSTRAINT `team_members_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `team_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `teams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `teams` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `owner_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `teams_owner_id_unique` (`owner_id`),
  CONSTRAINT `teams_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `locale` varchar(10) NOT NULL DEFAULT 'en',
  `terms_version` varchar(32) DEFAULT NULL,
  `terms_accepted_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `plan_id` bigint unsigned DEFAULT NULL,
  `stripe_id` varchar(255) DEFAULT NULL,
  `pm_type` varchar(255) DEFAULT NULL,
  `pm_last_four` varchar(4) DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `subscription_ends_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_plan_id_foreign` (`plan_id`),
  KEY `users_stripe_id_index` (`stripe_id`),
  CONSTRAINT `users_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2025_06_08_153906_create_roles_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2025_06_08_153926_create_permissions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2025_06_08_153936_create_role_user_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2025_06_08_153947_create_permission_role_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2025_06_08_153957_create_plans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2025_06_08_154008_create_subscriptions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2025_06_08_154018_add_billing_fields_and_admin_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2025_06_08_182026_create_clinical_trials_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2025_06_08_182107_create_clinical_trial_conditions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2025_06_08_182119_create_clinical_trial_keywords_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2025_06_08_182131_create_clinical_trial_locations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2025_06_08_182142_create_clinical_trial_interventions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2025_06_08_182155_create_clinical_trial_arm_groups_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2025_06_08_182206_create_clinical_trial_outcomes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2025_06_10_131452_alter_clinical_trials_text_fields',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19,'2025_06_10_133134_alter_clinical_trials_text_fields_2',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2025_06_10_153856_extra_clinical_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21,'2025_06_10_155619_add_new_fields_to_clinical_trials_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22,'2026_11_23_000001_add_primary_completion_date_and_search_indexes',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23,'2026_11_23_000002_create_import_runs_and_clinical_trial_changes_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2026_11_23_000003_create_alerts_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (25,'2026_11_23_000004_adapt_billing_tables_for_cashier',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2026_11_23_000005_widen_clinical_trial_free_text_columns',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2026_11_24_000001_add_free_and_ai_plans',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2026_11_24_000002_create_teams_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2026_11_24_000003_add_team_and_ai_digest_settings_to_alerts',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2026_11_24_000004_add_change_tracking_columns',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31,'2026_11_24_000005_create_digest_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32,'2026_11_25_000001_add_locale_to_users',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33,'2026_11_26_000001_add_registry_source_to_clinical_trials',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (34,'2026_11_26_000002_create_clinical_trial_identifiers_and_links_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35,'2026_11_27_000001_create_registry_fetching_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36,'2026_12_02_000001_add_terms_acceptance_to_users_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (37,'2026_12_07_000001_create_clinical_trial_translations_table',3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38,'2026_12_07_000002_add_canonical_sort_indexes_to_clinical_trials',4);
