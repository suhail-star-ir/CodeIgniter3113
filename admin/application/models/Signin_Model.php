<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Signin_Model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}

	function authlogin()
	{

		echo '<pre>';
		echo '<p>model</p>';
		print_r($_POST);
		print_r($_FILES);
		echo '</pre>';


		$this->db->select('ssusers_username', 'ssusers_password', 'ssusers_status');
		$this->db->where('ssusers_username', $_POST['inpusername']);
		$this->db->where('ssusers_password', $_POST['inppassword']);
		$this->db->where('ssusers_status', 1);
		$this->db->from('ss_users');
		$this->db->limit(1);
		$is = $this->db->count_all_results();
		if($is > 0)
		{
			echo $is;
			$this->session->set_userdata(array(
			    'sess_id'       => 'johndoe',
			    'sess_username' => 'johndoe',
			    'sess_email'    => 'johndoe@some-site.com',
			    'sess_loggedin' => TRUE
			));





			$_POST['inprememberme'];
			redirect('Dashboard');
		} else {
			redirect('Signin');
		}
	}
}
