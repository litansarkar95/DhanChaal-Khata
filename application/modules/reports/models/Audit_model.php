<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function log_action($action_type, $table_name, $record_id = null, $old_values = null, $new_values = null, $meta = [])
    {
        if (!$this->db->table_exists('audit_logs')) {
            return false;
        }

        $action  = strtoupper(trim((string) $action_type));
        $allowed = ['INSERT', 'UPDATE', 'DELETE', 'LOGIN', 'LOGOUT', 'FAILED_LOGIN'];
        if (!in_array($action, $allowed, true)) {
            $action = 'UPDATE';
        }

        $data = [
            'user_id'       => $meta['user_id'] ?? ($this->session->userdata('user_id') ?? null),
            'credential_id' => $meta['credential_id'] ?? ($this->session->userdata('credential_id') ?? null),
            'user_type'     => $meta['user_type'] ?? ($this->session->userdata('user_type') ?? null),
            'role_id'       => $meta['role_id'] ?? ($this->session->userdata('role_id') ?? null),
            'module_name'   => $meta['module_name'] ?? null,
            'table_name'    => (string) $table_name,
            'record_id'     => ($record_id !== null && $record_id !== '') ? (string) $record_id : null,
            'action_type'   => $action,
            'old_values'    => $old_values !== null ? json_encode($this->clean_data($old_values), JSON_UNESCAPED_UNICODE) : null,
            'new_values'    => $new_values !== null ? json_encode($this->clean_data($new_values), JSON_UNESCAPED_UNICODE) : null,
            'description'   => isset($meta['description']) ? substr((string) $meta['description'], 0, 250) : null,
            'ip_address'    => $this->input->ip_address(),
            'user_agent'    => substr((string) $this->input->user_agent(), 0, 250),
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        return $this->db->insert('audit_logs', $data);
    }

    private function clean_data($data)
    {
        $arr = is_object($data) ? (array) $data : $data;
        if (!is_array($arr)) {
            return $arr;
        }
        foreach (['password', 'password_hash', 'otp_hash', 'remember_token_hash'] as $key) {
            if (array_key_exists($key, $arr)) {
                $arr[$key] = '***REDACTED***';
            }
        }
        return $arr;
    }

    public function get_tables()
    {
        if (!$this->db->table_exists('audit_logs')) {
            return [];
        }
        $rows = $this->db->select('DISTINCT(table_name) AS table_name', false)
            ->from('audit_logs')
            ->where('table_name IS NOT NULL', null, false)
            ->where('table_name !=', '')
            ->order_by('table_name', 'ASC')
            ->get()
            ->result();

        return array_column($rows, 'table_name');
    }

    private function apply_where($filters = [])
    {
        $this->db->from('audit_logs');

        if (!empty($filters['from_date'])) {
            $this->db->where('DATE(created_at) >=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('DATE(created_at) <=', $filters['to_date']);
        }
        if (!empty($filters['action_type'])) {
            $this->db->where('action_type', $filters['action_type']);
        }
        if (!empty($filters['table_name'])) {
            $this->db->where('table_name', $filters['table_name']);
        }
        if (!empty($filters['user_id']) && ctype_digit((string) $filters['user_id'])) {
            $this->db->where('user_id', (int) $filters['user_id']);
        }
        if (!empty($filters['q'])) {
            $q = $filters['q'];
            $this->db->group_start()
                ->like('description', $q)
                ->or_like('table_name', $q)
                ->or_like('record_id', $q)
                ->or_like('ip_address', $q)
                ->group_end();
        }
    }

    public function count_logs($filters = [])
    {
        if (!$this->db->table_exists('audit_logs')) {
            return 0;
        }
        $this->apply_where($filters);
        return (int) $this->db->count_all_results();
    }

    public function get_logs($filters = [], $limit = 20, $offset = 0)
    {
        if (!$this->db->table_exists('audit_logs')) {
            return [];
        }
        $this->apply_where($filters);
        return $this->db->order_by('id', 'DESC')
            ->limit((int) $limit, (int) $offset)
            ->get()
            ->result();
    }
}