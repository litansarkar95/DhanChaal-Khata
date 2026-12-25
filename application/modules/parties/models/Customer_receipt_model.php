<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_receipt_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['date', 'audit']);
        $this->load->model('Party_ledger_model');
    }
private function _apply_receipt_filters(array $filters = [])
{
    $from_date = !empty($filters['from_date']) ? to_sql_date($filters['from_date'], '') : '';
$to_date   = !empty($filters['to_date']) ? to_sql_date($filters['to_date'], '') : '';

if ($from_date !== '' && $to_date !== '' && $from_date > $to_date) {
    [$from_date, $to_date] = [$to_date, $from_date];
}

if ($from_date !== '') {
    $this->db->where('cr.receipt_date >=', $from_date);
}

if ($to_date !== '') {
    $this->db->where('cr.receipt_date <=', $to_date);
}

    if (!empty($filters['receipt_type']) && in_array($filters['receipt_type'], ['Due', 'Advance'], true)) {
        $this->db->where('cr.receipt_type', $filters['receipt_type']);
    }

    if (!empty($filters['receive_account_id'])) {
        $this->db->where('cr.receive_account_id', (int) $filters['receive_account_id']);
    }

    if (!empty($filters['q'])) {
        $q = $filters['q'];
        $this->db->group_start()
            ->like('cr.receipt_no', $q)
            ->or_like('p.party_name', $q)
            ->or_like('p.phone', $q)
            ->or_like('coa.account_name', $q)
            ->group_end();
    }
}
public function count_receipts(array $filters = [])
{
    $this->db->from('customer_receipts cr')
        ->join('parties p', 'p.id = cr.customer_id', 'left')
        ->join('chart_of_accounts coa', 'coa.id = cr.receive_account_id', 'left');

    $this->_apply_receipt_filters($filters);

    return (int) $this->db->count_all_results();
}

