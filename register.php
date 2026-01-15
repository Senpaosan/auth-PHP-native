<?php 
	
	$host = "localhost";
	$user = "root";
	$password = "";

	$db = mysqli_connect($host, $user, $password, 'authenticationphp');

	if(isset($_POST['register'])){

		$username = mysqli_real_escape_string($db, $_POST['username']);
		$email = mysqli_real_escape_string($db, $_POST['email']);
		$password = $_POST['password'];

		$_SESSION['errors'] = array();

		if(empty(trim($email))) {
        	$_SESSION['errors'][] = "Email harus diisi";
		}
		if(empty(trim($username))) {
        	$_SESSION['errors'][] = "Username harus diisi";
		}
		
		if(empty(trim($password))) {
			$_SESSION['errors'][] = "Password harus diisi";
		}

		if(!empty($_SESSION['errors'])) {

		} else {

			if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)){
					$_SESSION['errors'][] = "Password harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, dan karakter spesial.";
					// echo "<div class='w-75 m-auto mt-2'><p class='text-center bg-danger py-3'>Error: Password harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, dan karakter spesial.</p></div>";
			} else {
				$sqlCheck = "SELECT * FROM user WHERE email='$email' OR username='$username'";
				$resultCheck = mysqli_query($db, $sqlCheck);
		
				if (mysqli_num_rows($resultCheck) > 0){
					$_SESSION['errors'][] = 'The username / e-mail is exist!';
					// echo "<div class='w-75 m-auto mt-2'><p class='text-center bg-danger py-3'>Error: The username / e-mail is exist!</p></div>";
				} else {
					$hashedPswd = password_hash($password, PASSWORD_DEFAULT);
		
					$sql = "INSERT INTO user(`username`, `email`, `password`) VALUES('$username', '$email', '$hashedPswd')";
		
					$query = mysqli_query($db, $sql);
					if($query){
						header("location: login.php");
					} else {
						$_SESSION['errors'][] = 'Data is failed!';
						// echo "<div class='w-75 m-auto mt-2'><p class='text-center bg-danger py-3'>Error: Data is failed!</p></div>";
					}
				}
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
	<title>Register Form</title>
	<style>
		.hover-ul:hover{
			font-weight: bold;
			color: white;
		}
	</style>
</head>
<body style="background-color: #cff4fc;">
	<nav class="navbar navbar-expand-lg bg-body-tertiary">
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
		<h1 class="text-center">Register Form</h1>
		<form action="register.php" method="post">
			<div class="mb-3">
				<div class="mb-2">
					<label>Email: </label>
				</div>
				<input type="email" name="email" placeholder="Enter your email" class="form-control">
			</div>
			<div class="mb-3">
				<div class="mb-2">
					<label>Username: </label>
				</div>
				<input type="text" name="username" placeholder="Enter your username" class="form-control">
			</div>
			<div class="mb-3">
				<div class="mb-2">
					<label>Password: </label>
				</div>
				<input type="password" name="password" placeholder="Enter your password" class="form-control">
			</div>
			<div class="my-4">
				<input type="submit" name="register" value="register" class="p-3 rounded-4">
			</div>
		</form>
		<p>Do you have an account? Please <a href="login.php">Login</a> here!</p>
	</div>
</body>
</html>