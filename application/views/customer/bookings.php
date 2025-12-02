<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Untree.co">
	<link rel="shortcut icon" href="favicon.png">
	<meta name="description" content="" />
	<meta name="keywords" content="bootstrap, bootstrap4" />
	<link href="<?= base_url() . 'customer_assets/css/bootstrap.min.css' ?>" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
	<link href="<?= base_url() . 'customer_assets/css/tiny-slider.css' ?>" rel="stylesheet">
	<link href="<?= base_url() . 'customer_assets/css/style.css' ?>" rel="stylesheet">
	<title>BOOKING HOTEL</title>
</head>

<body>
	<nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Furni navigation bar">
		<div class="container">
			<img src="<?= base_url() . 'customer_assets/images/logo.png' ?>" class="img-fluid" style="width: 6rem; height: 6rem;">
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarsFurni">
				<ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
					<li class="nav-item">
						<a class="nav-link" href="<?= base_url() . 'customer' ?>">Home</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?php echo base_url('bookings'); ?>">Bookings</a>
					</li>
					<?php if ($this->session->userdata('customer_username')): ?>
						<li class="nav-item">
							<a class="nav-link text-white" href><?= $this->session->userdata('customer_username') ?></a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="<?= base_url() . 'auth/logout' ?>">Logout</a>
						</li>
					<?php else: ?>
						<li class="nav-item">
							<a class="nav-link" href="<?= base_url() . 'auth/customerLogin' ?>">Masuk</a>
						</li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</nav>

	<div class="container py-5" style="margin-top:5rem; margin-bottom:20rem;">
		<?php if (!empty($message)) : ?>
			<section>
				<p><?php echo $message; ?></p>
			</section>
		<?php else : ?>
			<table class="table table-striped">
				<thead>
					<tr>
						<th>Booking ID</th>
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
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>

	<footer class="footer-section">
		<div class="container relative">
			<div class="logo-img">
				<img src="<?= base_url() . 'customer_assets/images/logo.png' ?>" class="img-fluid" style="width: 16rem; height: 15rem; float:right;">
			</div>
			<div class="border-top copyright">
				<div class="row pt-4">
					<div class="col-lg-6">
						<p class="mb-2 text-center text-lg-start">Copyright &copy;<script>
								document.write(new Date().getFullYear());
							</script>. All Rights Reserved. &mdash; Designed with love Distributed By <a href="">Team KP UNIKU</a></p>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<script src="<?= base_url() . 'customer_assets/js/bootstrap.bundle.min.js' ?>"></script>
	<script src="<?= base_url() . 'customer_assets/js/tiny-slider.js' ?>"></script>
	<script src="<?= base_url() . 'customer_assets/js/custom.js' ?>"></script>
</body>

</html>