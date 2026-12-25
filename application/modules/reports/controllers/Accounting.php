<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Accounting extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('accounting_model');
    }

    public function index()
    {
        $today = date('d-m-Y');
        $raw_date = trim((string) $this->input->get('as_on_date', true));
        $ts = $raw_date !== '' ? strtotime($raw_date) : false;
        $as_on_date_display = ($ts !== false) ? date('d-m-Y', $ts) : $today;
        $as_on_date_sql = date('Y-m-d', strtotime($as_on_date_display));

        $summary = $this->accounting_model->get_summary($as_on_date_sql);

        $data = [
            'active'     => 'accounting_dashboard',
            'title'      => 'Accounting Dashboard Summary',
            'as_on_date' => $as_on_date_display,
            'summary'    => $summary,
            'setting'    => $this->db->table_exists('setting') ? $this->db->get('setting')->row() : null,
        ];

        $this->render('reports/index', $data);
    }
}