public function get_receipts($limit = 10, $offset = 0, array $filters = [])
{
    $this->db->select('cr.*, p.party_name AS customer_name, p.phone, coa.account_name')
        ->from('customer_receipts cr')
        ->join('parties p', 'p.id = cr.customer_id', 'left')
        ->join('chart_of_accounts coa', 'coa.id = cr.receive_account_id', 'left');

    $this->_apply_receipt_filters($filters);

    $this->db->order_by('cr.receipt_date', 'DESC')
        ->order_by('cr.id', 'DESC')
        ->limit((int) $limit, (int) $offset);

    return $this->db->get()->result();
}
    public function get_all_receipts()
    {
        return $this->db->select('cr.*, p.party_name AS customer_name, p.phone, coa.account_name')
            ->from('customer_receipts cr')
            ->join('parties p', 'p.id = cr.customer_id', 'left')
            ->join('chart_of_accounts coa', 'coa.id = cr.receive_account_id', 'left')
            ->order_by('cr.receipt_date', 'DESC')
            ->order_by('cr.id', 'DESC')
            ->get()
            ->result();
    }

    public function get_receipt($id)
    {
        return $this->db->get_where('customer_receipts', ['id' => (int) $id])->row();
    }

    public function generate_receipt_no($date = null)
    {
        $ts     = $date ? strtotime(to_sql_date($date)) : time();
        $prefix = 'CR-' . date('ym', $ts); // যেমন: CR-2612

        $row = $this->db->select('receipt_no')
                        ->like('receipt_no', $prefix, 'after')
                        ->order_by('id', 'DESC')
                        ->limit(1)
                        ->get('customer_receipts')
                        ->row();

        $next_num = 1;
        if ($row && preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/', $row->receipt_no, $m)) {
            $next_num = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad($next_num, 3, '0', STR_PAD_LEFT);
    }

    private function get_coa_id_by_slug($slug)
    {
        $row = $this->db->get_where('chart_of_accounts', [
            'account_slug' => $slug,
            'is_active'    => 1
        ])->row();
        return $row ? (int) $row->id : null;
    }

    private function get_fiscal_year_id($date)
    {
        $row = $this->db->where('start_date <=', $date)
            ->where('end_date >=', $date)
            ->where('is_closed', 0)
            ->get('fiscal_years')
            ->row();
        return $row ? (int) $row->id : null;
    }
public function sync_receipt_ledger($receipt_id)
{
    $rec = $this->get_receipt((int) $receipt_id);
    if (!$rec) {
        return false;
    }

    // আগের এই রিসিটের সব ledger_entries মুছে ফেলা (Create/Edit-এ ডাবল এন্ট্রি ঠেকাতে)
    $this->db->where('voucher_type', 'Receipt')
        ->where('source_id', (int) $rec->id)
        ->delete('ledger_entries');

    $amt = round(abs((float) ($rec->amount ?? 0)), 2);
    if ($amt <= 0) {
        $this->Party_ledger_model->recalculate_party_balance((int) $rec->customer_id);
        return true;
    }

    $target_coa_slug = ($rec->receipt_type === 'Advance') ? 'advance_from_customers' : 'accounts_receivable';
    $target_coa_id   = $this->get_coa_id_by_slug($target_coa_slug);
    $cash_bank_id    = (int) $rec->receive_account_id;

    if (!$target_coa_id || !$cash_bank_id) {
        return false;
    }

    $fy_id      = $this->get_fiscal_year_id($rec->receipt_date);
    $type_label = ($rec->receipt_type === 'Advance') ? 'Advance' : 'Due Receipt';

    $entries = [
        [
            'entry_date'      => $rec->receipt_date,
            'fiscal_year_id'  => $fy_id,
            'voucher_no'      => $rec->receipt_no,
            'voucher_type'    => 'Receipt',
            'account_id'      => $cash_bank_id,
            'party_id'        => null,
            'party_role'      => 'None',
            'reference_no'    => $rec->receipt_no,
            'source_id'       => (int) $rec->id,
            'debit_amount'    => $amt,
            'credit_amount'   => 0.00,
            'narration'       => $rec->narration ?: "Received for Customer {$type_label} ({$rec->receipt_no})",
            'approval_status' => 'approved',
            'created_by'      => (int) ($rec->created_by ?: 1)
        ],
        [
            'entry_date'      => $rec->receipt_date,
            'fiscal_year_id'  => $fy_id,
            'voucher_no'      => $rec->receipt_no,
            'voucher_type'    => 'Receipt',
            'account_id'      => $target_coa_id,
            'party_id'        => (int) $rec->customer_id,
            'party_role'      => 'Customer',
            'reference_no'    => $rec->receipt_no,
            'source_id'       => (int) $rec->id,
            'debit_amount'    => 0.00,
            'credit_amount'   => $amt,
            'narration'       => $rec->narration ?: "Customer {$type_label} ({$rec->receipt_no})",
            'approval_status' => 'approved',
            'created_by'      => (int) ($rec->created_by ?: 1)
        ]
    ];

    $inserted = $this->db->insert_batch('ledger_entries', $entries);
    if (!$inserted) {
        $db_err = $this->db->error();
        log_message('error', 'Ledger insert failed: ' . json_encode($db_err));
        return false;
    }

    $this->Party_ledger_model->recalculate_party_balance((int) $rec->customer_id);
    return true;
}

    public function create_receipt(array $data)
    {
        $this->db->trans_start();

        $receipt_date = to_sql_date($data['receipt_date'] ?? null);
        $receipt_no   = !empty($data['receipt_no']) ? $data['receipt_no'] : $this->generate_receipt_no($receipt_date);

        $row = [
            'receipt_no'         => $receipt_no,
            'receipt_date'       => $receipt_date,
            'customer_id'        => (int) $data['customer_id'],
            'receive_account_id' => (int) $data['receive_account_id'],
            'receipt_type'       => (($data['receipt_type'] ?? 'Due') === 'Advance') ? 'Advance' : 'Due',
            'amount'             => round((float) ($data['amount'] ?? 0), 2),
            'narration'          => $data['narration'] ?? null,
            'created_by'         => (int) ($data['created_by'] ?? 1)
        ];

        $this->db->insert('customer_receipts', $row);
        $receipt_id = (int) $this->db->insert_id();

        $synced = $this->sync_receipt_ledger($receipt_id);

        $this->db->trans_complete();

        $ok = ($this->db->trans_status() && $synced && $receipt_id > 0);
        if ($ok && function_exists('audit_log')) {
            audit_log('INSERT', 'customer_receipts', $receipt_id, [
                'module_name' => 'customer_receipt',
                'new_values'  => $row,
                'description' => 'Customer receipt created: ' . $row['receipt_no'] . ' (' . $row['amount'] . ')',
            ]);
        }

        return $ok ? $receipt_id : false;
    }

    public function update_receipt($id, array $data)
    {
        $id = (int) $id;
        $existing = $this->get_receipt($id);
        if (!$existing) {
            return false;
        }

        $this->db->trans_start();

        $old_customer_id = (int) $existing->customer_id;
        $new_customer_id = (int) $data['customer_id'];

        $row = [
            'receipt_date'       => to_sql_date($data['receipt_date'] ?? $existing->receipt_date),
            'customer_id'        => $new_customer_id,
            'receive_account_id' => (int) $data['receive_account_id'],
            'receipt_type'       => (($data['receipt_type'] ?? $existing->receipt_type) === 'Advance') ? 'Advance' : 'Due',
            'amount'             => round((float) ($data['amount'] ?? $existing->amount), 2),
            'narration'          => array_key_exists('narration', $data) ? $data['narration'] : $existing->narration
        ];

        $this->db->where('id', $id)->update('customer_receipts', $row);
        $synced = $this->sync_receipt_ledger($id);

        // কাস্টমার বদলে গেলে পুরোনো কাস্টমারের ব্যালেন্সও ঠিক করা
        if ($old_customer_id !== $new_customer_id) {
            $this->Party_ledger_model->recalculate_party_balance($old_customer_id);
        }

        $this->db->trans_complete();

        $ok = ($this->db->trans_status() && $synced);
        if ($ok && function_exists('audit_log')) {
            audit_log('UPDATE', 'customer_receipts', $id, [
                'module_name' => 'customer_receipt',
                'old_values'  => (array) $existing,
                'new_values'  => $row,
                'description' => 'Customer receipt updated: ' . $existing->receipt_no,
            ]);
        }

        return $ok;
    }

    public function delete_receipt($id)
    {
        $id = (int) $id;
        $existing = $this->get_receipt($id);
        if (!$existing) {
            return false;
        }

        $customer_id = (int) $existing->customer_id;

        $this->db->trans_start();
        $this->db->where('voucher_type', 'Receipt')->where('source_id', $id)->delete('ledger_entries');
        $this->db->where('id', $id)->delete('customer_receipts');
        $this->Party_ledger_model->recalculate_party_balance($customer_id);
        $this->db->trans_complete();

        $ok = $this->db->trans_status();
        if ($ok && function_exists('audit_log')) {
            audit_log('DELETE', 'customer_receipts', $id, [
                'module_name' => 'customer_receipt',
                'old_values'  => (array) $existing,
                'description' => 'Customer receipt deleted: ' . $existing->receipt_no,
            ]);
        }

        return $ok;
    }
}