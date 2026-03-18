<?php
session_start();
if(isset($_SESSION["uid"])){
	header('Location: index.php');
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Sign Up - Online Shop</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<style>
		body {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			font-family: 'Arial', sans-serif;
			padding: 20px;
		}
		
		.signup-container {
			background: white;
			border-radius: 10px;
			box-shadow: 0 10px 40px rgba(0,0,0,0.2);
			width: 100%;
			max-width: 500px;
			padding: 40px;
		}
		
		.signup-header {
			text-align: center;
			margin-bottom: 30px;
		}
		
		.signup-header h2 {
			color: #333;
			font-weight: bold;
			margin-bottom: 10px;
		}
		
		.signup-header p {
			color: #666;
			font-size: 14px;
		}
		
		.form-group {
			margin-bottom: 20px;
		}
		
		.form-group label {
			display: block;
			margin-bottom: 8px;
			color: #333;
			font-weight: 500;
			font-size: 14px;
		}
		
		.form-group input {
			width: 100%;
			padding: 12px;
			border: 1px solid #ddd;
			border-radius: 5px;
			font-size: 14px;
			transition: border-color 0.3s;
		}
		
		.form-group input:focus {
			outline: none;
			border-color: #667eea;
			box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
		}
		
		.form-row {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 15px;
		}
		
		.btn-signup {
			width: 100%;
			padding: 12px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			border: none;
			border-radius: 5px;
			font-size: 16px;
			font-weight: bold;
			cursor: pointer;
			transition: transform 0.2s;
			margin-top: 10px;
		}
		
		.btn-signup:hover {
			transform: translateY(-2px);
		}
		
		.btn-signup:active {
			transform: translateY(0);
		}
		
		.alert {
			padding: 12px;
			border-radius: 5px;
			margin-bottom: 20px;
			font-size: 14px;
		}
		
		.alert-danger {
			background-color: #f8d7da;
			color: #721c24;
			border: 1px solid #f5c6cb;
		}
		
		.alert-success {
			background-color: #d4edda;
			color: #155724;
			border: 1px solid #c3e6cb;
		}
		
		.alert-warning {
			background-color: #fff3cd;
			color: #856404;
			border: 1px solid #ffeeba;
		}
		
		.signup-footer {
			text-align: center;
			margin-top: 20px;
			font-size: 14px;
			color: #666;
		}
		
		.signup-footer a {
			color: #667eea;
			text-decoration: none;
			font-weight: bold;
		}
		
		.signup-footer a:hover {
			text-decoration: underline;
		}
		
		.loading {
			display: none;
			text-align: center;
			padding: 20px;
		}
		
		.spinner {
			border: 4px solid #f3f3f3;
			border-top: 4px solid #667eea;
			border-radius: 50%;
			width: 40px;
			height: 40px;
			animation: spin 1s linear infinite;
			margin: 0 auto 10px;
		}
		
		@keyframes spin {
			0% { transform: rotate(0deg); }
			100% { transform: rotate(360deg); }
		}
	</style>
</head>
<body>
	<div class="signup-container">
		<div class="signup-header">
			<h2>Create Account</h2>
			<p>Join us and start shopping today!</p>
		</div>
		
		<form id="new_signup_form">
			<div id="message_container"></div>
			
			<div class="form-row">
				<div class="form-group">
					<label for="f_name">First Name *</label>
					<input type="text" id="f_name" name="f_name" placeholder="John" required>
				</div>
				<div class="form-group">
					<label for="l_name">Last Name *</label>
					<input type="text" id="l_name" name="l_name" placeholder="Doe" required>
				</div>
			</div>
			
			<div class="form-group">
				<label for="email">Email Address *</label>
				<input type="email" id="email" name="email" placeholder="john@example.com" required>
			</div>
			
			<div class="form-group">
				<label for="mobile">Mobile Number *</label>
				<input type="tel" id="mobile" name="mobile" placeholder="1234567890" maxlength="15" required>
			</div>
			
			<div class="form-group">
				<label for="address1">Address *</label>
				<input type="text" id="address1" name="address1" placeholder="123 Main Street" required>
			</div>
			
			<div class="form-group">
				<label for="address2">City *</label>
				<input type="text" id="address2" name="address2" placeholder="Los Angeles" required>
			</div>
			
			<div class="form-row">
				<div class="form-group">
					<label for="password">Password *</label>
					<input type="password" id="password" name="password" placeholder="••••••••" minlength="6" required>
				</div>
				<div class="form-group">
					<label for="repassword">Confirm Password *</label>
					<input type="password" id="repassword" name="repassword" placeholder="••••••••" minlength="6" required>
				</div>
			</div>
			
			<button type="submit" class="btn-signup" id="submit_btn">Create Account</button>
		</form>
		
		<div class="loading" id="loading">
			<div class="spinner"></div>
			<p>Creating your account...</p>
		</div>
		
		<div class="signup-footer">
			<p>Already have an account? <a href="signin_form.php">Sign In</a></p>
			<p><a href="index.php">← Back to Home</a></p>
		</div>
	</div>

	<script src="js/jquery.min.js"></script>
	<script>
		$(document).ready(function() {
			$('#new_signup_form').on('submit', function(e) {
				e.preventDefault();
				
				// Get form data
				var formData = {
					f_name: $('#f_name').val(),
					l_name: $('#l_name').val(),
					email: $('#email').val(),
					mobile: $('#mobile').val(),
					address1: $('#address1').val(),
					address2: $('#address2').val(),
					password: $('#password').val(),
					repassword: $('#repassword').val()
				};
				
				console.log('Form Data:', formData);
				
				// Show loading
				$('#submit_btn').prop('disabled', true);
				$('#loading').show();
				$('#message_container').html('');
				
				// Submit via AJAX
				$.ajax({
					url: 'register_debug.php',
					method: 'POST',
					data: formData,
					timeout: 10000,
					success: function(response) {
						console.log('Response:', response);
						$('#loading').hide();
						$('#submit_btn').prop('disabled', false);
						
						var trimmedResponse = response.trim();
						console.log('Trimmed Response:', trimmedResponse);
						
						if (trimmedResponse === 'register_success') {
							console.log('Success! Redirecting to login page...');
							$('#message_container').html('<div class="alert alert-success"><strong>✓ Account created successfully!</strong><br>Redirecting to login page...</div>');
							
							// Redirect to login page after 1 second
							setTimeout(function() {
								window.location.href = 'signin_form.php';
							}, 1000);
						} else {
							console.log('Signup failed. Response:', response);
							// Show error response
							$('#message_container').html(response);
						}
					},
					error: function(xhr, status, error) {
						console.error('AJAX Error:', error);
						console.error('Status:', status);
						console.error('Response:', xhr.responseText);
						
						$('#loading').hide();
						$('#submit_btn').prop('disabled', false);
						var errorMsg = '<div class="alert alert-danger">Error: ' + error + '. Please try again.</div>';
						if (xhr.responseText) {
							errorMsg += '<div class="alert alert-warning">Server response: ' + xhr.responseText.substring(0, 200) + '</div>';
						}
						$('#message_container').html(errorMsg);
					}
				});
			});
		});
	</script>
</body>
</html>
