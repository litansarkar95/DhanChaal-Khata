<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_payment_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['date', 'audit']);
        $this->load->model('Party_ledger_model');
    }

    private function _apply_payment_filters(array $filters = [])
    {
        $from_date = !empty($filters['from_date']) ? to_sql_date($filters['from_date'], '') : '';
        $to_date   = !empty($filters['to_date']) ? to_sql_date($filters['to_date'], '') : '';

        if ($from_date !== '' && $to_date !== '' && $from_date > $to_date) {
            [$from_date, $to_date] = [$to_date, $from_date];
        }

        if ($from_date !== '') {
            $this->db->where('sp.payment_date >=', $from_date);
        }
        if ($to_date !== '') {
            $this->db->where('sp.payment_date <=', $to_date);
        }
        if (!empty($filters['payment_type']) && in_array($filters['payment_type'], ['Due_Payment', 'Advance'], true)) {
            $this->db->where('sp.payment_type', $filters['payment_type']);
        }
        if (!empty($filters['pay_account_id'])) {
            $this->db->where('sp.pay_account_id', (int) $filters['pay_account_id']);
        }
        if (!empty($filters['q'])) {
            $q = $filters['q'];
            $this->db->group_start()
                ->like('sp.payment_no', $q)
                ->or_like('p.party_name', $q)
                ->or_like('p.phone', $q)
                ->or_like('coa.account_name', $q)
                ->group_end();
        }
    }

    public function count_payments(array $filters = [])
    {
        $this->db->from('supplier_payments sp')
            ->join('parties p', 'p.id = sp.supplier_id', 'left')
            ->join('chart_of_accounts coa', 'coa.id = sp.pay_account_id', 'left');
        $this->_apply_payment_filters($filters);
        return (int) $this->db->count_all_results();
    }

    public function get_payments($limit = 10, $offset = 0, array $filters = [])
    {
        $this->db->select('sp.*, p.party_name AS supplier_name, p.phone, p.opening_balance, p.current_balance, coa.account_name')
            ->from('supplier_payments sp')
            ->join('parties p', 'p.id = sp.supplier_id', 'left')
            ->join('chart_of_accounts coa', 'coa.id = sp.pay_account_id', 'left');
        $this->_apply_payment_filters($filters);
        $this->db->order_by('sp.payment_date', 'DESC')
            ->order_by('sp.id', 'DESC')
            ->limit((int) $limit, (int) $offset);
        return $this->db->get()->result();
    }

    public function get_all_payments()
    {
        return $this->db->select('sp.*, p.party_name AS supplier_name, p.phone, p.opening_balance, p.current_balance, coa.account_name')
            ->from('supplier_payments sp')
            ->join('parties p', 'p.id = sp.supplier_id', 'left')
            ->join('chart_of_accounts coa', 'coa.id = sp.pay_account_id', 'left')
            ->order_by('sp.payment_date', 'DESC')
            ->order_by('sp.id', 'DESC')
            ->get()
            ->result();
    }

    public function get_payment($id)
    {
        return $this->db->get_where('supplier_payments', ['id' => (int) $id])->row();
    }

    public function generate_payment_no($date = null)
    {
        $ts = $date ? strtotime(to_sql_date($date)) : time();
        $prefix = 'SP-' . date('ym', $ts);
        $row = $this->db->select('payment_no')
            ->like('payment_no', $prefix, 'after')
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get('supplier_payments')
            ->row();

        $next_num = 1;
        if ($row && preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/', $row->payment_no, $m)) {
            $next_num = ((int) $m[1]) + 1;
        }
        return $prefix . str_pad($next_num, 3, '0', STR_PAD_LEFT);
    }

    private function get_coa_id_by_slug($slug)
    {
        $row = $this->db->get_where('chart_of_accounts', [
            'account_slug' => $slug,
            'is_active'    => 1,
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

    public function sync_payment_ledger($payment_id)
    {
        $pay = $this->get_payment((int) $payment_id);
        if (!$pay) {
            return false;
        }

        // আগের এই পেমেন্টের সব ledger_entries মুছে ফেলা (Create/Edit-এ ডাবল এন্ট্রি ঠেকাতে)
        $this->db->where('voucher_type', 'Payment')
            ->where('source_id', (int) $pay->id)
            ->delete('ledger_entries');

        $amt = round(abs((float) ($pay->amount ?? 0)), 2);
        if ($amt <= 0) {
            $this->Party_ledger_model->recalculate_party_balance((int) $pay->supplier_id);
            return true;
        }

        $target_coa_slug = ($pay->payment_type === 'Advance') ? 'advance_to_suppliers' : 'accounts_payable';
        $target_coa_id   = $this->get_coa_id_by_slug($target_coa_slug);
        $cash_bank_id    = (int) $pay->pay_account_id;

        if (!$target_coa_id || !$cash_bank_id) {
            return false;
        }

        $fy_id      = $this->get_fiscal_year_id($pay->payment_date);
        $type_label = ($pay->payment_type === 'Advance') ? 'Advance' : 'Due Payment';

        $entries = [
            [
                'entry_date'      => $pay->payment_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $pay->payment_no,
                'voucher_type'    => 'Payment',
                'account_id'      => $target_coa_id,
                'party_id'        => (int) $pay->supplier_id,
                'party_role'      => 'Supplier',
                'reference_no'    => $pay->payment_no,
                'source_id'       => (int) $pay->id,
                'debit_amount'    => $amt,
                'credit_amount'   => 0.00,
                'narration'       => $pay->narration ?: "Supplier {$type_label} ({$pay->payment_no})",
                'approval_status' => 'approved',
                'created_by'      => (int) ($pay->created_by ?: 1),
            ],
            [
                'entry_date'      => $pay->payment_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $pay->payment_no,
                'voucher_type'    => 'Payment',
                'account_id'      => $cash_bank_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $pay->payment_no,
                'source_id'       => (int) $pay->id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $amt,
                'narration'       => $pay->narration ?: "Paid for Supplier {$type_label} ({$pay->payment_no})",
                'approval_status' => 'approved',
                'created_by'      => (int) ($pay->created_by ?: 1),
            ],
        ];

        $inserted = $this->db->insert_batch('ledger_entries', $entries);
        if (!$inserted) {
            $db_err = $this->db->error();
            log_message('error', 'Ledger insert failed: ' . json_encode($db_err));
            return false;
        }

        $this->Party_ledger_model->recalculate_party_balance((int) $pay->supplier_id);
        return true;
    }

    public function create_payment(array $data)
    {
        $this->db->trans_start();

        $payment_date = to_sql_date($data['payment_date'] ?? null);
        $payment_no   = !empty($data['payment_no']) ? $data['payment_no'] : $this->generate_payment_no($payment_date);

        $row = [
            'payment_no'     => $payment_no,
            'payment_date'   => $payment_date,
            'supplier_id'    => (int) $data['supplier_id'],
            'pay_account_id' => (int) $data['pay_account_id'],
            'payment_type'   => (($data['payment_type'] ?? 'Due_Payment') === 'Advance') ? 'Advance' : 'Due_Payment',
            'amount'         => round((float) ($data['amount'] ?? 0), 2),
            'narration'      => $data['narration'] ?? null,
            'created_by'     => (int) ($data['created_by'] ?? 1),
        ];

        $this->db->insert('supplier_payments', $row);
        $payment_id = (int) $this->db->insert_id();
        $synced = $this->sync_payment_ledger($payment_id);

        $this->db->trans_complete();
        $ok = ($this->db->trans_status() && $synced && $payment_id > 0);

        if ($ok && function_exists('audit_log')) {
            audit_log('INSERT', 'supplier_payments', $payment_id, [
                'module_name' => 'supplier_payment',
                'new_values'  => $row,
                'description' => 'Supplier payment created: ' . $row['payment_no'] . ' (' . $row['amount'] . ')',
            ]);
        }

        return $ok ? $payment_id : false;
    }

    public function update_payment($id, array $data)
    {
        $id = (int) $id;
        $existing = $this->get_payment($id);
        if (!$existing) {
            return false;
        }

        $this->db->trans_start();

        $old_supplier_id = (int) $existing->supplier_id;
        $new_supplier_id = (int) $data['supplier_id'];

        $row = [
            'payment_date'   => to_sql_date($data['payment_date'] ?? $existing->payment_date),
            'supplier_id'    => $new_supplier_id,
            'pay_account_id' => (int) $data['pay_account_id'],
            'payment_type'   => (($data['payment_type'] ?? $existing->payment_type) === 'Advance') ? 'Advance' : 'Due_Payment',
            'amount'         => round((float) ($data['amount'] ?? $existing->amount), 2),
            'narration'      => array_key_exists('narration', $data) ? $data['narration'] : $existing->narration,
        ];

        $this->db->where('id', $id)->update('supplier_payments', $row);
        $synced = $this->sync_payment_ledger($id);

        // সাপ্লায়ার বদলে গেলে পুরোনো সাপ্লায়ারের ব্যালেন্সও ঠিক করা
        if ($old_supplier_id !== $new_supplier_id) {
            $this->Party_ledger_model->recalculate_party_balance($old_supplier_id);
        }

        $this->db->trans_complete();
        $ok = ($this->db->trans_status() && $synced);

        if ($ok && function_exists('audit_log')) {
            audit_log('UPDATE', 'supplier_payments', $id, [
                'module_name' => 'supplier_payment',
                'old_values'  => (array) $existing,
                'new_values'  => $row,
                'description' => 'Supplier payment updated: ' . $existing->payment_no,
            ]);
        }

        return $ok;
    }

    public function delete_payment($id)
    {
        $id = (int) $id;
        $existing = $this->get_payment($id);
        if (!$existing) {
            return false;
        }

        $supplier_id = (int) $existing->supplier_id;

        $this->db->trans_start();
        $this->db->where('voucher_type', 'Payment')->where('source_id', $id)->delete('ledger_entries');
        $this->db->where('id', $id)->delete('supplier_payments');
        $this->Party_ledger_model->recalculate_party_balance($supplier_id);
        $this->db->trans_complete();

        $ok = $this->db->trans_status();

        if ($ok && function_exists('audit_log')) {
            audit_log('DELETE', 'supplier_payments', $id, [
                'module_name' => 'supplier_payment',
                'old_values'  => (array) $existing,
                'description' => 'Supplier payment deleted: ' . $existing->payment_no,
            ]);
        }

        return $ok;
    }
}