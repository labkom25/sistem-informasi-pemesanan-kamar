<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('AuthModel');
		$this->load->library('session');
	}

	public function adminLogin()
	{
		$this->load->view('auth/adminLogin');
	}
	public function forgot_password()
	{
		$this->load->view('auth/forgot_password');
	}
	public function do_reset_password()
	{
		$this->load->model('AuthModel');
		$email = $this->input->post('email');
		$new_password = $this->input->post('password');

		if ($this->AuthModel->reset_password($email, $new_password)) {
			// Redirect or load a view with success message
			$this->session->set_flashdata('success', 'Password has been reset successfully');
			redirect('auth/forgot_password');
		} else {
			// Redirect or load a view with error message
			$this->session->set_flashdata('error', 'Email not found');
			redirect('auth/forgot_password');
		}
	}

	public function do_adminlogin()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');

		if (empty($username) || empty($password)) {
			$this->session->set_flashdata('message', 'Username dan Password harus diisi.');
			redirect('auth/adminLogin');
		}

		$user = $this->AuthModel->get_admin($username, $password);
		if ($user) {
			$session_data = array(
				'username' => $user->username,
				'logged_in' => TRUE
			);
			$this->session->set_userdata($session_data);
			redirect('dashboard');
		} else {
			$this->session->set_flashdata('message', 'Username atau Password salah.');
			redirect('auth/adminLogin');
		}
	}

	public function customerLogin()
	{
		$this->load->view('auth/customerLogin');
	}


	public function register()
	{
		$this->load->view('auth/customerLogin');
	}

	public function do_register()
	{
		$username = $this->input->post('username');
		$email = $this->input->post('email');
		$password = $this->input->post('password');

		if ($this->AuthModel->is_username_taken($username)) {
			$this->session->set_flashdata('message', 'Username sudah terpakai.');
			redirect('auth/customerLogin');
			return;
		}

		if ($this->AuthModel->is_email_taken($email)) {
			$this->session->set_flashdata('message', 'Email sudah terpakai.');
			redirect('auth/customerLogin');
			return;
		}

		$data = array(
			'username' => $username,
			'email' => $email,
			'password' => md5($password)
		);

		if ($this->AuthModel->register_customer($data)) {
			$this->session->set_flashdata('message', 'Registrasi berhasil. Silakan login.');
			redirect('auth/customerLogin');
		} else {
			$this->session->set_flashdata('message', 'Registrasi gagal. Silakan coba lagi.');
			redirect('authcustomerLogin');
		}
	}

	// public function do_login()
	// {
	// 	$username = $this->input->post('username');
	// 	$password = md5($this->input->post('password'));

	// 	$customer = $this->AuthModel->get_customer($username, $password);

	// 	if ($customer) {
	// 		// Logika login berhasil
	// 		$this->session->set_userdata('customer_id', $customer->id);
	// 		$this->session->set_userdata('customer_username', $customer->username); // Simpan username dalam sesi
	// 		redirect('customer/index');
	// 	} else {
	// 		$this->session->set_flashdata('message', 'Login gagal. Username atau password salah.');
	// 		redirect('auth/customerLogin');
	// 	}
	// }

	public function do_login()
	{
		$username = $this->input->post('username');
		$password = md5($this->input->post('password'));

		$customer = $this->AuthModel->get_customer($username, $password);

		if ($customer) {
			$session_data = array(
				'customer_id' => $customer->id,
				'customer_username' => $customer->username,
				'logged_in' => TRUE
			);
			$this->session->set_userdata($session_data);
			redirect('customer/index');
		} else {
			$this->session->set_flashdata('message', 'Login gagal. Username atau password salah.');
			redirect('auth/customerLogin');
		}
	}

	public function detail($roomID)
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		} else {
			$this->load->model('RoomModel');
			$data['room'] = $this->RoomModel->get_room_by_id($roomID);

			if (!$data['room']) {
				show_404(); // Tampilkan halaman 404 jika room tidak ditemukan
			}

			$this->load->view('customer/detail', $data);
		}
	}

	public function booking_form($roomID)
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		} else {
			$data['room'] = $this->RoomModel->get_room_by_id($roomID);
			$data['username'] = $this->session->userdata('customer_username');
			$this->load->view('booking/form/', $data);
		}
	}

	public function logout()
	{
		$this->session->sess_destroy();
		$this->session->set_flashdata('message', 'Anda telah berhasil logout.');
		redirect('/');
	}
}
