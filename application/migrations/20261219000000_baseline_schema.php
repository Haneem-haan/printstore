<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Baseline: creates every application table that does not exist yet.
 * Non-destructive: uses CREATE TABLE IF NOT EXISTS only, never drops or alters
 * existing tables, and inserts no data. Safe to run against the live database.
 */
class Migration_Baseline_schema extends CI_Migration {

    public function up() {
        $sql = file_get_contents(APPPATH . 'migrations/sql/schema.sql');
        if ($sql === false) {
            show_error('Missing application/migrations/sql/schema.sql');
        }

        // Strip comment lines and split into statements on ";" at end of line.
        $lines = array_filter(explode("\n", str_replace("\r\n", "\n", $sql)), function ($l) {
            return strpos(ltrim($l), '--') !== 0;
        });
        $statements = preg_split('/;\s*\n/', implode("\n", $lines));

        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '') {
                continue;
            }
            // Only table creation and the dump's session-variable SET lines are allowed here.
            if (stripos($stmt, 'CREATE TABLE IF NOT EXISTS') === 0 || preg_match('#^/\*!\d+ SET #', $stmt)) {
                $this->db->query($stmt);
            }
        }
    }

    public function down() {
        // Intentionally empty: never drop production tables automatically.
    }
}
