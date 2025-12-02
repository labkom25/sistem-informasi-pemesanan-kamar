<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AuthModel extends CI_Model
{
	public function get_customer($username, $password)
	{
		$this->db->where('username', $username);
		$this->db->where('password', $password);
		return $this->db->get('customers')->row();
	}

	public function get_admin($username, $password)
	{
		$this->db->where('username', $username);
		$this->db->where('password', $password);
		return $this->db->get('admins')->row();
	}

	public function register_customer($data)
	{
		return $this->db->insert('customers', $data);
	}

	public function is_username_taken($username)
	{
		$this->db->where('username', $username);
		$query = $this->db->get('customers');
		return $query->num_rows() > 0;
	}

	public function is_email_taken($email)
	{
		$this->db->where('email', $email);
		$query = $this->db->get('customers');
		return $query->num_rows() > 0;
	}

	public function reset_password($email, $new_password)
	{
		// Check if email exists in the database
		$query = $this->db->get_where('customers', ['email' => $email]);

		if ($query !== false && $query->num_rows() > 0) {
			// Update the password in the database
			$this->db->where('email', $email);
			$this->db->update('customers', ['password' => password_hash($new_password, PASSWORD_BCRYPT)]);
			return true;
		} else {
			return false;
		}
	}
}
