<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
	public $sc_userid;
	public $sc_username;
	public $sc_useremail;
	public $sc_useravatar;

	function __construct()
	{
		parent::__construct();

		// COOKIE
		$slogin = $this->input->cookie('ss_cookie');
		if(!empty($slogin))
		{
			// $login_text = $this->encrypt->decode($slogin, SEC_ENC_CODE);
			$login_info        = explode("_", $slogin);
			$this->sc_username = $login_info[0];
			$is_login          = $login_info[1];
			$this->sc_userid   = $login_info[2];
			if($is_login != "islogin")
			{
				redirect('Signin/index');
			}
		} else {
			// SESSION
			$login = $this->session->userdata('sess_loggedin');
			if(!empty($login))
			{
				if($login != TRUE)
				{
					redirect('Signin/index');
				}
			}else{
				redirect('Signin/index');
			}
			$this->sc_userid     = $this->session->userdata('sess_id');
			$this->sc_username   = $this->session->userdata('sess_username');
			$this->sc_useremail  = $this->session->userdata('sess_email');
			$this->sc_useravatar = $this->session->userdata('sess_avatar');
		}
	}
}
