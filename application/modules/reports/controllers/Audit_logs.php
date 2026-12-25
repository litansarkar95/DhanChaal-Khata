<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_logs extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Audit_model');
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
        $today = date('d-m-Y');
        $from_date = trim((string) $this->input->get('from_date', true)) ?: $today;
        $to_date   = trim((string) $this->input->get('to_date', true)) ?: $today;

        $filters = [
            'from_date'   => date('Y-m-d', strtotime($from_date)),
            'to_date'     => date('Y-m-d', strtotime($to_date)),
            'action_type' => strtoupper(trim((string) $this->input->get('action_type', true))),
            'table_name'  => trim((string) $this->input->get('table_name', true)),
            'user_id'     => trim((string) $this->input->get('user_id', true)),
            'q'           => trim((string) $this->input->get('q', true)),
        ];

        $total_rows = $this->Audit_model->count_logs($filters);

        $query_params = http_build_query(array_filter([
            'from_date'   => $from_date,
            'to_date'     => $to_date,
            'action_type' => $filters['action_type'],
            'table_name'  => $filters['table_name'],
            'user_id'     => $filters['user_id'],
            'q'           => $filters['q'],
        ], function ($v) {
            return $v !== '';
        }));

        $base_action = site_url('reports/audit_logs') . ($query_params ? '?' . $query_params : '');

        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 20,
            'action'     => $base_action,
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination = $this->pagination->get_data();
        $raw_logs = $this->Audit_model->get_logs($filters, $pagination['per_page'], $pagination['offset']);

        $logs = [];
        foreach ($raw_logs as $row) {
            $old_arr = $this->decode_json($row->old_values ?? null);
            $new_arr = $this->decode_json($row->new_values ?? null);
            $row->old_parsed = $old_arr;
            $row->new_parsed = $new_arr;
            $row->diff_list  = $this->build_diff($old_arr, $new_arr);
            $logs[] = $row;
        }

        $data = [
            'title'       => 'Audit Logs',
            'active'      => 'audit_logs',
            'from_date'   => $from_date,
            'to_date'     => $to_date,
            'filters'     => $filters,
            'total_rows'  => $total_rows,
            'tables_list' => $this->Audit_model->get_tables(),
            'logs'        => $logs,
            'setting'     => $this->db->table_exists('setting') ? $this->db->get('setting')->row() : null,
        ];

        $data = array_merge($data, $pagination);
        $this->render('reports/audit/index', $data);
    }

    private function decode_json($raw)
    {
        if (empty($raw)) {
            return [];
        }
        $decoded = is_array($raw) ? $raw : json_decode((string) $raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function build_diff(array $old_arr, array $new_arr)
    {
        $keys = array_unique(array_merge(array_keys($old_arr), array_keys($new_arr)));
        $list = [];

        foreach ($keys as $k) {
            $old_val = array_key_exists($k, $old_arr) ? $this->to_text($old_arr[$k]) : '—';
            $new_val = array_key_exists($k, $new_arr) ? $this->to_text($new_arr[$k]) : '—';

            $status = 'unchanged';
            if (!array_key_exists($k, $old_arr)) {
                $status = 'added';
            } elseif (!array_key_exists($k, $new_arr)) {
                $status = 'removed';
            } elseif ($old_val !== $new_val) {
                $status = 'changed';
            }

            $list[] = [
                'field'   => $k,
                'old_val' => $old_val,
                'new_val' => $new_val,
                'status'  => $status,
            ];
        }

        return $list;
    }

    private function to_text($val)
    {
        if ($val === null) return 'NULL';
        if (is_bool($val)) return $val ? 'true' : 'false';
        if (is_array($val) || is_object($val)) return json_encode($val, JSON_UNESCAPED_UNICODE);
        return (string) $val;
    }
}