<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BookingsModel extends CI_Model
{
	protected $table = 'bookings';

	public function getAllBookings()
	{
		$this->db->select('bookingID, roomID, orderBy, noWhatsapp, checkIn, checkOut, paymentMethod, paymentProf, status, price, totalPrice');
		$this->db->from($this->table);
		return $this->db->get()->result_array();
	}

	public function getBookingsByUser($username)
	{
		$this->db->select('bookingID, roomID, orderBy, noWhatsapp, checkIn, checkOut, paymentMethod, paymentProf, status, price, totalPrice');
		$this->db->from($this->table);
		$this->db->where('orderBy', $username);
		return $this->db->get()->result_array();
	}
}
