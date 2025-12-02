<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('template/head'); ?>
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
</head>

<body>
	<?php $this->load->view('template/header'); ?>
	<?php $this->load->view('template/sidebar'); ?>

	<main id="main" class="main">
		<div class="pagetitle">
			<h1>List Bookings</h1>
			<nav>
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?= base_url('dashboard'); ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?= base_url('room'); ?>">Rooms</a></li>
					<li class="breadcrumb-item active">List Bookings</li>
				</ol>
			</nav>
		</div>

		<section class="section">
			<div class="container mt-5">
				<!-- Filter Form -->
				<form method="GET" action="<?= site_url('booking/manage'); ?>">
					<div class="row mb-3">
						<div class="col-md-3">
							<select name="month" class="form-control">
								<option value="">Pilih Bulan</option>
								<?php for ($month = 1; $month <= 12; $month++) {
									$selected = (isset($_GET['month']) && $_GET['month'] == $month) ? 'selected' : '';
									echo "<option value='$month' $selected>" . date('F', mktime(0, 0, 0, $month, 10)) . "</option>";
								} ?>
							</select>
						</div>
						<div class="col-md-3">
							<select name="year" class="form-control">
								<option value="">Pilih Tahun</option>
								<?php $currentYear = date('Y');
								for ($year = 2020; $year <= $currentYear; $year++) {
									$selected = (isset($_GET['year']) && $_GET['year'] == $year) ? 'selected' : '';
									echo "<option value='$year' $selected>$year</option>";
								} ?>
							</select>
						</div>
						<div class="col-md-3">
							<select name="status" class="form-control">
								<option value="">Status</option>
								<option value="Pending">Pending</option>
								<option value="Approved">Approved</option>
								<option value="Selesai">Selesai</option>
							</select>
						</div>
						<div class="col-md-3">
							<button type="submit" class="btn btn-primary">Filter</button>
						</div>
					</div>
				</form>

				<!-- Booking Table -->
				<table id="bookingTable" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>ID Booking</th>
							<th>ID Kamar</th>
							<th>Pemesan</th>
							<th>No Whatsapp</th>
							<th>Check-In</th>
							<th>Check-Out</th>
							<th>Harga Permalam</th>
							<th>Total Harga</th>
							<th>Metode Pembayaran</th>
							<th>Bukti Pembayaran</th>
							<th>Status</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($bookings as $booking) : ?>
							<tr>
								<td><?= $booking['bookingID']; ?></td>
								<td><?= $booking['roomID']; ?></td>
								<td><?= $booking['orderBy']; ?></td>
								<td><?= $booking['noWhatsapp']; ?></td>
								<td><?= $booking['checkIn']; ?></td>
								<td><?= $booking['checkOut']; ?></td>
								<td><?= 'Rp' . number_format($booking['price'], 0, ',', '.'); ?></td>
								<td><?= 'Rp' . number_format($booking['totalPrice'], 0, ',', '.'); ?></td>
								<td><?= $booking['paymentMethod']; ?></td>
								<td>
									<?php if ($booking['paymentProf']) : ?>
										<a href="<?= base_url('uploads/payment_proof/' . $booking['paymentProf']); ?>" target="_blank">Lihat Bukti Pembayaran</a>
									<?php else : ?>
										Tidak ada bukti pembayaran
									<?php endif; ?>
								</td>
								<td><?= $booking['status']; ?></td>
								<td class="d-flex justify-content-between">
									<?php if ($booking['status'] === 'Pending') : ?>
										<button class="btn btn-success approve-btn" data-id="<?= $booking['bookingID']; ?>" data-wa="<?= $booking['noWhatsapp']; ?>" data-name="<?= $booking['orderBy']; ?>" data-room="<?= $booking['roomID']; ?>">Approve</button>
										<button class="btn btn-danger cancel-btn" data-id="<?= $booking['bookingID']; ?>" data-room="<?= $booking['roomID']; ?>">Batalkan Booking</button>
									<?php elseif ($booking['status'] === 'Approved') : ?>
										<button class="btn btn-warning selesai-btn" data-id="<?= $booking['bookingID']; ?>" data-room="<?= $booking['roomID']; ?>">Selesaikan Booking</button>
										<button class="btn btn-danger cancel-btn" data-id="<?= $booking['bookingID']; ?>" data-room="<?= $booking['roomID']; ?>">Batalkan Booking</button>
									<?php elseif ($booking['status'] === 'Selesai') : ?>
										<button class="btn btn-secondary" disabled>Selesai</button>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</section>
	</main>

	<?php $this->load->view('template/footer'); ?>
	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		$(document).ready(function() {
			$('#bookingTable').DataTable({
				scrollX: true,
				dom: 'Bfrtip',
				searching: false, // Disable the search box
				buttons: [{
						extend: 'excelHtml5',
						title: 'Data Booking',
						exportOptions: {
							columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 10]
						}
					},
					{
						extend: 'pdfHtml5',
						title: 'Data Booking',
						exportOptions: {
							columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 10]
						},
						orientation: 'landscape',
						pageSize: 'A4',
						customize: function(doc) {
							doc.content[1].table.widths = ['10%', '10%', '10%', '10%', '10%', '10%', '10%', '10%', '10%', '10%'];
							doc.styles.tableBodyEven = {
								alignment: 'center'
							};
							doc.styles.tableBodyOdd = {
								alignment: 'center'
							};
							doc.styles.tableHeader = {
								alignment: 'center',
								bold: true,
								fillColor: '#000080',
								color: 'white'
							};
						}
					}
				]
			});
		});

		$(document).on('click', '.approve-btn', function() {
			const bookingID = $(this).data('id');
			const noWhatsapp = $(this).data('wa');
			const name = $(this).data('name');
			const roomID = $(this).data('room');
			Swal.fire({
				title: 'Konfirmasi',
				text: "Apakah Anda yakin ingin meng-approve booking ini?",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Ya, Approve!'
			}).then((result) => {
				if (result.isConfirmed) {
					$.ajax({
						url: "<?= site_url('booking/approve'); ?>",
						method: "POST",
						data: {
							bookingID: bookingID,
							noWhatsapp: noWhatsapp,
							name: name,
							roomID: roomID
						},
						success: function(response) {
							const data = JSON.parse(response);
							Swal.fire({
								title: 'Approved!',
								text: 'Booking telah di-approve. Klik OK untuk mengirim pesan WhatsApp.',
								icon: 'success'
							}).then(() => {
								window.open(data.whatsappLink, '_blank');
								location.reload();
							});
						},
						error: function() {
							Swal.fire('Error!', 'Terjadi kesalahan. Silakan coba lagi.', 'error');
						}
					});
				}
			});
		});
	</script>
	<script>
		$(document).on('click', '.selesai-btn', function() {
			const bookingID = $(this).data('id');
			const roomID = $(this).data('room');
			const button = $(this); // Store reference to the button

			if (confirm('Apakah Anda yakin ingin menyelesaikan booking ini?')) {
				$.ajax({
					url: "<?= base_url('Booking/completeBooking'); ?>",
					type: "POST",
					data: {
						bookingID: bookingID,
						roomID: roomID
					},
					success: function(response) {
						const res = JSON.parse(response);
						alert(res.message);
						if (res.status === 'success') {
							button.text('Selesai'); // Change button text to "Selesai"
							button.prop('disabled', true); // Optionally disable the button
						}
					},
					error: function() {
						alert('Terjadi kesalahan. Coba lagi nanti.');
					}
				});
			}
		});
		$(document).on('click', '.cancel-btn', function() {
			const bookingID = $(this).data('id');
			const roomID = $(this).data('room');
			const button = $(this); // Store reference to the button

			console.log('Cancel button clicked');
			console.log('Booking ID:', bookingID);
			console.log('Room ID:', roomID);

			Swal.fire({
				title: 'Konfirmasi',
				text: "Apakah Anda yakin ingin membatalkan booking ini?",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Ya, Batalkan!'
			}).then((result) => {
				if (result.isConfirmed) {
					console.log('User confirmed cancellation');
					$.ajax({
						url: "<?= site_url('booking/cancel'); ?>", // Pastikan URL ini benar
						method: "POST",
						data: {
							bookingID: bookingID,
							roomID: roomID
						},
						success: function(response) {
							console.log('AJAX success response:', response); // Log the response for debugging
							const res = JSON.parse(response);
							Swal.fire('Dibatalkan!', res.message, 'success');
							if (res.status === 'success') {
								button.closest('tr').find('.approve-btn, .selesai-btn').prop('disabled', true); // Disable other buttons
								button.prop('disabled', true); // Disable cancel button
								if (res.whatsappLink) {
									console.log('Opening WhatsApp link:', res.whatsappLink);
									window.open(res.whatsappLink, '_blank'); // Open WhatsApp link
								} else {
									console.error('WhatsApp link is missing in the response');
								}
							} else {
								console.error('Cancellation failed:', res.message);
							}
						},
						error: function(xhr, status, error) {
							console.error('AJAX error:', status, error);
							Swal.fire('Error!', 'Terjadi kesalahan. Silakan coba lagi.', 'error');
						}
					});
				} else {
					console.log('User cancelled the confirmation dialog');
				}
			});
		});
	</script>
</body>

</html>