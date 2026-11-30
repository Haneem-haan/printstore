<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LoginModel extends CI_Model {

    /**
     * Authenticate an admin user safely using Query Builder and password_verify
     * with automatic upgrade from legacy SHA1 hashes.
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
        $this->db->where('role_id', 1);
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
            // Upgrade legacy SHA1 password to bcrypt
            $this->db->where('id', $user->id)
                     ->update('tbl_users', ['password' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        return $valid ? $user : false;
    }
}
