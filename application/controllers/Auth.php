<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth_model');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect($this->get_home_redirect());
            return;
        }

        $data = [
            'title'   => 'Login',
            'setting' => $this->auth_model->get_site_setting(),
        ];
        
        $this->load->view('auth/login', $data);
    }

    private function get_home_redirect()
    {
        $user_type = strtolower((string)$this->session->userdata('user_type'));
        if ($user_type === 'member') {
            return 'member/dashboard';
        }
        if ($user_type === 'trainer') {
            return 'trainer/dashboard';
        }
        
        return 'admin';
    }

    public function login()
    {
        if (strtolower((string)$this->input->method()) !== 'post') {
            redirect(base_url() . "auth", "refresh"); 
            return;
        }

        $login_input = trim((string)$this->input->post('login_id', true));
        $password    = (string)$this->input->post('password');

        if ($login_input === '' || $password === '') {
            $this->session->set_flashdata('error', 'ইউজারনেম/ইমেইল/ফোন নম্বর এবং পাসওয়ার্ড দিন।');
            redirect(base_url() . "auth", "refresh"); 
            return;
        }

        $cred = $this->auth_model->get_credential_by_login($login_input);

        if (!$cred) {
            $this->session->set_flashdata('error', 'ভুল লগইন তথ্য বা অ্যাকাউন্ট পাওয়া যায়নি।');
            redirect(base_url() . "auth", "refresh");
            return;
        }

        if ((int)$cred->is_active !== 1) {
            $this->session->set_flashdata('error', 'আপনার অ্যাকাউন্টটি বর্তমানে নিষ্ক্রিয় আছে। অ্যাডমিনের সাথে যোগাযোগ করুন।');
            redirect(base_url() . "auth", "refresh");
            return;
        }

        if (!empty($cred->locked_until) && strtotime($cred->locked_until) > time()) {
            $until_str = date('h:i A', strtotime($cred->locked_until));
            $this->session->set_flashdata('error', "অনেকবার ভুল চেষ্টার কারণে অ্যাকাউন্টটি {$until_str} পর্যন্ত লক করা হয়েছে।");
            redirect(base_url() . "auth", "refresh");
            return;
        }

        if (!password_verify($password, (string)$cred->password_hash)) {
            $fail_res = $this->auth_model->record_failed_login($cred);
            if (!empty($fail_res['locked_until'])) {
                $until_str = date('h:i A', strtotime($fail_res['locked_until']));
                $this->session->set_flashdata('error', "অনেকবার ভুল পাসওয়ার্ড দেওয়ায় অ্যাকাউন্টটি {$until_str} পর্যন্ত লক করা হয়েছে।");
            } else {
                $this->session->set_flashdata('error', 'পাসওয়ার্ড সঠিক নয়।');
            }
            redirect(base_url() . "auth", "refresh");
            return;
        }

        if (method_exists($this->session, 'sess_regenerate')) {
            $this->session->sess_regenerate(true);
        }

        $this->auth_model->record_successful_login((int)$cred->id, $this->input->ip_address());
        $profile = $this->auth_model->get_user_profile($cred);

        $this->session->set_userdata([
            'logged_in'            => true,
            'credential_id'        => (int)$cred->id,
            'user_type'            => $cred->user_type,
            'user_id'              => (int)$cred->user_id,
            'role_id'              => (int)$cred->role_id,
            'role_name'            => $cred->role_name ?? null,
            'role_slug'            => $cred->role_slug ?? null,
            'username'             => $cred->username,
            'email'                => $profile['email'],
            'phone_no'             => $profile['phone'],
            'full_name'            => $profile['full_name'],
            'designation'          => $profile['designation'],
            'avatar_path'          => $profile['avatar_path'],
            'must_change_password' => (int)$cred->must_change_password,
        ]);

        if ((int)$cred->must_change_password === 1) {
            $this->session->set_flashdata('warning', 'নিরাপত্তার স্বার্থে আপনার পাসওয়ার্ড পরিবর্তন করুন।');
        } else {
            $this->session->set_flashdata('success', 'স্বাগতম, ' . $profile['full_name'] . '!');
        }

        redirect($this->get_home_redirect());
    }

    public function logout()
    {
        $this->session->unset_userdata([
            'logged_in',
            'credential_id',
            'user_type',
            'user_id',
            'role_id',
            'role_name',
            'role_slug',
            'username',
            'email',
            'phone_no',
            'full_name',
            'designation',
            'avatar_path',
            'must_change_password',
        ]);
        $this->session->sess_destroy();
        redirect(base_url() . "auth", "refresh");
    }
}