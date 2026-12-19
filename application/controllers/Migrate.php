<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Database migrations. Command line only:
 *
 *   php index.php migrate          -> migrate to the latest version
 *   php index.php migrate status   -> show current and latest version
 *
 * Refuses to run over HTTP.
 */
class Migrate extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!is_cli()) {
            show_404();
            exit;
        }
        $this->load->library('migration');
    }

    public function index() {
        $result = $this->migration->latest();
        if ($result === FALSE) {
            fwrite(STDERR, 'Migration failed: ' . strip_tags($this->migration->error_string()) . PHP_EOL);
            exit(1);
        }
        echo 'Database is at migration version ' . $result . PHP_EOL;
    }

    public function status() {
        $row = $this->db->table_exists('migrations') ? $this->db->get('migrations')->row() : null;
        $files = $this->migration->find_migrations();
        echo 'Current version: ' . ($row ? $row->version : 'none') . PHP_EOL;
        echo 'Latest version:  ' . ($files ? max(array_keys($files)) : 'none') . PHP_EOL;
    }
}
