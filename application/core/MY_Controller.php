<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base controller for authenticated staff & admin routes with strict RBAC helpers.
 */
class Staff_Controller extends CI_Controller {

    protected $currentUserId = 0;
    protected $currentRoleId = 0;
    protected $currentUserName = '';

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Qatar');
        $this->db->query("SET time_zone = '+03:00'");
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'form_validation']);
        if (!headers_sent()) {
            header('X-Frame-Options: SAMEORIGIN');
            header('X-Content-Type-Options: nosniff');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
            header('Cache-Control: no-store, no-cache, must-revalidate');
        }

        $roleId = (int)$this->session->userdata('role_id');
        if (!$this->session->userdata('signed_in') || !in_array($roleId, [1, 2, 3], true)) {
            if ($this->input->is_ajax_request()) {
                $this->output->set_status_header(401)
                             ->set_content_type('application/json')
                             ->set_output(json_encode(['status' => false, 'message' => 'Unauthorized']));
                exit;
            }
            redirect(base_url('login'));
            exit;
        }

        $this->currentUserId   = (int)$this->session->userdata('user_id');
        $this->currentRoleId   = $roleId;
        $this->currentUserName = (string)$this->session->userdata('user_name');
    }

    protected function isAdmin() {
        return $this->currentRoleId === 1;
    }

    protected function requireAdmin() {
        if (!$this->isAdmin()) {
            if ($this->input->is_ajax_request()) {
                $this->output->set_status_header(403)
                             ->set_content_type('application/json')
                             ->set_output(json_encode(['status' => false, 'message' => 'Forbidden: Admin access required']));
                exit;
            }
            $this->session->set_flashdata('flashError', 'Access restricted to Admin.');
            redirect(base_url('Operations'));
            exit;
        }
    }

    public static function roleLabel($roleId) {
        switch ((int)$roleId) {
            case 1: return 'Admin / Owner';
            case 2: return 'Designer';
            case 3: return 'Counter / Sales Staff';
            default: return 'Staff';
        }
    }
}
