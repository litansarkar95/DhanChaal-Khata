<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function index()
    {
       $data = array( );
       $data['title']  = 'Dashboard';
       $data['active'] = 'dashboard' ;
       $this->render('admin/dashboard', $data);
    }
}