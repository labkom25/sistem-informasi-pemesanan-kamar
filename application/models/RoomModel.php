<?php
defined('BASEPATH') or exit('No direct script access allowed');

class RoomModel extends CI_Model
{
	// Menyimpan data room ke database
	public function insert_room($data)
	{
		return $this->db->insert('rooms', $data);
	}

	public function get_all_rooms()
	{
		$query = $this->db->get('rooms');
		return $query->result_array();
	}

	public function get_available_rooms()
	{
		$query = $this->db->order_by('roomType', 'ASC')
			->get('rooms');
		return $query->result_array();
	}

	// public function reduce_kouta($roomID, $amount = 1)
	// {
	// 	$this->db->set('kouta', 'kouta - ' . (int) $amount, FALSE);
	// 	$this->db->where('roomID', $roomID);
	// 	$this->db->update('rooms');

	// 	// Cek jika kouta menyentuh 0
	// 	$this->db->where('roomID', $roomID);
	// 	$room = $this->db->get('rooms')->row();
	// 	if ($room->kouta == 0) {
	// 		$this->db->set('status', 'booked');
	// 		$this->db->where('roomID', $roomID);
	// 		return $this->db->update('rooms');
	// 	}
	// 	return true;
	// }
	public function reduce_kouta($roomID, $amount = 1)
	{
		$this->db->set('kouta', 'kouta - ' . (int) $amount, FALSE);
		$this->db->where('roomID', $roomID);
		$this->db->update('rooms');

		// Cek jika kouta menyentuh 0
		$this->db->where('roomID', $roomID);
		$room = $this->db->get('rooms')->row();
		if ($room->kouta == 0) {
			$this->db->set('status', 'booked');
			$this->db->where('roomID', $roomID);
			$result = $this->db->update('rooms');
			if ($result) {
				echo "Status updated to booked for roomID: " . $roomID;
			} else {
				echo "Failed to update status for roomID: " . $roomID;
			}
		}
		return true;
	}

	public function update_room_status_and_kouta($roomID, $status, $kouta_increment)
	{
		$this->db->set('status', $status);
		$this->db->set('kouta', 'kouta + ' . (int) $kouta_increment, FALSE);
		$this->db->where('roomID', $roomID);
		return $this->db->update('rooms');
	}

	public function get_room_by_id($id)
	{
		return $this->db->get_where('rooms', ['roomID' => $id])->row_array();
	}

	public function update_room($id, $data)
	{
		$this->db->where('roomID', $id);
		$this->db->update('rooms', $data);
	}

	public function delete_room($id)
	{
		$this->db->where('roomID', $id);
		$this->db->delete('rooms');
	}

	public function updateRoomStatus($roomID, $status)
	{
		$this->db->where('roomID', $roomID);
		return $this->db->update('rooms', ['status' => $status]);
	}

	public function increaseRoomQuota($roomID)
	{
		$this->db->set('kouta', 'kouta + 1', FALSE);
		$this->db->where('roomID', $roomID);
		return $this->db->update('rooms');
	}

	// Dashboard
	public function get_total_rooms()
	{
		return $this->db->count_all('rooms'); // Total semua room
	}

	public function get_rooms_by_status($status)
	{
		$this->db->where('status', $status);
		return $this->db->count_all_results('rooms'); // Total room berdasarkan status
	}
}
