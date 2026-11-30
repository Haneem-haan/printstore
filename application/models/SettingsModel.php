<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SettingsModel extends CI_Model {

    public function getAllSettings() {
        $rows = $this->db->get('site_settings')->result();
        $settings = [];
        foreach ($rows as $r) {
            $settings[$r->setting_key] = $r->setting_value;
        }
        return $settings;
    }

    public function getBankDetails() {
        $all = $this->getAllSettings();
        return [
            'bank_name'         => $all['bank_name'] ?? '',
            'account_name'      => $all['account_name'] ?? '',
            'account_number'    => $all['account_number'] ?? '',
            'iban'              => $all['iban'] ?? '',
            'swift_code'        => $all['swift_code'] ?? '',
            'branch'            => $all['branch'] ?? '',
            'bank_instructions' => $all['bank_instructions'] ?? '',
        ];
    }

    public function updateSettings($pairs) {
        foreach ($pairs as $key => $val) {
            $exists = $this->db->where('setting_key', $key)->get('site_settings')->row();
            if ($exists) {
                $this->db->where('setting_key', $key)->update('site_settings', ['setting_value' => $val]);
            } else {
                $this->db->insert('site_settings', ['setting_key' => $key, 'setting_value' => $val]);
            }
        }
        return true;
    }
}
