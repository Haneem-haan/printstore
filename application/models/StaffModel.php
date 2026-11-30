<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StaffModel extends CI_Model {

    public function getAllStaff() {
        return $this->db->select('id, user_id, user_name, role_id, status, name')
                        ->order_by('role_id', 'ASC')
                        ->order_by('name', 'ASC')
                        ->get('tbl_users')
                        ->result();
    }

    public function getDesigners() {
        return $this->db->select('id, name, user_name, role_id')
                        ->where_in('role_id', [1, 2])
                        ->where('status', 1)
                        ->order_by('name', 'ASC')
                        ->get('tbl_users')
                        ->result();
    }

    public function usernameExists($username) {
        return $this->db->where('user_name', $username)->count_all_results('tbl_users') > 0;
    }

    public function createStaff($data) {
        $this->db->insert('tbl_users', $data);
        $id = $this->db->insert_id();
        if ($id) {
            $this->db->where('id', $id)->update('tbl_users', ['user_id' => (string)$id]);
        }
        return $id;
    }

    public function toggleStatus($id, $currentAdminId) {
        if ((int)$id === (int)$currentAdminId) {
            return false; // Prevent self-lockout
        }
        $user = $this->db->where('id', (int)$id)->get('tbl_users')->row();
        if (!$user) return false;
        $newStatus = ((int)$user->status === 1) ? 0 : 1;
        return $this->db->where('id', (int)$id)->update('tbl_users', ['status' => $newStatus]);
    }
}
