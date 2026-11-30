<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Qatar');
        $this->load->helper(array('form', 'url'));
        $this->load->library(array('session', 'form_validation'));
        $this->load->model('LoginModel');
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
        $username = $this->input->post('useremail', TRUE);
        $password = $this->input->post('password');

        $login = $this->LoginModel->checkUser($username, $password);
        if ($login) {
            $this->session->sess_regenerate(TRUE);
            $roleId = (int)$login->role_id;
            $this->session->set_userdata('role_id', $roleId);
            $this->session->set_userdata('user_id', (int)$login->id);
            $this->session->set_userdata('user_name', $login->name);
            $this->session->set_userdata('signed_in', TRUE);
            redirect(base_url($roleId === 1 ? 'Admin' : 'Operations'));
        } else {
            $this->session->set_flashdata('error', 'Username or Password Incorrect');
            redirect(base_url('login'));
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect(base_url('login'));
    }
}
