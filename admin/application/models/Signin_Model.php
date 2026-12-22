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
		$inpusername   = $this->input->post('inpusername', TRUE);
		$inppassword   = $this->input->post('inppassword', TRUE);
		$inprememberme = $this->input->post('inprememberme', TRUE);

		$user = $this->db->get_where('ss_users', array(
			"ssusers_username" => "$inpusername",
			"ssusers_password" => md5($inppassword),
			"ssusers_status" => 1
		), 1);
		$is = $user->num_rows();
		if($is > 0)
		{
			$dbuserid       = $user->row(0)->ssusers_id;
			$dbuseravatar   = $user->row(0)->ssusers_avatar;
			$dbuserusername = $user->row(0)->ssusers_username;
			$dbuseremail    = $user->row(0)->ssusers_email;
			// SESSION
			$this->session->set_userdata(array(
			    'sess_id'       => $dbuserid,
			    'sess_username' => $dbuserusername,
			    'sess_email'    => $dbuseremail,
			    'sess_avatar'   => $dbuseravatar,
			    'sess_loggedin' => TRUE
			));

			// Cookie
			if($inprememberme === 1)
			{
				$login_text = $dbuserusername.'_islogin_'.$dbuserid;
				// $cookie_value = $this->encrypt->encode($login_text, SEC_ENC_KEY);
				$this->input->set_cookie(array(
				    'name'     => 'ss_cookie',
				    // 'value'    => $cookie_value,
				    'value'    => $login_text,
				    'expire'   => time()+60*60*24*365
				));
			}

			redirect('Dashboard/index');
		} else {
			redirect('Signin/index');
		}
	}
}
