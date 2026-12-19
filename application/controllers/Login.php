<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Qatar');
        $this->load->helper(array('form', 'url'));
        $this->load->library(array('session', 'form_validation'));
        $this->load->model('LoginModel');
        if (!headers_sent()) {
            header('X-Frame-Options: SAMEORIGIN');
            header('X-Content-Type-Options: nosniff');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('Cache-Control: no-store, no-cache, must-revalidate');
        }
    }

    public function index() {
        if ($this->session->userdata('signed_in')) {
            $roleId = (int)$this->session->userdata('role_id');
            redirect(base_url($roleId === 1 ? 'Admin' : 'Operations'));
            return;
        }
        $this->load->view('auth/login');
    }

    public function verifyUser() {
        $now = time();
        $rl = $this->session->userdata('rl_login');
        if (is_array($rl) && ($rl['reset_at'] ?? 0) > $now && (int)($rl['attempts'] ?? 0) >= 5) {
            $waitSec = max(1, (int)$rl['reset_at'] - $now);
            $this->session->set_flashdata('error', 'Too many failed login attempts. Please try again in ' . ceil($waitSec / 60) . ' minute(s).');
            redirect(base_url('login'));
            return;
        }

        $username = $this->input->post('useremail', TRUE);
        $password = $this->input->post('password');

        $login = $this->LoginModel->checkUser($username, $password);
        if ($login) {
            $this->session->unset_userdata('rl_login');
            $this->session->sess_regenerate(TRUE);
            $roleId = (int)$login->role_id;
            $this->session->set_userdata('role_id', $roleId);
            $this->session->set_userdata('user_id', (int)$login->id);
            $this->session->set_userdata('user_name', $login->name);
            $this->session->set_userdata('signed_in', TRUE);
            redirect(base_url($roleId === 1 ? 'Admin' : 'Operations'));
        } else {
            if (!is_array($rl) || ($rl['reset_at'] ?? 0) <= $now) {
                $rl = ['attempts' => 1, 'reset_at' => $now + 300];
            } else {
                $rl['attempts'] = (int)$rl['attempts'] + 1;
            }
            $this->session->set_userdata('rl_login', $rl);
            $this->session->set_flashdata('error', 'Username or Password Incorrect');
            redirect(base_url('login'));
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect(base_url('login'));
    }
}
