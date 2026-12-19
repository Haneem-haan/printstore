<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Qatar');
        $this->load->helper(array('form', 'url'));
        $this->load->library(array('session', 'form_validation'));
        $this->load->model('LoginModel');
        $this->load->model('RateLimitModel');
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
        if (strtoupper($this->input->method()) !== 'POST') {
            redirect(base_url('login'));
            return;
        }

        $username = trim((string)$this->input->post('useremail', TRUE));
        $password = $this->input->post('password');

        // Failed attempts are counted in the database per username and per IP,
        // so they cannot be reset by dropping the session cookie.
        $window = 900; // 15 minutes
        $ip     = $this->RateLimitModel->clientIp();
        if ($this->RateLimitModel->hits('login_user', $username, $window) >= 5
            || $this->RateLimitModel->hits('login_ip', $ip, $window) >= 30) {
            $this->session->set_flashdata('error', 'Too many failed login attempts. Please try again in 15 minutes.');
            redirect(base_url('login'));
            return;
        }

        $login = $this->LoginModel->checkUser($username, $password);
        if ($login) {
            $this->RateLimitModel->clear('login_user', $username);
            $this->session->sess_regenerate(TRUE);
            $roleId = (int)$login->role_id;
            $this->session->set_userdata('role_id', $roleId);
            $this->session->set_userdata('user_id', (int)$login->id);
            $this->session->set_userdata('user_name', $login->name);
            $this->session->set_userdata('signed_in', TRUE);
            redirect(base_url($roleId === 1 ? 'Admin' : 'Operations'));
        } else {
            $this->RateLimitModel->record('login_user', $username);
            $this->RateLimitModel->record('login_ip', $ip);
            $this->session->set_flashdata('error', 'Username or Password Incorrect');
            redirect(base_url('login'));
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect(base_url('login'));
    }
}
