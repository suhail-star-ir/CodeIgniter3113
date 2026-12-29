<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_Model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}

	// CRUD

	// // Create
	// function CategoryCreate()
	// {
	// 	return $result;
	// }
	// Read
	// function CategoryReadAll()
	// {
	// 	return $this->db->get('articles')->result_array();
	// }
	// function CategoryReadAllActives()
	// {
	// 	return $result;
	// }
	function CategoryReadById($id)
	{
		return $this->db->get_where('categories', array('sscategories_id'=>$id), 1)->result_array();
	}
	// // Update
	// function CategoryUpdate()
	// {
	// 	return $result;
	// }
	// // Delete
	// function CategoryUpdate()
	// {
	// 	return $result;
	// }
}
