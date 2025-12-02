<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bookings extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('BookingsModel');
	}

	public function index()
	{
		$username = $this->session->userdata('customer_username');
		if ($username) {
			$data['bookings'] = $this->BookingsModel->getBookingsByUser($username);
			if (empty($data['bookings'])) {
				$data['message'] = 'Data not found';
			}
		} else {
			$data['message'] = 'You are not logged in. Please login to view your bookings.';
			$data['bookings'] = array();
		}
		$this->load->view('customer/bookings', $data);
	}

	public function view($bookingsId, $customer_username)
	{
		$data['booking'] = $this->BookingsModel->getBookingByIdAndUsername($bookingsId, $customer_username);
		$this->load->view('customer/', $data);
	}
}
