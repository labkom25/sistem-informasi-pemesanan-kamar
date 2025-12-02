<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">

	<div class="d-flex align-items-center justify-content-between">
		<a href="<?= base_url('dashboard') ?>" class="logo d-flex align-items-center">
			<img src="<?= base_url() . 'assets/img/logo.png' ?>" alt="">
			<span class="d-none d-lg-block">Admin Wisma Asri</span>
		</a>
		<i class="bi bi-list toggle-sidebar-btn"></i>
	</div><!-- End Logo -->


	<nav class="header-nav ms-auto">
		<ul class="d-flex align-items-center">

			<li class="nav-item dropdown pe-3">

				<a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">

					<span class="d-none d-md-block dropdown-toggle ps-2"><?= !empty($user_login) ? $user_login : 'Belum Login'; ?></span>
				</a><!-- End Profile Iamge Icon -->

				<ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
					<li class="dropdown-header">
						<h6>Team KP</h6>
						<span>Universitas Kuningan</span>
					</li>
					<li>
						<hr class="dropdown-divider">
					</li>


					<li>
						<hr class="dropdown-divider">
					</li>

					<li>
						<a class="dropdown-item d-flex align-items-center" href="<?php base_url() . 'auth/logout' ?>">
							<i class="bi bi-box-arrow-right"></i>
							<span>Sign Out</span>
						</a>
					</li>

				</ul><!-- End Profile Dropdown Items -->
			</li><!-- End Profile Nav -->

		</ul>
	</nav><!-- End Icons Navigation -->

</header><!-- End Header -->