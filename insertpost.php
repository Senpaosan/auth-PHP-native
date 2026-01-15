<?php 
	session_start();

	$host = "localhost";
	$user = "root";
	$password = "";

	$db = mysqli_connect($host, $user, $password, 'authenticationphp');

	if(!isset($_SESSION['username'])){
		header("login.php");
	} else {
		if(isset($_POST['upload'])){
			$title = addslashes($_POST['title']);
			$description = addslashes($_POST['description']);
			$username = $_SESSION['username'];

			$query = "INSERT INTO posts(`username`, `title`, `description`, `datepost`) VALUE ('$username', '$title', '$description', NOW())";

			if(!mysqli_query($db, $query)){
				echo mysqli_error($db);
			} else {
				header("location: dashboard.php");
			}
		}
	}
 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Insert Post</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
	<div class="container rounded bg-secondary p-3 mt-4">
		<p>Hi, <?php echo $_SESSION['username']; ?> ! Insert your post here.</p>
	</div>
	<div class="container mt-5">
		<div class="row justify-content-center">
			<div class="col-md-8">
				<div class="card">
					<div class="card-header">
						<h4>Postings</h4>
					</div>
					<div class="card-body">
						<form method="post" action="insertpost.php">
							<div class="row mb-3">
								<label class="col-sm-3 col-form-label">Title: </label>
								<div class="col-sm-9">
									<input type="text" name="title" placeholder="Title" class="form-control">
								</div>
							</div>
							<div class="row mb-3">
								<label class="col-sm-3 col-form-label">Description: </label>
								<div class="col-sm-9">
									<textarea class="form-control" name="description" rows="3" placeholder="Description"></textarea>
								</div>
							</div>
							<div class="row mb-0">
								<div class="col-sm-9 offset-sm-3">
									<button type="submit" class="btn btn-primary" name="upload">Upload</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>