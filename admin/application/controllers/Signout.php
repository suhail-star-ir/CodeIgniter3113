<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Signout extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->session->sess_destroy();
        delete_cookie('ss_session');
        delete_cookie('ss_cookie');
        redirect('Signin/index');
        exit;
    }
}