<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Adds the `rate_limits` table used by RateLimitModel (login lockout and
 * order / quote / enquiry form limits), and clears stored sessions so that any
 * session row that was ever committed to the repository stops working.
 */
class Migration_Security_hardening extends CI_Migration {

    public function up() {
        $this->db->query("CREATE TABLE IF NOT EXISTS `rate_limits` (
            `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `bucket` varchar(32) NOT NULL,
            `rl_key` char(64) NOT NULL,
            `created_at` datetime NOT NULL,
            PRIMARY KEY (`id`),
            KEY `bucket_key_time` (`bucket`, `rl_key`, `created_at`),
            KEY `created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        // Log everyone out once (sessions table may contain rows leaked via the old SQL dump).
        if ($this->db->table_exists('ci_sessions')) {
            $this->db->query('DELETE FROM `ci_sessions`');
        }
    }

    public function down() {
        $this->db->query('DROP TABLE IF EXISTS `rate_limits`');
    }
}
