<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
	function __construct()
	{
		parent::__construct();



		$login = $this->session->userdata('sess_loggedin');
		if($login = TRUE)
		{
			$login = $this->session->userdata('sess_loggedin');
			if($login = TRUE)
			{
				// load
			} else {
				redirect('Signin');
			}
		} else {
			redirect('Signin');
		}
	}
}
