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
        $raw_date   = $this->input->get('as_on_date', TRUE);
        $as_on_date = !empty($raw_date) ? date('Y-m-d', strtotime($raw_date)) : date('Y-m-d');

        $summary = $this->accounting_model->get_summary($as_on_date);

        $data = [
            'active'     => 'accounting_dashboard',
            'title'      => 'Accounting Dashboard Summary',
            'as_on_date' => $as_on_date,
            'summary'    => $summary,
            'setting'    => $this->db->table_exists('setting') ? $this->db->get('setting')->row() : null,
        ];
  $this->render('reports/balance_sheet', $data);
       
    }
}