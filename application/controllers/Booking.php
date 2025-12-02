<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Booking extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('BookingModel'); // Buat model ini jika belum ada
		$this->load->model('RoomModel');
	}

	public function form($roomID)
	{
		$data['room'] = $this->RoomModel->get_room_by_id($roomID);
		$this->load->view('booking/form', $data);
	}

	public function save()
	{
		$data = [
			'roomID' => $this->input->post('roomID'),
			'orderBy' => $this->session->userdata('customer_username'), // Ambil nama dari sesi login
			'noWhatsapp' => $this->input->post('nowa'),
			'checkIn' => $this->input->post('check_in'),
			'checkOut' => $this->input->post('check_out'),
			'paymentMethod' => $this->input->post('payment_method'),
			'paymentProf' => null,
			'status' => 'Pending',
			'kouta' => (int) $this->input->post('kouta'),
			'price' => (int) $this->input->post('price'),
			'totalPrice' => (int) $this->input->post('price_total'),
		];

		// Jika metode pembayaran adalah Transfer dan file bukti pembayaran di-upload
		if ($this->input->post('payment_method') == 'Transfer' && !empty($_FILES['payment_proof']['tmp_name'])) {
			$uploadPath = './uploads/payment_proof/';
			if (!is_dir($uploadPath)) {
				mkdir($uploadPath, 0777, true);  // Buat folder jika belum ada
			}

			$config['upload_path'] = $uploadPath;
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size'] = 5000; // Maksimum ukuran file 5MB

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('payment_proof')) {
				$data['paymentProf'] = $this->upload->data('file_name');
			} else {
				$this->session->set_flashdata('message', $this->upload->display_errors());
				redirect('booking/form/' . $data['roomID']);
				return;
			}
		}

		$bookingID = $this->BookingModel->saveBooking($data);

		if ($this->RoomModel->reduce_kouta($data['roomID'])) {
			$this->session->set_flashdata('message', 'Booking berhasil disimpan! Kuota berkurang! Booking ID: ' . $bookingID);
		} else {
			$this->session->set_flashdata('message', 'Booking gagal, kuota tidak berkurang! Booking ID: ' . $bookingID);
		}

		redirect('booking/success/' . $bookingID);
	}


	public function index()
	{
		$this->load->view('booking/form');
	}

	public function approve()
	{
		$bookingID = $this->input->post('bookingID');
		$noWhatsapp = $this->input->post('noWhatsapp');
		$name = $this->input->post('name'); // Nama pemesan
		$roomID = $this->input->post('roomID'); // ID kamar

		// Update status di database
		$this->load->model('BookingModel');
		$this->BookingModel->approveBooking($bookingID);

		// Update status room menjadi "Booked"
		$this->BookingModel->updateRoomStatus($roomID);

		// Buat tautan WhatsApp
		$message = "Hay $name, Pesanan Booking kamu untuk kamar $roomID sudah ter-Approve. Tunjukan pesan ini untuk melakukan Check In.";
		$whatsappLink = $this->createWhatsappLink($noWhatsapp, $message);

		echo json_encode(['status' => 'success', 'whatsappLink' => $whatsappLink]);
	}

	private function createWhatsappLink($noWhatsapp, $message)
	{
		if (substr($noWhatsapp, 0, 1) === '0') {
			$noWhatsapp = '62' . substr($noWhatsapp, 1);
		}

		$encodedMessage = urlencode($message);
		return "https://wa.me/" . $noWhatsapp . "?text=" . $encodedMessage;
	}

	private function createCancelWhatsappLink($noWhatsapp, $name, $roomID)
	{
		if (substr($noWhatsapp, 0, 1) === '0') {
			$noWhatsapp = '62' . substr($noWhatsapp, 1);
		}

		$message = "Mohon maaf $name, pesananan kamu untuk kamar $roomID dibatalkan. Untuk informasi lebih lanjut hubungi nomor dibawah ini: 084565789846";
		$encodedMessage = urlencode($message);
		return "https://wa.me/" . $noWhatsapp . "?text=" . $encodedMessage;
	}

	public function empty_room($roomID)
	{
		$this->load->model('RoomModel');
		if ($this->RoomModel->update_room_status_and_kouta($roomID, 'available', 1)) {
			$this->session->set_flashdata('message', 'Room status updated to available and kouta increased!');
		} else {
			$this->session->set_flashdata('message', 'Failed to update room status!');
		}
		redirect('room');
	}

	public function success($bookingID)
	{
		// Kirimkan bookingID ke view success
		$data['bookingID'] = $bookingID;

		// Tampilkan halaman success dengan membawa bookingID
		$this->load->view('booking/success', $data);
	}


	public function view_payment_proof($paymentProf)
	{
		// Ambil data gambar dari database
		$this->db->select('paymentProf');
		$this->db->from('bookings');
		$this->db->where('paymentProf', $paymentProf);  // Misal berdasarkan nama file atau ID
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			$data = $query->row_array();
			$imageData = $data['paymentProf']; // Binary data

			// Set header untuk gambar
			header("Content-Type: image/jpeg"); // Sesuaikan dengan jenis gambar (jpeg, png, dll)
			echo $imageData; // Tampilkan gambar
		} else {
			// Tampilkan pesan jika gambar tidak ditemukan
			echo "Gambar tidak ditemukan.";
		}
	}
	public function manage()
	{
		$this->load->model('BookingModel');
		$data['bookings'] = $this->BookingModel->getAllBookings();
		if ($data['bookings'] === false || empty($data['bookings'])) {
			$data['bookings'] = []; // Pastikan selalu berupa array
			$this->session->set_flashdata('error', 'Tidak ada data booking yang ditemukan.');
		}
		// Ambil nilai bulan, tahun, dan status dari query string
		$month = $this->input->get('month');
		$year = $this->input->get('year');
		$status = $this->input->get('status');

		log_message('debug', 'Filter values: month=' . $month . ', year=' . $year . ', status=' . $status);

		// Jika bulan, tahun, dan status dipilih, filter data booking
		if ($month || $year || $status) {
			$data['bookings'] = $this->BookingModel->getBookingsByFilter($month, $year, $status);
		} else {
			$data['bookings'] = $this->BookingModel->getAllBookings();
		}

		if ($data['bookings'] === false || empty($data['bookings'])) {
			$data['bookings'] = []; // Pastikan selalu berupa array
			$this->session->set_flashdata('error', 'Tidak ada data booking yang ditemukan.');
		}

		$data['user_login'] = $this->session->userdata('username');
		$this->load->view('booking/manage', $data);
	}

	public function isBookingComplete($bookingID)
	{
		$this->db->select('status');
		$this->db->from('bookings');
		$this->db->where('bookingID', $bookingID);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			$result = $query->row();
			return $result->status === 'Selesai';
		} else {
			return false;
		}
	}

	public function completeBooking()
	{
		$bookingID = $this->input->post('bookingID');
		$roomID = $this->input->post('roomID');

		log_message('debug', 'completeBooking: bookingID=' . $bookingID . ', roomID=' . $roomID);



		// Your existing logic for completing the booking
		$this->load->model('RoomModel');

		// Update status booking
		$updated = $this->BookingModel->updateBookingStatus($bookingID, 'Selesai');
		if ($updated) {
			$quotaUpdated = $this->RoomModel->increaseRoomQuota($roomID);
			if ($quotaUpdated) {
				echo json_encode(['status' => 'success', 'message' => 'Booking berhasil diselesaikan dan kuota ditambah.']);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Gagal menambah kuota kamar.']);
			}
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Gagal menyelesaikan booking.']);
		}

		// Mark the booking as complete
		$this->BookingModel->markBookingAsComplete($bookingID);
	}
	public function cancel()
	{
		$bookingID = $this->input->post('bookingID');
		$roomID = $this->input->post('roomID');

		log_message('debug', 'Cancel request received: bookingID=' . $bookingID . ', roomID=' . $roomID);

		// Ambil data booking untuk mendapatkan nomor WhatsApp dan nama pemesan
		$booking = $this->BookingModel->getBookingByID($bookingID);
		if (!$booking) {
			log_message('error', 'Booking not found: bookingID=' . $bookingID);
			echo json_encode(['status' => 'error', 'message' => 'Booking tidak ditemukan.']);
			return;
		}

		$noWhatsapp = $booking['noWhatsapp'];
		$name = $booking['orderBy'];

		log_message('debug', 'Booking details: noWhatsapp=' . $noWhatsapp . ', name=' . $name);

		// Update status booking to 'Cancelled'
		$updated = $this->BookingModel->updateBookingStatus($bookingID, 'Cancelled');
		if ($updated) {
			// Update room availability or any other necessary fields
			$quotaUpdated = $this->RoomModel->increaseRoomQuota($roomID);
			if ($quotaUpdated) {
				// Buat tautan WhatsApp untuk notifikasi pembatalan
				$whatsappLink = $this->createCancelWhatsappLink($noWhatsapp, $name, $roomID);
				log_message('debug', 'Booking cancelled successfully: bookingID=' . $bookingID);
				echo json_encode(['status' => 'success', 'message' => 'Booking berhasil dibatalkan dan kuota ditambah.', 'whatsappLink' => $whatsappLink]);
			} else {
				log_message('error', 'Failed to increase room quota: roomID=' . $roomID);
				echo json_encode(['status' => 'error', 'message' => 'Gagal menambah kuota kamar.']);
			}
		} else {
			log_message('error', 'Failed to cancel booking: bookingID=' . $bookingID);
			echo json_encode(['status' => 'error', 'message' => 'Gagal membatalkan booking.']);
		}
	}
}
