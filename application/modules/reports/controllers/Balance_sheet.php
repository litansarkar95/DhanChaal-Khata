<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Balance_sheet extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Balance_sheet_model');
    }

    public function index()
    {
        $today = date('d-m-Y');
        $raw_date = trim((string) $this->input->get('as_on_date', true));
        $as_on_date = $raw_date !== '' ? date('d-m-Y', strtotime($raw_date)) : $today;
        $sql_date = date('Y-m-d', strtotime($as_on_date));

        $show_zero = (int) $this->input->get('show_zero') === 1;
        $report = $this->Balance_sheet_model->get_balance_sheet($sql_date, !$show_zero);

        $data = [
            'active'    => 'balance_sheet',
            'title'     => 'Financial Balance Sheet',
            'as_on_date'=> $as_on_date,
            'show_zero' => $show_zero,
            'report'    => $report,
            'setting'   => $this->db->table_exists('setting') ? $this->db->get('setting')->row() : null,
        ];

        $this->render('reports/balance_sheet', $data);
    }
}