<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Forget Password</title>
	<link rel="stylesheet" type="text/css" href="<?= base_url('customer_assets/css/gaya.css') ?>" />
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

	<style>
		.forgot-box {
			background: white;
			padding: 20px;
			border-radius: 10px 10px 10px 10px;
			margin: 20px;
			width: 100%;
			max-width: 400px;
		}

		.btn {
			position: absolute;
			top: 20px;
			left: 20px;
		}

		.btn a {
			display: inline-flex;
			align-items: center;
			padding: 10px 20px;
			background-color: #007bff;
			color: #fff;
			text-decoration: none;
			border-radius: 5px;
			transition: background-color 0.3s ease;
		}

		.btn a:hover {
			background-color: #0056b3;
		}

		.btn a i {
			margin-right: 10px;
		}
	</style>
</head>

<body>
	<div class="container">
		<div class="forgot-box">
			<h2>Forgot Password</h2>
			<?php if ($this->session->flashdata('error')): ?>
				<p style="color: red;"><?= $this->session->flashdata('error'); ?></p>
			<?php endif; ?>
			<?php if ($this->session->flashdata('success')): ?>
				<p style="color: green;"><?= $this->session->flashdata('success'); ?></p>
			<?php endif; ?>
			<form method="post" action="<?= site_url('auth/do_reset_password'); ?>">
				<label for="email">Email</label>
				<input type="email" id="email" name="email" placeholder="Enter your email" required />
				<label for="password">New Password</label>
				<input type="password" id="password" name="password" placeholder="Enter your new password" required />
				<button type="submit">Reset Password</button>
				<span></span><span class="cta">you can Login <a href="<?= base_url('auth/login'); ?>">Here</a></span>
			</form>
		</div>
	</div>
</body>

</html>