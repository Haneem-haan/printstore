<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LoginModel extends CI_Model {

    /**
     * Authenticate any active staff/admin user (role_id 1=Admin, 2=Designer, 3=Counter Staff)
     * safely using Query Builder and password_verify with automatic SHA1 upgrade.
     */
    public function checkUser($username, $password) {
        $username = trim((string)$username);
        $password = (string)$password;

        if ($username === '' || $password === '') {
            return false;
        }

        $this->db->group_start()
                 ->where('user_name', $username)
                 ->or_where('name', $username)
                 ->group_end();
        $this->db->where_in('role_id', [1, 2, 3]);
        $this->db->where('status', 1);
        $user = $this->db->get('tbl_users')->row();

        if (!$user) {
            return false;
        }

        $valid = false;
        if (password_verify($password, $user->password)) {
            $valid = true;
        } elseif (hash_equals($user->password, sha1($password))) {
            $valid = true;
            $this->db->where('id', $user->id)
                     ->update('tbl_users', ['password' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        return $valid ? $user : false;
    }
}
