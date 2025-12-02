<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminModel extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
	}

	// Fungsi untuk mengambil daftar admin
	public function getAdmins()
	{
		// Ambil data username, password, name,
		$query = $this->db->select('username, name')->get('admins');
		return $query->result_array();
	}

	public function getAdminByUsername($username)
	{
		return $this->db->get_where('admins', ['username' => $username])->row_array();
	}

	public function insertAdmin($data)
	{
		// Menyimpan data user ke dalam tabel 'users'
		return $this->db->insert('admins', $data);
	}

	public function updateAdmin($username, $data)
	{
		$this->db->where('username', $username);
		$this->db->update('admins', $data);
	}

	public function deleteAdmin($username)
	{
		$this->db->where('username', $username);
		$this->db->delete('admins');
	}
}
