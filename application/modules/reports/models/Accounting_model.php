<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Accounting_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function get_accounts_list()
    {
        if ($this->db->table_exists('chart_of_accounts')) {
            return $this->db->from('chart_of_accounts')
                ->where('is_active', 1)
                ->order_by('account_code', 'ASC')
                ->get()
                ->result();
        }

        $legacy = $this->db->from('acc_chart_of_accounts')
            ->where('is_active', 1)
            ->order_by('code', 'ASC')
            ->get()
            ->result();

        $mapped = [];
        foreach ($legacy as $row) {
            $mapped[] = (object) [
                'id'           => (int) $row->id,
                'account_code' => $row->code ?? '',
                'account_name' => $row->title ?? '',
                'root_type'    => $row->root_type ?? '',
                'system_tag'   => $row->head_tag ?? '',
            ];
        }
        return $mapped;
    }

    private function get_cumulative_movements($as_on_date)
    {
        $as_on_date = date('Y-m-d', strtotime($as_on_date));
        $movements = [];

        if ($this->db->table_exists('ledger_entries')) {
            $rows = $this->db->select('
                account_id AS coa_id,
                COALESCE(SUM(debit_amount), 0) AS total_debit,
                COALESCE(SUM(credit_amount), 0) AS total_credit
            ', false)
                ->from('ledger_entries')
                ->where('entry_date <=', $as_on_date)
                ->where('approval_status', 'approved')
                ->group_by('account_id')
                ->get()
                ->result();

            foreach ($rows as $r) {
                $movements[(int) $r->coa_id] = [
                    'debit'  => round((float) $r->total_debit, 2),
                    'credit' => round((float) $r->total_credit, 2),
                ];
            }
            return $movements;
        }

        if ($this->db->table_exists('acc_transactions')) {
            $rows = $this->db->select('
                coa_id,
                COALESCE(SUM(debit), 0) AS total_debit,
                COALESCE(SUM(credit), 0) AS total_credit
            ', false)
                ->from('acc_transactions')
                ->where('txn_date <=', $as_on_date)
                ->where('status', 'approved')
                ->group_by('coa_id')
                ->get()
                ->result();

            foreach ($rows as $r) {
                $movements[(int) $r->coa_id] = [
                    'debit'  => round((float) $r->total_debit, 2),
                    'credit' => round((float) $r->total_credit, 2),
                ];
            }
        }

        return $movements;
    }

    private function get_period_movements($from_date, $to_date)
    {
        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date   = date('Y-m-d', strtotime($to_date));
        $movements = [];

        if ($this->db->table_exists('ledger_entries')) {
            $rows = $this->db->select('
                account_id AS coa_id,
                COALESCE(SUM(debit_amount), 0) AS total_debit,
                COALESCE(SUM(credit_amount), 0) AS total_credit
            ', false)
                ->from('ledger_entries')
                ->where('entry_date >=', $from_date)
                ->where('entry_date <=', $to_date)
                ->where('approval_status', 'approved')
                ->group_by('account_id')
                ->get()
                ->result();

            foreach ($rows as $r) {
                $movements[(int) $r->coa_id] = [
                    'debit'  => round((float) $r->total_debit, 2),
                    'credit' => round((float) $r->total_credit, 2),
                ];
            }
            return $movements;
        }

        if ($this->db->table_exists('acc_transactions')) {
            $rows = $this->db->select('
                coa_id,
                COALESCE(SUM(debit), 0) AS total_debit,
                COALESCE(SUM(credit), 0) AS total_credit
            ', false)
                ->from('acc_transactions')
                ->where('txn_date >=', $from_date)
                ->where('txn_date <=', $to_date)
                ->where('status', 'approved')
                ->group_by('coa_id')
                ->get()
                ->result();

            foreach ($rows as $r) {
                $movements[(int) $r->coa_id] = [
                    'debit'  => round((float) $r->total_debit, 2),
                    'credit' => round((float) $r->total_credit, 2),
                ];
            }
        }

        return $movements;
    }

    private function get_party_balances()
    {
        $receivable = 0.00;
        $payable    = 0.00;

        if ($this->db->table_exists('parties')) {
            $rows = $this->db->select('party_type, COALESCE(current_balance, 0) AS bal', false)
                ->from('parties')
                ->where('is_active', 1)
                ->get()
                ->result();

            foreach ($rows as $r) {
                $type = strtolower(trim((string) ($r->party_type ?? '')));
                $bal  = (float) ($r->bal ?? 0);
                if (in_array($type, ['customer', 'both'], true) && $bal > 0) {
                    $receivable = round($receivable + $bal, 2);
                }
                if (in_array($type, ['supplier', 'both'], true)) {
                    $payable = round($payable + abs($bal < 0 ? $bal : ($type === 'supplier' ? $bal : 0)), 2);
                }
            }
        }

        return [
            'customer_receivable' => $receivable,
            'supplier_payable'    => $payable,
        ];
    }

    private function get_last_six_months_chart($as_on_date, array $accounts)
    {
        $labels  = [];
        $income  = [];
        $expense = [];

        $inc_ids = [];
        $exp_ids = [];
        foreach ($accounts as $acc) {
            $rt = strtolower(trim((string) ($acc->root_type ?? '')));
            if (in_array($rt, ['income', 'revenue'], true)) {
                $inc_ids[] = (int) $acc->id;
            } elseif (in_array($rt, ['expense', 'expenses'], true)) {
                $exp_ids[] = (int) $acc->id;
            }
        }

        $base_ts = strtotime(date('Y-m-01', strtotime($as_on_date)));
        for ($i = 5; $i >= 0; $i--) {
            $m_start = date('Y-m-01', strtotime("-{$i} months", $base_ts));
            $m_end   = ($i === 0) ? date('Y-m-d', strtotime($as_on_date)) : date('Y-m-t', strtotime($m_start));
            $labels[] = date('M Y', strtotime($m_start));

            $inc_val = 0.00;
            $exp_val = 0.00;

            if ($m_start <= $m_end && (!empty($inc_ids) || !empty($exp_ids))) {
                $move = $this->get_period_movements($m_start, $m_end);
                foreach ($inc_ids as $aid) {
                    $inc_val = round($inc_val + (($move[$aid]['credit'] ?? 0) - ($move[$aid]['debit'] ?? 0)), 2);
                }
                foreach ($exp_ids as $aid) {
                    $exp_val = round($exp_val + (($move[$aid]['debit'] ?? 0) - ($move[$aid]['credit'] ?? 0)), 2);
                }
            }

            $income[]  = max(0.00, $inc_val);
            $expense[] = max(0.00, $exp_val);
        }

        return [
            'labels'  => $labels,
            'income'  => $income,
            'expense' => $expense,
        ];
    }

    public function get_recent_entries($limit = 8)
    {
        $limit = max(1, (int) $limit);
        $accounts = $this->get_accounts_list();
        $acc_map = [];
        foreach ($accounts as $a) {
            $acc_map[(int) $a->id] = $a->account_name ?? '';
        }

        $raw = [];
        if ($this->db->table_exists('ledger_entries')) {
            $raw = $this->db->select('
                id,
                entry_date AS txn_date,
                voucher_no,
                voucher_type,
                account_id,
                narration,
                debit_amount AS debit,
                credit_amount AS credit
            ', false)
                ->from('ledger_entries')
                ->where('approval_status', 'approved')
                ->order_by('entry_date', 'DESC')
                ->order_by('id', 'DESC')
                ->limit($limit)
                ->get()
                ->result();
        } elseif ($this->db->table_exists('acc_transactions')) {
            $raw = $this->db->select('
                id,
                txn_date,
                voucher_no,
                voucher_type,
                coa_id AS account_id,
                narration,
                debit,
                credit
            ', false)
                ->from('acc_transactions')
                ->where('status', 'approved')
                ->order_by('txn_date', 'DESC')
                ->order_by('id', 'DESC')
                ->limit($limit)
                ->get()
                ->result();
        }

        $out = [];
        foreach ($raw as $r) {
            $aid = (int) $r->account_id;
            $out[] = (object) [
                'id'           => (int) $r->id,
                'txn_date'     => $r->txn_date,
                'voucher_no'   => $r->voucher_no ?? '',
                'voucher_type' => $r->voucher_type ?? '',
                'account_name' => $acc_map[$aid] ?? '',
                'narration'    => $r->narration ?? '',
                'debit'        => round((float) ($r->debit ?? 0), 2),
                'credit'       => round((float) ($r->credit ?? 0), 2),
            ];
        }
        return $out;
    }

    public function get_summary($as_on_date = null, $month_start = null)
    {
        $as_on_date  = $as_on_date ? date('Y-m-d', strtotime($as_on_date)) : date('Y-m-d');
        $month_start = $month_start ? date('Y-m-d', strtotime($month_start)) : date('Y-m-01', strtotime($as_on_date));

        $accounts    = $this->get_accounts_list();
        $cum_move    = $this->get_cumulative_movements($as_on_date);
        $period_move = $this->get_period_movements($month_start, $as_on_date);
        $party_bal   = $this->get_party_balances();

        $total_assets      = 0.00;
        $cash_bank_balance = 0.00;
        $total_liabilities = 0.00;
        $total_equity_base = 0.00;
        $cum_income        = 0.00;
        $cum_expense       = 0.00;
        $mtd_income        = 0.00;
        $mtd_expense       = 0.00;

        foreach ($accounts as $acc) {
            $id        = (int) $acc->id;
            $root_type = strtolower(trim((string) ($acc->root_type ?? '')));
            $sys_tag   = strtolower(trim((string) ($acc->system_tag ?? '')));
            $c_dr      = $cum_move[$id]['debit'] ?? 0.00;
            $c_cr      = $cum_move[$id]['credit'] ?? 0.00;
            $p_dr      = $period_move[$id]['debit'] ?? 0.00;
            $p_cr      = $period_move[$id]['credit'] ?? 0.00;

            if (in_array($root_type, ['assets', 'asset'], true)) {
                $bal = round($c_dr - $c_cr, 2);
                $total_assets = round($total_assets + $bal, 2);
                if (in_array($sys_tag, ['cash', 'bank', 'petty_cash'], true)) {
                    $cash_bank_balance = round($cash_bank_balance + $bal, 2);
                }
            } elseif (in_array($root_type, ['liabilities', 'liability'], true)) {
                $bal = round($c_cr - $c_dr, 2);
                $total_liabilities = round($total_liabilities + $bal, 2);
            } elseif ($root_type === 'equity') {
                $bal = round($c_cr - $c_dr, 2);
                $total_equity_base = round($total_equity_base + $bal, 2);
            } elseif (in_array($root_type, ['income', 'revenue'], true)) {
                $cum_income = round($cum_income + ($c_cr - $c_dr), 2);
                $mtd_income = round($mtd_income + ($p_cr - $p_dr), 2);
            } elseif (in_array($root_type, ['expense', 'expenses'], true)) {
                $cum_expense = round($cum_expense + ($c_dr - $c_cr), 2);
                $mtd_expense = round($mtd_expense + ($p_dr - $p_cr), 2);
            }
        }

        $cum_net_profit = round($cum_income - $cum_expense, 2);
        $total_equity   = round($total_equity_base + $cum_net_profit, 2);
        $total_liab_eq  = round($total_liabilities + $total_equity, 2);
        $mtd_net_profit = round($mtd_income - $mtd_expense, 2);

        return [
            'as_on_date'          => $as_on_date,
            'month_start'         => $month_start,
            'total_assets'        => $total_assets,
            'cash_bank_balance'   => $cash_bank_balance,
            'total_liabilities'   => $total_liabilities,
            'total_equity'        => $total_equity,
            'total_liab_eq'       => $total_liab_eq,
            'customer_receivable' => $party_bal['customer_receivable'],
            'supplier_payable'    => $party_bal['supplier_payable'],
            'mtd_income'          => $mtd_income,
            'mtd_expense'         => $mtd_expense,
            'mtd_net_profit'      => $mtd_net_profit,
            'is_mtd_profit'       => ($mtd_net_profit >= 0),
            'monthly_chart'       => $this->get_last_six_months_chart($as_on_date, $accounts),
            'recent_entries'      => $this->get_recent_entries(8),
        ];
    }
}