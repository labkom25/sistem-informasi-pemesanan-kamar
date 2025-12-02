<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Untree.co">
	<link rel="shortcut icon" href="favicon.png">

	<meta name="description" content="" />
	<meta name="keywords" content="bootstrap, bootstrap4" />

	<!-- Bootstrap CSS -->
	<link href="<?= base_url() . 'customer_assets/css/bootstrap.min.css' ?>" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
	<link href="<?= base_url() . 'customer_assets/css/tiny-slider.css' ?>" rel="stylesheet">
	<link href="<?= base_url() . 'customer_assets/css/style.css' ?>" rel="stylesheet">
	<title>BOOKING HOTEL</title>
	<style>
		.room-card {
			border: 1px solid #ddd;
			border-radius: 8px;
			overflow: hidden;
			transition: transform 0.2s;
		}

		.room-card:hover {
			transform: scale(1.05);
		}

		.room-card img {
			width: 100%;
			height: auto;
		}

		.room-info {
			padding: 15px;
		}

		.room-info h3 {
			margin: 10px 0;
		}

		.price {
			background-color: orange;
			color: white;
			padding: 5px 10px;
			display: inline-block;
			border-radius: 4px;
			margin-bottom: 10px;
		}

		.room-actions button {
			margin-right: 10px;
		}
	</style>
</head>

<!-- Start Header/Navigation -->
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

<!-- End Header/Navigation -->

<!-- Start Hero Section -->
<div class="hero">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-lg-5">
				<div class="intro-excerpt">
					<h1><span class="d-block">Wisma Asri Kuningan</span></h1>
					<p class="mb-4">Selamat datang di website resmi Wisma Asri Kuningan, tempat terbaik untuk pengalaman menginap yang nyaman dan tenang di tengah keindahan kota Kuningan.</p>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- End Hero Section -->

<!-- Start Blog Section -->
<div class="blog-section">
	<div class="container">
		<div class="container py-5">
			<h2 class="text-center mb-5">Explore Our <span class="text-warning">ROOMS</span></h2>
			<div class="row">
				<?php foreach ($rooms as $room): ?>
					<div class="col-md-4 mb-4">
						<div class="room-card">
							<img src="data:image/jpeg;base64,<?= base64_encode($room['roomImage']); ?>" alt="Room Image" class="img-fluid">
							<div class="room-info">
								<div class="price">Rp <?= number_format($room['price'], 2); ?>/Night</div>
								<h3> <?= htmlspecialchars($room['roomType']); ?></h3>
								<p><?= htmlspecialchars($room['roomDetail']); ?></p>
								<span>kouta : <?= number_format($room['kouta']); ?></span>
								<span>status : <?= htmlspecialchars($room['status']); ?></span>
								<div class="room-actions">
									<a href="<?= site_url('customer/detail/' . $room['roomID']); ?>" class="btn btn-primary mt-3">Detail</a>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>

			</div>
		</div>
		<!-- End Blog Section -->
	</div>
</div>
<section id="about" class="py-5" style="margin-bottom: 20rem; text-align: center;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<h2 style="margin-bottom: 2rem;">About Us</h2>
				<p>
					SELAMAT DATANG DI WISMA ASRI KUNINGAN<br><br>
					BERIKUT ADALAH BEBERAPA POIN TENTANG PERATURAN DI WISMA KAMI:
				</p>
				<ul style="text-align: left; display: inline-block;">
					<li>Boking harus disertai dengan pembayaran down payment (DP) Min 30% sebelum check-in. Nomer rekening tujuan transfer akan dikirim melalui japri SMS/WA.</li>
					<li>Penyewa wajib memberikan foto copy Kartu Identitas, dan meninggalkan 1 buah KTP/SIM/PASSPORT asli sebagai penjamin kepada pemilik, dan akan dikembalikan pada saat check-out. Serta wajib mengisi data dan tandatangan di lembar yang sudah kami siapkan.</li>
					<li>Waktu check-in paling awal adalah jam 12:00 WIB.</li>
					<li>Waktu check-out adalah jam 12:00-13:00.</li>
					<li>Check-out setelah jam 13:00 dikenakan biaya 10% /Jam.</li>
					<li>Check-out lebih dari jam 17:00 maka dikenakan biaya 100%.</li>
					<li>Tamu Wisma Asri, Suami, Isteri diharapkan menunjukkan bukti diri yang SAH (Surat Nikah) dan dilarang membawa wanita / pria lain yang bukan muhrimnya.</li>
					<li>Semua peralatan Listik, Kran Air, AC, harus dimatikan sebelum meninggalkan ruangan.</li>
					<li>Dilarang membawa binatang peliharaan.</li>
					<li>Dilarang Melakukan Tindakan Asusila.</li>
					<li>Tidak diperbolehkan membawa senjata tajam, ataupun mengkonsumsi obat terlarang (Narkoba) dan minum minuman keras/beralkohol.</li>
					<li>Barang berharga harus dijaga sendiri, manajemen Wisma tidak bertanggung jawab atas kehilangan atau keruakan barang milik tamu.</li>
					<li>pembayaran tunai dilakukan maksimal h+4jam setelah pemesanan pada website.</li>
					<li>jika pemesanan kamar di cancel oleh customer dengan kondisi sudah dibayarkan maka biaya/uang hangus.</li>
				</ul>
				<div class="content" style="margin-top: 3rem;">
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.297110928226!2d108.4814119!3d-6.974230399999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1681ac2c9bfb%3A0xb0848ba52cee3ddd!2sWisma%20Asri%20Kuningan!5e0!3m2!1sid!2sid!4v1736237684186!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				</div>
			</div>
		</div>
	</div>
</section>




<!-- Start Footer Section -->
<footer class="footer-section">
	<div class="container relative">

		<div class="logo-img">
			<img src="<?= base_url() . 'customer_assets/images/logo.png' ?>" class="img-fluid" style="width: 15rem; height: 15rem; float:right; bottom:10px;">
		</div>

		<div class="border-top copyright">
			<div class="row pt-4">
				<div class="col-lg-6">
					<p class="mb-2 text-center text-lg-start">Copyright &copy;<script>
							document.write(new Date().getFullYear());
						</script>. All Rights Reserved. &mdash; Designed with love Distributed By <a href="">Team KP UNIKU</a> <!-- License information: https://untree.co/license/ -->
					</p>
				</div>


			</div>
		</div>

	</div>
</footer>
<!-- End Footer Section -->

<script src="<?= base_url() . 'customer_assets/js/bootstrap.bundle.min.js' ?>"></script>
<script src="<?= base_url() . 'customer_assets/js/tiny-slider.js' ?>"></script>
<script src="<?= base_url() . 'customer_assets/js/custom.js' ?>"></script>
</body>

</html>