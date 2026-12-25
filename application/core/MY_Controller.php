<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            $this->session->sess_destroy();
            redirect(base_url() . "auth", "refresh");
            exit;
        }
    }

     protected function render($view, $data = array())
    {
        $data['content'] = $this->load->view($view, $data, TRUE);
        $this->load->view('layouts/master', $data);
    }
}

