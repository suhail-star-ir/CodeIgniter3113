<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_Model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}

	// CRUD

	// // Create
	// function BlogCreate()
	// {
	// 	return $result;
	// }
	// Read
	function BlogReadAll()
	{
		return $this->db->get('articles')->result_array();
	}
	// function BlogReadAllActives()
	// {
	// 	return $result;
	// }
	function BlogReadById($conditaion)
	{
		return $this->db->get_where('articles', $conditaion, 1)->result_array();
	}
	// // Update
	// function BlogUpdate()
	// {
	// 	return $result;
	// }
	// // Delete
	// function BlogUpdate()
	// {
	// 	return $result;
	// }
}
