<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Balance_sheet_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function get_account_movements($as_on_date)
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

    public function get_balance_sheet($as_on_date = null, $hide_zero = true)
    {
        $as_on_date = $as_on_date ? date('Y-m-d', strtotime($as_on_date)) : date('Y-m-d');
        $accounts = $this->get_accounts_list();
        $movements = $this->get_account_movements($as_on_date);

        $assets = [
            'cash_bank'    => [],
            'other_assets' => [],
            'total'        => 0.00,
        ];
        $liabilities = [
            'items' => [],
            'total' => 0.00,
        ];
        $equity = [
            'items'           => [],
            'net_profit_loss' => 0.00,
            'total'           => 0.00,
        ];

        $total_income = 0.00;
        $total_expense = 0.00;

        foreach ($accounts as $acc) {
            $id = (int) $acc->id;
            $root_type = ucfirst(strtolower(trim((string) ($acc->root_type ?? ''))));
            $sys_tag = strtolower(trim((string) ($acc->system_tag ?? '')));
            $debit = $movements[$id]['debit'] ?? 0.00;
            $credit = $movements[$id]['credit'] ?? 0.00;

            if ($root_type === 'Assets' || $root_type === 'Asset') {
                $balance = round($debit - $credit, 2);
                if ($hide_zero && abs($balance) < 0.005) {
                    continue;
                }
                $item = (object) [
                    'id'           => $id,
                    'account_code' => $acc->account_code ?? '',
                    'account_name' => $acc->account_name ?? '',
                    'system_tag'   => $acc->system_tag ?? '',
                    'balance'      => $balance,
                ];
                if (in_array($sys_tag, ['cash', 'bank', 'petty_cash'], true)) {
                    $assets['cash_bank'][] = $item;
                } else {
                    $assets['other_assets'][] = $item;
                }
                $assets['total'] = round($assets['total'] + $balance, 2);
            } elseif ($root_type === 'Liabilities' || $root_type === 'Liability') {
                $balance = round($credit - $debit, 2);
                if ($hide_zero && abs($balance) < 0.005) {
                    continue;
                }
                $liabilities['items'][] = (object) [
                    'id'           => $id,
                    'account_code' => $acc->account_code ?? '',
                    'account_name' => $acc->account_name ?? '',
                    'system_tag'   => $acc->system_tag ?? '',
                    'balance'      => $balance,
                ];
                $liabilities['total'] = round($liabilities['total'] + $balance, 2);
            } elseif ($root_type === 'Equity') {
                $balance = round($credit - $debit, 2);
                if ($hide_zero && abs($balance) < 0.005) {
                    continue;
                }
                $equity['items'][] = (object) [
                    'id'           => $id,
                    'account_code' => $acc->account_code ?? '',
                    'account_name' => $acc->account_name ?? '',
                    'system_tag'   => $acc->system_tag ?? '',
                    'balance'      => $balance,
                ];
                $equity['total'] = round($equity['total'] + $balance, 2);
            } elseif ($root_type === 'Income' || $root_type === 'Revenue') {
                $total_income = round($total_income + ($credit - $debit), 2);
            } elseif ($root_type === 'Expense' || $root_type === 'Expenses') {
                $total_expense = round($total_expense + ($debit - $credit), 2);
            }
        }

        $net_profit_loss = round($total_income - $total_expense, 2);
        $equity['net_profit_loss'] = $net_profit_loss;
        $equity['total'] = round($equity['total'] + $net_profit_loss, 2);

        $total_liabilities_and_equity = round($liabilities['total'] + $equity['total'], 2);
        $difference = round($assets['total'] - $total_liabilities_and_equity, 2);

        return [
            'as_on_date'                   => $as_on_date,
            'assets'                       => $assets,
            'liabilities'                  => $liabilities,
            'equity'                       => $equity,
            'total_income'                 => $total_income,
            'total_expense'                => $total_expense,
            'total_liabilities_and_equity' => $total_liabilities_and_equity,
            'difference'                   => $difference,
            'is_balanced'                  => (abs($difference) < 0.01),
        ];
    }
}