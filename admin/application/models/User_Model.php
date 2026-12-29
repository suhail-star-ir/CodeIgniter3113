<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_Model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}

	// CRUD

	// // Create
	// function UserCreate()
	// {
	// 	return $result;
	// }
	// Read
	// function UserReadAll()
	// {
	// 	return $this->db->get('articles')->result_array();
	// }
	// function UserReadAllActives()
	// {
	// 	return $result;
	// }
	function UserReadById($id)
	{
		return $this->db->get_where('users', array('ssusers_id'=>$id), 1)->result_array();
	}
	// // Update
	// function UserUpdate()
	// {
	// 	return $result;
	// }
	// // Delete
	// function UserUpdate()
	// {
	// 	return $result;
	// }
}
