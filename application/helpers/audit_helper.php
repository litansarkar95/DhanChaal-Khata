<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('audit_mask_sensitive')) {
    function audit_mask_sensitive($data)
    {
        if (!is_array($data)) {
            return $data;
        }

        $sensitive_keys = ['password', 'pass', 'pwd', 'token', 'secret', 'pin', 'api_key', 'csrf_test_name'];
        $clean = [];

        foreach ($data as $key => $value) {
            $lower_key = strtolower((string) $key);
            if (in_array($lower_key, $sensitive_keys, true)) {
                $clean[$key] = '********';
            } elseif (is_array($value)) {
                $clean[$key] = audit_mask_sensitive($value);
            } else {
                $clean[$key] = $value;
            }
        }

        return $clean;
    }
}

if (!function_exists('audit_log')) {
    /**
     * audit_logs টেবিলে লগ সেভ করার হেল্পার
     *
     * @param string $action_type INSERT|UPDATE|DELETE|LOGIN|LOGOUT|FAILED_LOGIN
     * @param string $table_name
     * @param string|int|null $record_id
     * @param array $options [
     *   'module_name'   => string,
     *   'old_values'    => array|string|null,
     *   'new_values'    => array|string|null,
     *   'description'   => string|null,
     *   'user_id'       => int|null,
     *   'credential_id' => int|null,
     *   'user_type'     => string|null,
     *   'role_id'       => int|null,
     * ]
     * @return bool
     */
    function audit_log($action_type, $table_name, $record_id = null, array $options = [])
    {
        $CI =& get_instance();
        $CI->load->database();

       
        $user_id       = $options['user_id']       ?? ($CI->session->userdata('logged_in') ?? null);
        $credential_id = $options['credential_id'] ?? ($CI->session->userdata('credential_id') ?? null);
        $user_type     = $options['user_type']     ?? ($CI->session->userdata('user_type') ?? null);
        $role_id       = $options['role_id']       ?? ($CI->session->userdata('role_id') ?? null);

        $old_val = $options['old_values'] ?? null;
        $new_val = $options['new_values'] ?? null;

        if (is_array($old_val)) {
            $old_val = json_encode(audit_mask_sensitive($old_val), JSON_UNESCAPED_UNICODE);
        }
        if (is_array($new_val)) {
            $new_val = json_encode(audit_mask_sensitive($new_val), JSON_UNESCAPED_UNICODE);
        }

        $ip = $CI->input->ip_address();
        $ua = substr((string) $CI->input->user_agent(), 0, 255);

        $row = [
            'user_id'       => $user_id !== null ? (int) $user_id : null,
            'credential_id' => $credential_id !== null ? (int) $credential_id : null,
            'user_type'     => $user_type !== null ? (string) $user_type : null,
            'role_id'       => $role_id !== null ? (int) $role_id : null,
            'module_name'   => $options['module_name'] ?? null,
            'table_name'    => (string) $table_name,
            'record_id'     => $record_id !== null ? (string) $record_id : null,
            'action_type'   => strtoupper((string) $action_type),
            'old_values'    => $old_val,
            'new_values'    => $new_val,
            'description'   => isset($options['description']) ? substr((string) $options['description'], 0, 255) : null,
            'ip_address'    => $ip ? substr((string) $ip, 0, 45) : null,
            'user_agent'    => $ua !== '' ? $ua : null,
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        return (bool) $CI->db->insert('audit_logs', $row);
    }
}