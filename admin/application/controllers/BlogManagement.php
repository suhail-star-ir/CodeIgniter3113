<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BlogManagement extends MY_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Blog_Model');
		$this->load->model('User_Model');
		$this->load->model('Category_Model');
	}

	public function index()
	{
		$this->template->load('Blog/blog_management', array(
			'PageTitle' => 'مديريت مطالب',
			'AllBlogs'  => $this->Blog_Model->BlogReadAll()
		));
	}

	public function NewBlog()
	{
		$this->template->load('Blog/blog_new', array(
			'PageTitle' => 'مطلب جديد'
		));
	}

	public function AuthForm()
	{
		$this->form_validation->set_rules(array(
			array(
				'field' => 'inptitle',
				'label' => 'موضوع',
				'rules' => 'required'
			),
			array(
				'field' => 'inpcategory',
				'label' => 'دسنه بندی',
				'rules' => 'required',
			),
			array(
				'field' => 'inpdetail',
				'label' => 'متن کامل',
				'rules' => 'required'
			)
		));
		if ($this->form_validation->run() == FALSE)
		{
			// $this->load->view('myform');
			redirect('BlogManagement/NewBlog');
		} else {
			echo '<pre>';
			print_r($_POST);
			print_r($_FILES);
			echo '</pre>';
		}
	}

	// public function EditBlog($id)
	// {
	// 	$this->template->load('Blog/blog_edit', array(
	// 		'PageTitle' => 'ويرايش مطلب'
	// 	));
	// }

	// public function ViewBlog($id)
	// {
	// 	$this->template->load('Blog/blog_view', array(
	// 		'PageTitle' => 'نمايش مطلب'
	// 	));
	// }

	// public function DeleteBlog($id)
	// {
	// }

	// public function ChangeStatus($id, $status)
	// {
	// }
}
