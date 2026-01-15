<?php 
	session_start();

	$host = "localhost";
	$user = "root";
	$password = "";

	$db = mysqli_connect($host, $user, $password, 'authenticationphp');
 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
	<title>Dashboard</title>
</head>
<body>
	<div class="container">		
		<div class="container rounded bg-secondary p-3 mt-4">
			<h1>My Website</h1>
			<?php 
				if(isset($_SESSION['username'])){
					echo "<h3>Welcome, " . $_SESSION['username'] . "</h3>";
					echo "<p>Click <a href='insertpost.php'>here</a> to submit your article</p>";
					echo "<a href='logout.php' class='btn btn-danger'>Logout</a>";
				} else {
					echo "<h3>Welcome to my website</h3>";
					echo "<p>Read the lates article of our website. We update our contents daily. To submit your article you have to <a href='register.php'>Sign Up</a> or <a href='login.php'>login</a></p>";
				}
			 ?>
		</div>
		<hr>
		<h1>Recent Post</h1>
		<?php 
			$query = "SELECT * FROM posts ORDER BY datepost DESC";
			$result = mysqli_query($db, $query);

			while ($row = mysqli_fetch_assoc($result)) {
				echo "<div class='container rounded border border-3 border-dark-subtle p-3 mt-4'>";
				echo "<h2>" . $row['title'] . "</h2>";
				echo "<p>" . $row['username'] . "</p>";
				echo "<p>" . $row['datepost'] . "</p>";
				echo "<p>" . $row['description'] . "</p>";
				echo "</div>";
			}
		 ?>
	</div>
</body>
</html>