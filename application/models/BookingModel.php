<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BookingModel extends CI_Model
{
	public function getRoomById($roomID)
	{
		return $this->db->get_where('rooms', ['roomID' => $roomID])->row_array();
	}

	public function saveBooking($data)
	{
		$this->db->insert('bookings', $data);
		return $this->db->insert_id();
	}

	public function updateRoomStatus($roomID)
	{
		$this->db->where('roomID', $roomID);
		$this->db->update('rooms', ['status' => 'Booked']);
	}

	public function getAllBookings()
	{
		$this->db->select('bookingID, roomID, orderBy, noWhatsapp, checkIn, checkOut, paymentMethod, paymentProf, status, price, totalPrice');
		$this->db->from('bookings');
		$query = $this->db->get();
		return $query->result_array();
	}

	public function getBookingsByFilter($month = null, $year = null, $status = null)
	{
		$this->db->select('*');
		$this->db->from('bookings');

		if ($month) {
			$this->db->where('MONTH(checkIn)', $month);
		}

		if ($year) {
			$this->db->where('YEAR(checkIn)', $year);
		}

		if ($status) {
			$this->db->where('status', $status);
		}

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return false;
		}
	}
	public function approveBooking($bookingID)
	{
		$this->db->where('bookingID', $bookingID);
		$this->db->update('bookings', ['status' => 'Approved']);
	}

	public function getBookingById($bookingID)
	{
		return $this->db->get_where('bookings', ['bookingID' => $bookingID])->row_array();
	}
	public function isBookingComplete($bookingId)
	{
		$this->db->select('is_complete');
		$this->db->from('bookings');
		$this->db->where('id', $bookingId);
		$query = $this->db->get();
		$result = $query->row();

		return $result && $result->is_complete;
	}

	public function markBookingAsComplete($bookingId)
	{
		$this->db->where('id', $bookingId);
		$this->db->update('bookings', ['is_complete' => 1]);
	}
	//Dashboard
	public function get_total_bookings_month()
	{
		$this->db->where('MONTH(checkIn)', date('m'));
		$this->db->where('YEAR(checkIn)', date('Y'));
		return $this->db->count_all_results('bookings'); // Total booking bulan ini
	}

	public function updateBookingStatus($bookingID, $status)
	{
		$this->db->where('bookingID', $bookingID);
		return $this->db->update('bookings', ['status' => $status]);
	}
}
