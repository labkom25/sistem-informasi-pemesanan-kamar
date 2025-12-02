<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('AdminModel');
		$this->load->library('session');
		$this->load->helper('url'); // Ensure URL helper is loaded
		$this->load->library('form_validation'); // Load form validation library
	}

	public function index()
	{
		$data['admins'] = $this->AdminModel->getadmins();
		$this->load->view('admin/index', $data);
	}

	public function add()
	{
		if ($this->input->method() == 'post') {
			$this->form_validation->set_rules('username', 'Username', 'required');
			$this->form_validation->set_rules('password', 'Password', 'required');
			$this->form_validation->set_rules('name', 'Name', 'required');

			if ($this->form_validation->run() === TRUE) {
				$username = $this->input->post('username');
				$password = password_hash($this->input->post('password'), PASSWORD_BCRYPT); // Encrypt password
				$name = $this->input->post('name');

				$data = [
					'username' => $username,
					'password' => $password,
					'name' => $name,
				];

				if ($this->AdminModel->insertAdmin($data)) {
					$this->session->set_flashdata('message', 'Admin berhasil ditambahkan!');
					redirect('admin/index');
				} else {
					$this->session->set_flashdata('message', 'Terjadi kesalahan, coba lagi.');
				}
			}

			$this->load->view('admin/add');
		} else {
			$this->load->view('admin/add');
		}
	}

	public function edit($username)
	{
		if ($this->input->server('REQUEST_METHOD') === 'POST') {
			$this->form_validation->set_rules('name', 'Nama', 'required');

			if ($this->form_validation->run() === TRUE) {
				$data = ['name' => $this->input->post('name')];
				if (!empty($this->input->post('password'))) {
					$data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT); // Encrypt password
				}

				if ($this->AdminModel->updateAdmin($username, $data)) {
					$this->session->set_flashdata('message', 'Admin berhasil diperbarui!');
					redirect('admin');
				} else {
					$this->session->set_flashdata('message', 'Terjadi kesalahan, coba lagi.');
				}
			}
		}

		$data['admin'] = $this->AdminModel->getAdminByUsername($username);
		if (!$data['admin']) {
			show_404();
		}
		$this->load->view('admin/edit', $data);
	}

	public function delete($username)
	{
		if ($this->AdminModel->deleteAdmin($username)) {
			$this->session->set_flashdata('message', 'Admin berhasil dihapus!');
		} else {
			$this->session->set_flashdata('message', 'Terjadi kesalahan, coba lagi.');
		}
		redirect('admin/index');
	}
}
