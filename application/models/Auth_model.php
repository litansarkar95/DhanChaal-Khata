<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    private $max_failed_attempts = 5;
    private $lock_minutes        = 15;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function normalize_login_input($raw)
    {
        $val = trim((string)$raw);
        // +880 বা 880 থাকলে 01XXXXXXXXX ফরম্যাটে রূপান্তর
        if (preg_match('/^\+?880(1\d{9})$/', $val, $m)) {
            return '0' . $m[1];
        }
        return $val;
    }

    /**
     * login_credential ও roles
     */
    public function get_credential_by_login($login_input)
    {
        $clean = $this->normalize_login_input($login_input);
        $lower = strtolower($clean);

        $has_roles = $this->db->table_exists('roles');
        $role_name_col = 'NULL AS role_name';
        $role_slug_col = 'NULL AS role_slug';

        if ($has_roles) {
            $role_name_col = $this->db->field_exists('role_name', 'roles')
                ? 'r.role_name'
                : ($this->db->field_exists('name', 'roles') ? 'r.name AS role_name' : 'NULL AS role_name');
            $role_slug_col = $this->db->field_exists('role_slug', 'roles')
                ? 'r.role_slug'
                : ($this->db->field_exists('slug', 'roles') ? 'r.slug AS role_slug' : 'NULL AS role_slug');
        }

        $this->db->select("lc.*, {$role_name_col}, {$role_slug_col}", false);
        $this->db->from('login_credential lc');
        if ($has_roles) {
            $this->db->join('roles r', 'r.id = lc.role_id', 'left');
        }
        $this->db->where('lc.deleted_at IS NULL', null, false);
        $this->db->group_start();
        $this->db->where('lc.username', $lower);
        $this->db->or_where('LOWER(lc.email)', $lower);
        $this->db->or_where('lc.phone_no', $clean);
        $this->db->group_end();
        $this->db->limit(1);

        return $this->db->get()->row();
    }

   
    public function get_user_profile($cred)
    {
        $user_type = strtolower(trim((string)($cred->user_type ?? '')));
        $user_id   = (int)($cred->user_id ?? 0);

        $profile = [
            'full_name'   => $cred->username ?? 'User',
            'designation' => $cred->role_name ?: ucfirst($user_type ?: 'User'),
            'avatar_path' => null,
            'phone'       => $cred->phone_no ?? null,
            'email'       => $cred->email ?? null,
        ];

        if ($user_id <= 0) {
            return $profile;
        }

        if ($user_type === 'staff' && $this->db->table_exists('staff')) {
            $row = $this->db->from('staff')
                ->where('id', $user_id)
                ->where('deleted_at IS NULL', null, false)
                ->limit(1)
                ->get()
                ->row();

            if ($row) {
                $profile['full_name']   = $row->full_name ?: $profile['full_name'];
                $profile['designation'] = $row->designation ?: ($cred->role_name ?: 'Staff');
                $profile['avatar_path'] = $row->avatar_path ?? null;
                $profile['phone']       = $row->mobile_number ?: $profile['phone'];
                $profile['email']       = $row->email ?: $profile['email'];
            }
            return $profile;
        }

//         if ($user_type === 'member') {
//             foreach (['members', 'customers'] as $tbl) {
//                 if ($this->db->table_exists($tbl)) {
//                     $q = $this->db->from($tbl)->where('id', $user_id);
//                     if ($this->db->field_exists('deleted_at', $tbl)) {
//                         $q->where('deleted_at IS NULL', null, false);
//                     }
//                     $row = $q->limit(1)->get()->row();
//                     if ($row) {
//                         $name = $row->full_name ?? ($row->name ?? ($row->customer_name ?? $profile['full_name']));
//                         $profile['full_name']   = $name ?: $profile['full_name'];
//                         $profile['designation'] = $cred->role_name ?: 'Member';
//                         $profile['avatar_path'] = $row->avatar_path ?? ($row->photo ?? null);
//                         $profile['phone']       = $row->mobile_number ?? ($row->phone ?? ($row->contact_no ?? $profile['phone']));
//                         $profile['email']       = $row->email ?? $profile['email'];
//                         return $profile;
//                     }
//                 }
//             }
//             return $profile;
//         }

     
       // }

        return $profile;
    }

    public function record_failed_login($cred)
    {
        $failed_count = (int)($cred->failed_login_count ?? 0) + 1;
        $update_data  = ['failed_login_count' => $failed_count];

        if ($failed_count >= $this->max_failed_attempts) {
            $update_data['locked_until']       = date('Y-m-d H:i:s', strtotime("+{$this->lock_minutes} minutes"));
            $update_data['failed_login_count'] = 0;
        }

        $this->db->where('id', (int)$cred->id)->update('login_credential', $update_data);
        return $update_data;
    }

    public function record_successful_login($credential_id, $ip_address = null)
    {
        $this->db->where('id', (int)$credential_id)->update('login_credential', [
            'failed_login_count' => 0,
            'locked_until'       => null,
            'last_login_at'      => date('Y-m-d H:i:s'),
            'last_login_ip'      => $ip_address ?: '0.0.0.0',
        ]);
    }

    public function get_site_setting()
    {
       
        if ($this->db->table_exists('settings')) {
            return $this->db->get('settings')->row();
        }
        return null;
    }
}