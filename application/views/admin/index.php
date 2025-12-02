<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('template/head') ?>
</head>

<body>

	<!-- ======= Header ======= -->
	<?php $this->load->view('template/header') ?>
	<!-- End Header -->

	<!-- ======= Sidebar ======= -->
	<?php $this->load->view('template/sidebar') ?>
	<!-- End Sidebar -->

	<main id="main" class="main">

		<div class="pagetitle">
			<h1>List Admin</h1>
			<nav>
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?= base_url('dashboard'); ?>">Home</a></li>
					<li class="breadcrumb-item active">List User</li>
				</ol>
			</nav>
		</div><!-- End Page Title -->

		<?php if ($this->session->flashdata('message')): ?>
			<div class="alert <?= $this->session->flashdata('alert-class'); ?>" role="alert">
				<?= $this->session->flashdata('message'); ?>
			</div>
		<?php endif; ?>
		<div class="d-flex justify-content-between align-items-center mb-3">
			<h5 class="card-title">Room List</h5>
			<a href="<?= site_url('admin/add'); ?>" class="btn btn-primary">
				Tambah User
			</a>
		</div>
		<table class="table">
			<thead>
				<tr>
					<th>Username</th>
					<th>Name</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($admins as $admin): ?>
					<tr>
						<td><?= $admin['username']; ?></td>
						<td><?= $admin['name']; ?></td>
						<td>
							<a href="<?= site_url('admin/edit/' . $admin['username']); ?>" class="btn btn-warning">Edit</a>
							<a href="<?= site_url('admin/delete/' . $admin['username']); ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this admin?');">Delete</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

	</main><!-- End #main -->

	<!-- ======= Footer ======= -->
	<?php $this->load->view('template/footer') ?>
	<!-- End Footer -->

	<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

	<?php $this->load->view('template/scripts') ?>
	<script>
		$(document).ready(function() {
			$('.datatable').DataTable();

			$('.kosongkan-room-btn').on('click', function() {
				const roomID = $(this).data('id');

				Swal.fire({
					title: 'Apakah Anda yakin?',
					text: "Status room akan diubah menjadi Available!",
					icon: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Ya, kosongkan!'
				}).then((result) => {
					if (result.isConfirmed) {
						// Redirect to controller for updating status
						window.location.href = `<?= site_url('room/empty/'); ?>${roomID}`;
					}
				});
			});
		});
	</script>
</body>

</html>