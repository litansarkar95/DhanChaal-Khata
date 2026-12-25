<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ledger_reports extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ledger_reports_model');
    
    }

    public function index()
    {
    
        $today        = date('d-m-Y');
        $raw_from     = trim((string) $this->input->get('from_date', TRUE));
        $raw_to       = trim((string) $this->input->get('to_date', TRUE));
        $from_display = ($raw_from !== '' && strtotime($raw_from) !== false) ? date('d-m-Y', strtotime($raw_from)) : $today;
        $to_display   = ($raw_to !== '' && strtotime($raw_to) !== false) ? date('d-m-Y', strtotime($raw_to)) : $today;

        $from_date    = date('Y-m-d', strtotime($from_display));
        $to_date      = date('Y-m-d', strtotime($to_display));
        $voucher_type = trim((string) $this->input->get('voucher_type', TRUE));

        $report = $this->ledger_reports_model->get_day_book($from_date, $to_date, $voucher_type);

        $data = [
            'active'       => 'day_book_ledger',
            'title'        => 'Day Book Report',
            'from_date'    => $from_display,
            'to_date'      => $to_display,
            'voucher_type' => $voucher_type,
            'report'       => $report,
            'setting'      => $this->db->table_exists('setting') ? $this->db->get('setting')->row() : null,
        ];
       $this->render('reports/day_book', $data);
    }

    public function party_ledger()
    {
    $party_role = ucfirst(strtolower(trim((string) ($this->input->get('party_role', TRUE) ?: 'Customer'))));
                        if (!in_array($party_role, ['Customer', 'Supplier', 'Broker', 'Both'], true)) {
                        $party_role = 'Customer';
                        }

    $parties  = $this->ledger_reports_model->get_parties_by_role($party_role);
    $party_id = (int) $this->input->get('party_id'); // সিলেক্ট না করলে 0 / null থাকবে

    $today        = date('d-m-Y');
    $month_first  = date('01-m-Y');
    $raw_from     = trim((string) $this->input->get('from_date', TRUE));
    $raw_to       = trim((string) $this->input->get('to_date', TRUE));
    $from_display = ($raw_from !== '' && strtotime($raw_from) !== false) ? date('d-m-Y', strtotime($raw_from)) : $month_first;
    $to_display   = ($raw_to !== '' && strtotime($raw_to) !== false) ? date('d-m-Y', strtotime($raw_to)) : $today;

    $from_date = date('Y-m-d', strtotime($from_display));
    $to_date   = date('Y-m-d', strtotime($to_display));

    $ledger = $this->ledger_reports_model->get_party_ledger($party_role, $party_id, $from_date, $to_date);

    $data = [
        'active'     => 'party_ledger',
        'title'      => 'Party Ledger Report',
        'party_role' => $party_role,
        'parties'    => $parties,
        'party_id'   => $party_id,
        'from_date'  => $from_display,
        'to_date'    => $to_display,
        'ledger'     => $ledger,
        'setting'    => $this->db->table_exists('setting') ? $this->db->get('setting')->row() : null,
    ];
     $this->render('reports/party_ledger', $data);
    }


    public function due_summary()
{
  $role = ucfirst(strtolower(trim((string) ($this->input->get('party_role', TRUE) ?: 'Customer'))));
    if (!in_array($role, ['Customer', 'Supplier', 'Broker'], true)) {
        $role = 'Customer';
    }

    $today        = date('d-m-Y');
    $raw_date     = trim((string) $this->input->get('as_on_date', TRUE));
    $date_display = ($raw_date !== '' && strtotime($raw_date) !== false) ? date('d-m-Y', strtotime($raw_date)) : $today;
    $q            = trim((string) $this->input->get('q', TRUE));

    $summary = $this->ledger_reports_model->get_party_due_summary($role, $q);

    $data = [
        'active'     => 'party_ledger',
        'title'      => $role . ' Due Summary',
        'party_role' => $role,
        'as_on_date' => $date_display,
        'q'          => $q,
        'summary'    => $summary,
        'setting'    => $this->db->table_exists('setting') ? $this->db->get('setting')->row() : null,
    ];
    $this->render('reports/party_due_summary', $data);
}

public function party_statement($party_id = 0)
{
    $party_id = (int) $party_id;
    if ($party_id <= 0) {
        redirect('ledger_reports/party_ledger');
        return;
    }

    $party = $this->db->select('id, party_code, party_name, phone, party_type, address, opening_balance, opening_balance_side, current_balance, current_balance_side')
        ->from('parties')
        ->where('id', $party_id)
        ->get()
        ->row();

    if (!$party) {
        show_404();
        return;
    }

    $party_role = in_array($party->party_type, ['Customer', 'Supplier', 'Broker', 'Both'], true)
        ? $party->party_type
        : 'Customer';

    $today        = date('d-m-Y');
    $month_first  = date('01-m-Y');
    $raw_from     = trim((string) $this->input->get('from_date', TRUE));
    $raw_to       = trim((string) $this->input->get('to_date', TRUE));
    $from_display = ($raw_from !== '' && strtotime($raw_from) !== false) ? date('d-m-Y', strtotime($raw_from)) : $month_first;
    $to_display   = ($raw_to !== '' && strtotime($raw_to) !== false) ? date('d-m-Y', strtotime($raw_to)) : $today;

    $from_date = date('Y-m-d', strtotime($from_display));
    $to_date   = date('Y-m-d', strtotime($to_display));

    $ledger = $this->ledger_reports_model->get_party_ledger($party_role, $party_id, $from_date, $to_date);
    $ledger['selected_party'] = (object) [
        'id'           => (int) $party->id,
        'party_code'   => $party->party_code ?? '',
        'name'         => $party->party_name ?? '',
        'meta'         => $party->phone ?? '',
        'party_type'   => $party->party_type ?? $party_role,
        'address'      => $party->address ?? '',
    ];

    $data = [
        'active'     => 'party_ledger',
        'title'      => ($party->party_name ?? 'Party') . ' - Statement',
        'party_role' => $party_role,
        'party_id'   => $party_id,
        'from_date'  => $from_display,
        'to_date'    => $to_display,
        'ledger'     => $ledger,
        'setting'    => $this->db->table_exists('setting') ? $this->db->get('setting')->row() : null,
    ];
    $this->render('reports/party_statement', $data);
}
}