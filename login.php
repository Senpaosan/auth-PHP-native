<?php 
	
	session_start();

	$host = "localhost";
	$user = "root";
	$password = "";

	$db = mysqli_connect($host, $user, $password, 'authenticationphp');
	
	unset($_SESSION['errors']);
	
	if(isset($_POST['login'])){
		
		$email = mysqli_real_escape_string($db, $_POST['email']);
		$password = $_POST['password'];

		$_SESSION['errors'] = array();

		if(empty(trim($email))) {
        	$_SESSION['errors'][] = "Email harus diisi";
		}
		
		if(empty(trim($password))) {
			$_SESSION['errors'][] = "Password harus diisi";
		}
		
		if(!empty($_SESSION['errors'])) {
			
		} else {

			$sqlCheck = "SELECT * FROM user WHERE email='$email'";
			$resultCheck = mysqli_query($db, $sqlCheck);
	
			if (mysqli_num_rows($resultCheck) == 1){
				$user = mysqli_fetch_assoc($resultCheck);
	
				if(password_verify($password, $user['password'])){
					$_SESSION['username'] = $user['username'];
					unset($_SESSION['errors']);
					header("location: dashboard.php");
					exit();
				} else {
					$_SESSION['errors'][] = "Password atau email salah";
				}
			} else {
				$_SESSION['errors'][] = "User tidak ditemukan";
			}
		}

	}
 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
	<title>Login</title>
	<style>
		.hover-ul:hover{
			font-weight: bold;
			color: white;
		}
	</style>
</head>
<body style="background-color: #cff4fc;">
	<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
		<div class="container-fluid">
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse justify-content-center" id="navbarNav">
				<ul class="navbar-nav hover-ul">
					<li class="nav-item">
						<a class="nav-link active" aria-current="page" href="index.php">Home</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>
	
		<?php
    // Tampilkan error jika ada
			if(isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
				foreach($_SESSION['errors'] as $error) {
					echo "<div class='m-auto bg-danger-subtle w-25 rounded rounded-5 border border-2 border-danger'><p class='text-center p-0'>$error</p></div>";
				}
			}
		?>
	<div class="container bg-primary-subtle p-3 mt-4 w-25 rounded-3">
		<h1 class="text-center">Login Form</h1>
		<form action="login.php" method="post">
			<div class="mb-3">
				<div class="mb-2">
					<label>Email: </label>
				</div>
				<input type="email" name="email" placeholder="Enter your email" class="form-control">
			</div>
			<div class="mb-3">
				<div class="mb-2">
					<label>Password: </label>
				</div>
				<input type="password" name="password" placeholder="Enter your password" class="form-control">
			</div>
			<div class="my-4">
				<input type="submit" name="login" value="Login" class="p-3 rounded-4">
			</div>
		</form>
		<p>Don't have an account? Please <a href="register.php">Sign Up</a> here!</p>
		
	</div>
</body>
</html>