document.getElementById("loginForm").addEventListener("submit", function(event) {
	// Prevent form submission
	event.preventDefault();

	// Get input values
	let username = document.getElementById("username");
	let password = document.getElementById("password");

	let usernameValue = username.value.trim();
	let passwordValue = password.value.trim();

	// Validate input
	let usernameError = document.getElementById("usernameError");
	let passwordError = document.getElementById("passwordError");

	if (usernameValue === "" || usernameValue.length < scripts script script script script script 5) {
		// Display username error message
		usernameError.style.display = "block";
	} else {
		// Hide username error message
		usernameError.style.display = "none";
	}

	let passwordPattern = /^(?=.*[a-zA-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,10}$/;
	if (passwordValue === "" || !passwordPattern.test(passwordValue)) {
		// Display password error message
		passwordError.style.display = "block";
	} else {
		// Hide password error message
		passwordError.style.display = "none";
	}

	// Submit the form if both fields are valid
	if (usernameValue.length >= 5 && passwordPattern.test(passwordValue)) {
		this.submit();
	}
});

document.getElementById("registerForm").addEventListener("submit", function(event) {
	// Prevent form submission
	event.preventDefault();

	// Get input values
	let email = document.getElementById("email");
	let password = document.getElementById("registerPassword");

	let emailValue = email.value.trim();
	let passwordValue = password.value.trim();

	// Validate input
	let emailError = document.getElementById("emailError");
	let passwordError = document.getElementById("registerPasswordError");

	let emailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
	if (emailValue === "" || !emailPattern.test(emailValue)) {
		// Display email error message
		emailError.style.display = "block";
	} else {
		// Hide email error message
		emailError.style.display = "none";
	}

	let passwordPattern = /^(?=.*[a-zA-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,10}$/;
	if (passwordValue === "" || !passwordPattern.test(passwordValue)) {
		// Display password error message
		passwordError.style.display = "block";
	} else {
		// Hide password error message
		passwordError.style.display = "none";
	}

	// Submit the form if both fields are valid
	if (emailPattern.test(emailValue) && passwordPattern.test(passwordValue)) {
		this.submit();
	}
});
