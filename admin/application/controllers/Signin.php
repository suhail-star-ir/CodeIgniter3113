<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Signin extends CI_Controller
{
	public function index()
	{
		$this->load->view('signin', array(
			'PageTitle' => 'ورود'
		));
	}
	public function auth()
	{
		$this->form_validation->set_rules(array(
			array(
			    'field' => 'inpusername',
			    'label' => 'نام کاربری',
			    'rules' => 'required|min_length[7]|max_length[11]'
			),
			array(
			    'field' => 'inppassword',
			    'label' => 'کلمه عبور',
			    'rules' => 'required|min_length[7]|max_length[11]'
			),
			array(
			    'field' => 'inprememberme',
			    'label' => 'من را بخ حاطر بسپار',
			    'rules' => 'is_natural_no_zero|exact_length[1]'
			)
		));
		$this->load->library('form_validation');
		if ($this->form_validation->run() == FALSE)
		{
			$this->load->view('signin', array(
				'PageTitle' => 'ورود'
			));
		} else {
			$this->load->model('Signin_Model');
			$this->Signin_Model->authlogin();
		}

	}
}
