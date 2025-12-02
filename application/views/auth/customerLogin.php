<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Login and Register Form</title>
	<link rel="stylesheet" type="text/css" href="<?= base_url('customer_assets/css/gaya.css') ?>" />
	<link
		href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap"
		rel="stylesheet" />
	<link
		rel="stylesheet"
		href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

	<style>
		.hidden {
			display: none;
		}

		.active {
			display: block;
		}

		.error-message {
			color: red;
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
	<?php if ($this->session->flashdata('message')): ?>
		<p id="flash-message" style="display: none;"><?php echo $this->session->flashdata('message'); ?></p>
	<?php endif; ?>

	<div class="container">
		<div id="login-box" class="login-box active">
			<h2>Login</h2>
			<form class="row g-3 needs-validation" id="loginForm" method="post" action="<?php echo site_url('auth/do_login'); ?>" novalidate>
				<label for="username">Username</label>
				<input type="text" id="username" name="username" placeholder="Enter username" />
				<span id="usernameError" class="error-message" style="display: none">Username is required and must be at least 5 characters</span>
				<label for="password">Password</label>
				<input type="password" id="password" name="password" placeholder="Enter password" />
				<span id="passwordError" class="error-message" style="display: none">Password is required and must be 8-10 characters long, including letters, numbers, and special characters</span>
				<button type="submit">Login</button>
				<span class="cta">Don't have an account yet? Register <a href="#" onclick="showRegister()">Here</a></span>
				<span id="passwordError" class="error-message" style="display: none">Password is required and must be 8-10 characters long, including letters, numbers, and special characters</span>
				<span class="cta">Forgot your password? <a href="<?= site_url('auth/forgot_password'); ?>">Click here</a></span>
			</form>
			</form>
		</div>
		<div id="register-box" class="register-box hidden">
			<h2>Register</h2>
			<form class="row g-3 needs-validation" id="registerForm" method="post" action="<?php echo site_url('auth/do_register'); ?>" novalidate>
				<label for="username">username</label>
				<input type="text" id="username" name="username" placeholder="Enter username" />
				<label for="email">Email</label>
				<input type="email" id="email" name="email" placeholder="Enter email" />
				<span id="emailError" class="error-message" style="display: none">Email must be a valid Gmail address</span>
				<label for="password">Password</label>
				<input type="password" id="registerPassword" name="password" placeholder="Enter password" />
				<span id="registerPasswordError" class="error-message" style="display: none">Password is required and must be 8-10 characters long, including letters, numbers, and special characters</span>
				<button type="submit">Register</button>
				<span class="cta">Already have an account? Login <a href="#" onclick="showLogin()">Here</a></span>
			</form>
		</div>
		<div class="btn">
			<a class="btn btn-primary" href="<?= base_url('customer'); ?>"><i class="fas fa-arrow-left"></i>back</a>
		</div>
	</div>

	<script>
		function showRegister() {
			document.getElementById("login-box").classList.add("hidden");
			document.getElementById("login-box").classList.remove("active");
			document.getElementById("register-box").classList.add("active");
			document.getElementById("register-box").classList.remove("hidden");
		}

		function showLogin() {
			document.getElementById("login-box").classList.add("active");
			document.getElementById("login-box").classList.remove("hidden");
			document.getElementById("register-box").classList.add("hidden");
			document.getElementById("register-box").classList.remove("active");
		}
	</script>
	<script>
		document.addEventListener('DOMContentLoaded',
			function() {
				let flashMessage = document.getElementById('flash-message');
				if (flashMessage) {
					alert(flashMessage.innerText);
				}
			});
	</script>
	<scripts <?php base_url('customer_assets/js/customerLogin.js') ?>></scripts>
</body>

</html>