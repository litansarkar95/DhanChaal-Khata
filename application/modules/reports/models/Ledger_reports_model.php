<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ledger_reports_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function get_account_map()
    {
        $map = [];
        if ($this->db->table_exists('chart_of_accounts')) {
            $rows = $this->db->from('chart_of_accounts')->get()->result();
            foreach ($rows as $r) {
                $map[(int) $r->id] = [
                    'code' => $r->account_code ?? '',
                    'name' => $r->account_name ?? '',
                ];
            }
            return $map;
        }

        if ($this->db->table_exists('acc_chart_of_accounts')) {
            $rows = $this->db->from('acc_chart_of_accounts')->get()->result();
            foreach ($rows as $r) {
                $map[(int) $r->id] = [
                    'code' => $r->code ?? '',
                    'name' => $r->title ?? '',
                ];
            }
        }
        return $map;
    }

    // =========================================================================
    // ১. Day Book Report
    // =========================================================================
    public function get_day_book($from_date = null, $to_date = null, $voucher_type = '')
    {
        $from_date    = $from_date ? date('Y-m-d', strtotime($from_date)) : date('Y-m-d');
        $to_date      = $to_date ? date('Y-m-d', strtotime($to_date)) : date('Y-m-d');
        $voucher_type = trim((string) $voucher_type);

        $acc_map      = $this->get_account_map();
        $raw_rows     = [];
        $total_debit  = 0.00;
        $total_credit = 0.00;

        if ($this->db->table_exists('ledger_entries')) {
            $this->db->select('
                id, entry_date AS txn_date, voucher_no, voucher_type, account_id,
                reference_no, narration, debit_amount AS debit, credit_amount AS credit
            ', FALSE);
            $this->db->from('ledger_entries');
            $this->db->where('entry_date >=', $from_date);
            $this->db->where('entry_date <=', $to_date);
            $this->db->where('approval_status', 'approved');
            if ($voucher_type !== '') {
                $this->db->where('voucher_type', $voucher_type);
            }
            $this->db->order_by('entry_date', 'ASC');
            $this->db->order_by('voucher_no', 'ASC');
            $this->db->order_by('id', 'ASC');
            $raw_rows = $this->db->get()->result();
        } elseif ($this->db->table_exists('acc_transactions')) {
            $this->db->select('
                id, txn_date, voucher_no, voucher_type, coa_id AS account_id,
                "" AS reference_no, narration, debit, credit
            ', FALSE);
            $this->db->from('acc_transactions');
            $this->db->where('txn_date >=', $from_date);
            $this->db->where('txn_date <=', $to_date);
            $this->db->where('status', 'approved');
            if ($voucher_type !== '') {
                $this->db->where('voucher_type', $voucher_type);
            }
            $this->db->order_by('txn_date', 'ASC');
            $this->db->order_by('voucher_no', 'ASC');
            $this->db->order_by('id', 'ASC');
            $raw_rows = $this->db->get()->result();
        }

        $entries = [];
        foreach ($raw_rows as $r) {
            $aid          = (int) $r->account_id;
            $d            = round((float) ($r->debit ?? 0), 2);
            $c            = round((float) ($r->credit ?? 0), 2);
            $total_debit  = round($total_debit + $d, 2);
            $total_credit = round($total_credit + $c, 2);
            $acc_info     = $acc_map[$aid] ?? ['code' => '', 'name' => ''];

            $entries[] = (object) [
                'id'           => (int) $r->id,
                'txn_date'     => $r->txn_date,
                'voucher_no'   => $r->voucher_no ?? '',
                'voucher_type' => $r->voucher_type ?? '',
                'account_code' => $acc_info['code'],
                'account_name' => $acc_info['name'],
                'reference_no' => $r->reference_no ?? '',
                'narration'    => $r->narration ?? '',
                'debit'        => $d,
                'credit'       => $c,
            ];
        }

        return [
            'from_date'    => $from_date,
            'to_date'      => $to_date,
            'voucher_type' => $voucher_type,
            'entries'      => $entries,
            'total_debit'  => $total_debit,
            'total_credit' => $total_credit,
        ];
    }

    // =========================================================================
    // ২. Party Ledger Report (Customer / Supplier / Broker)
    // =========================================================================
   public function get_parties_by_role($role = 'Customer')
{
    $role = ucfirst(strtolower(trim((string) $role)));
    if ($role === 'Supplier') {
        $types = ['Supplier', 'Both'];
    } elseif ($role === 'Broker') {
        $types = ['Broker'];
    } elseif ($role === 'Both') {
        $types = ['Both'];
    } else {
        $role  = 'Customer';
        $types = ['Customer', 'Both'];
    }

    if (!$this->db->table_exists('parties')) {
        return [];
    }

    $rows = $this->db->select('id, party_code, party_name, phone, party_type, opening_balance, opening_balance_side, current_balance, current_balance_side')
        ->from('parties')
        ->where('is_active', 1)
        ->where_in('party_type', $types)
        ->order_by('party_name', 'ASC')
        ->get()
        ->result();

    $parties = [];
    foreach ($rows as $r) {
        $parties[] = (object) [
            'id'                   => (int) $r->id,
            'party_code'           => $r->party_code ?? '',
            'name'                 => $r->party_name ?? ('Party #' . $r->id),
            'meta'                 => $r->phone ?? '',
            'party_type'           => $r->party_type ?? $role,
            'opening_balance'      => round((float) ($r->opening_balance ?? 0), 2),
            'opening_balance_side' => $r->opening_balance_side ?? 'Receivable',
            'current_balance'      => round((float) ($r->current_balance ?? 0), 2),
            'current_balance_side' => $r->current_balance_side ?? 'Receivable',
        ];
    }

    return $parties;
}

    private function get_role_party_ids($party_role)
    {
        $parties = $this->get_parties_by_role($party_role);
        $ids = [];
        foreach ($parties as $p) {
            $ids[] = (int) $p->id;
        }
        return $ids;
    }

    public function get_party_opening_balance($party_role, $party_id, $from_date)
    {
        $party_role = ucfirst(strtolower(trim((string) $party_role)));
        $party_id   = (int) $party_id;
        $from_date  = date('Y-m-d', strtotime($from_date));

        $target_ids = ($party_id > 0) ? [$party_id] : $this->get_role_party_ids($party_role);
        if (empty($target_ids)) {
            return 0.00;
        }

        $base_opening = 0.00;
        if ($this->db->table_exists('parties')) {
            $rows = $this->db->select('opening_balance, opening_balance_side')
                ->from('parties')
                ->where_in('id', $target_ids)
                ->get()
                ->result();

            foreach ($rows as $party) {
                $opAmt  = abs((float) ($party->opening_balance ?? 0));
                $signed = (($party->opening_balance_side ?? 'Receivable') === 'Payable') ? -$opAmt : $opAmt;
                $base_opening = round($base_opening + $signed, 2);
            }
        }

        $ledger_diff = 0.00;
        if ($this->db->table_exists('ledger_entries')) {
            $row = $this->db->select('
                COALESCE(SUM(debit_amount), 0) AS total_debit,
                COALESCE(SUM(credit_amount), 0) AS total_credit
            ', false)
                ->from('ledger_entries')
                ->where_in('party_id', $target_ids)
                ->where('entry_date <', $from_date)
                ->where('approval_status', 'approved')
                ->get()
                ->row();
            $ledger_diff = round((float) ($row->total_debit ?? 0) - (float) ($row->total_credit ?? 0), 2);
        }

        return round($base_opening + $ledger_diff, 2);
    }

  public function get_party_ledger($party_role = 'Customer', $party_id = 0, $from_date = null, $to_date = null)
{
    $party_role = ucfirst(strtolower(trim((string) $party_role)));
    $party_id   = (int) $party_id;
    $from_date  = $from_date ? date('Y-m-d', strtotime($from_date)) : date('Y-m-01');
    $to_date    = $to_date ? date('Y-m-d', strtotime($to_date)) : date('Y-m-d');

    $acc_map         = $this->get_account_map();
    $opening_balance = $this->get_party_opening_balance($party_role, $party_id, $from_date);
    $target_ids      = ($party_id > 0) ? [$party_id] : $this->get_role_party_ids($party_role);

    $raw_entries  = [];
    $total_debit  = 0.00;
    $total_credit = 0.00;

    if (!empty($target_ids) && $this->db->table_exists('ledger_entries')) {
        $raw_entries = $this->db->select('
            id, entry_date AS txn_date, voucher_no, voucher_type, account_id,
            reference_no, narration, debit_amount AS debit, credit_amount AS credit
        ', false)
            ->from('ledger_entries')
            ->where_in('party_id', $target_ids)
            ->where('entry_date >=', $from_date)
            ->where('entry_date <=', $to_date)
            ->where('voucher_type !=', 'Opening_Balance')
            ->where('approval_status', 'approved')
            ->order_by('entry_date', 'ASC')
            ->order_by('id', 'ASC')
            ->get()
            ->result();
    }

    $running = $opening_balance;
    $entries = [];
    foreach ($raw_entries as $r) {
        $aid          = (int) $r->account_id;
        $d            = round((float) ($r->debit ?? 0), 2);
        $c            = round((float) ($r->credit ?? 0), 2);
        $total_debit  = round($total_debit + $d, 2);
        $total_credit = round($total_credit + $c, 2);
        $running      = round($running + $d - $c, 2);
        $acc_info     = $acc_map[$aid] ?? ['code' => '', 'name' => ''];

        $entries[] = (object) [
            'id'              => (int) $r->id,
            'txn_date'        => $r->txn_date,
            'voucher_no'      => $r->voucher_no ?? '',
            'voucher_type'    => $r->voucher_type ?? '',
            'account_name'    => $acc_info['name'],
            'reference_no'    => $r->reference_no ?? '',
            'narration'       => $r->narration ?? '',
            'debit'           => $d,
            'credit'          => $c,
            'running_balance' => $running,
        ];
    }

    $selected_party = null;
    if ($party_id > 0) {
        foreach ($this->get_parties_by_role($party_role) as $p) {
            if ((int) $p->id === $party_id) {
                $selected_party = $p;
                break;
            }
        }
    }

    return [
        'party_role'      => $party_role,
        'party_id'        => $party_id,
        'selected_party'  => $selected_party,
        'from_date'       => $from_date,
        'to_date'         => $to_date,
        'opening_balance' => $opening_balance,
        'entries'         => $entries,
        'total_debit'     => $total_debit,
        'total_credit'    => $total_credit,
        'closing_balance' => $running,
    ];
}
public function get_party_due_summary($party_role = 'Customer', $q = '')
{
    $role = ucfirst(strtolower(trim((string) $party_role)));
    if (!in_array($role, ['Customer', 'Supplier', 'Broker', 'Both'], true)) {
        $role = 'Customer';
    }

    if ($role === 'Customer') {
        $types = ['Customer', 'Both'];
    } elseif ($role === 'Supplier') {
        $types = ['Supplier', 'Both'];
    } elseif ($role === 'Both') {
        $types = ['Both'];
    } else {
        $types = ['Broker'];
    }

    $q = trim((string) $q);

    if (!$this->db->table_exists('parties')) {
        return [
            'party_role'       => $role,
            'rows'             => [],
            'total_receivable' => 0.00,
            'total_payable'    => 0.00,
            'net_balance'      => 0.00,
        ];
    }

    $this->db->select('id, party_code, party_name, phone, party_type, current_balance, current_balance_side')
        ->from('parties')
        ->where('is_active', 1)
        ->where_in('party_type', $types);

    if ($q !== '') {
        $this->db->group_start()
            ->like('party_name', $q)
            ->or_like('party_code', $q)
            ->or_like('phone', $q)
            ->group_end();
    }

    $parties = $this->db->order_by('party_name', 'ASC')->get()->result();

    $rows             = [];
    $total_receivable = 0.00;
    $total_payable    = 0.00;

    foreach ($parties as $p) {
        $bal  = round((float) ($p->current_balance ?? 0), 2);
        $side = (($p->current_balance_side ?? 'Receivable') === 'Payable') ? 'Payable' : 'Receivable';

        if ($side === 'Payable') {
            $total_payable = round($total_payable + $bal, 2);
        } else {
            $total_receivable = round($total_receivable + $bal, 2);
        }

        $rows[] = (object) [
            'id'           => (int) $p->id,
            'party_code'   => $p->party_code ?? '',
            'party_name'   => $p->party_name ?? '',
            'phone'        => $p->phone ?? '',
            'party_type'   => $p->party_type ?? '',
            'balance'      => $bal,
            'balance_side' => $side,
        ];
    }

    // Receivable ও Payable পরস্পর বিয়োগ করে নেট ব্যালেন্স
    $net_balance = round(abs($total_receivable - $total_payable), 2);

    return [
        'party_role'       => $role,
        'rows'             => $rows,
        'total_receivable' => $total_receivable,
        'total_payable'    => $total_payable,
        'net_balance'      => $net_balance,
    ];
}
}