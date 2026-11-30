<?php 
class AuthModel extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function checkCredentials($email, $password) {
        $this->db->where('email', $email);
        $query = $this->db->get('tbl_users');

        if ($query->num_rows() === 1) {
            $user = $query->row();
            if (password_verify($password, $user->password)) { 
                return $user; 
            }
        }
        return false; 
    }
}
