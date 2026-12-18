<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BlogManagement extends CI_Controller
{
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->template->load('Blog/blog_management', array(
			'PageTitle' => 'مديريت مطالب'
		));
	}

	public function NewBlog()
	{
		$this->template->load('Blog/blog_new', array(
			'PageTitle' => 'مطلب جديد'
		));
	}

	public function EditBlog($id)
	{
		$this->template->load('Blog/blog_edit', array(
			'PageTitle' => 'ويرايش مطلب'
		));
	}

	public function ViewBlog($id)
	{
		$this->template->load('Blog/blog_view', array(
			'PageTitle' => 'نمايش مطلب'
		));
	}

	public function DeleteBlog($id)
	{
	}

	public function ChangeStatus($id, $status)
	{
	}
}
