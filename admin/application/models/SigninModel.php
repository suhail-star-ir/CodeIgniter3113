<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SigninModel extends CI_Model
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
	}
}
