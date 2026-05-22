<?php 
// koneksi
require_once('inc/koneksi.php');

// proses login
if(isset($_POST['submit'])) {
	$username 	= $_POST['username'];
	$password 	= sha1($_POST['password']);
	// query
	$sql = "SELECT * 
			FROM users 
			WHERE username 	= '$username' 
			AND password 	= '$password'
			LIMIT 1";
	$hasil = $conn->query($sql);
	if ($hasil->num_rows > 0) {
	    $row 						= $hasil->fetch_assoc();
	    $_SESSION['id_user'] 		= $row['id_user'];
	    $_SESSION['nama'] 			= $row['nama'];
		$_SESSION['username'] 		= $row['username'];
		$_SESSION['akses_level'] 	= $row['akses_level'];
		header('Location: index.php');
		exit;
	} else {
	    header('Location: login.php?error=gagal');
	    exit;
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Halaman Login</title>
	<!-- css bootstrap -->
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<!-- css sendiri -->
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<div class="container login p-4">
		<h1>Halaman Login</h1>

		<?php if(isset($_GET['error'])) { ?>
			<div class="alert alert-warning mb-1">Username atau password salah!</div>
		<?php } ?>

		<?php if(isset($_GET['logout'])) { ?>
			<div class="alert alert-success mb-1">Anda berhasil logout</div>
		<?php } ?>

		<?php if(isset($_GET['status'])) { ?>
			<div class="alert alert-warning mb-1">Anda belum login. Silakan login dulu</div>
		<?php } ?>

		<form action="login.php" method="post" accept-charset="utf-8">
			
			<div class="mb-3">
				<label>Username</label>
				<input type="text" name="username" placeholder="username" class="form-control">
			</div>

			<div class="mb-3">
				<label>Password</label>
				<input type="password" name="password" placeholder="password" class="form-control">
			</div>

			<div class="mb-3">
				<button type="reset" class="btn btn-secondary">
					Reset
				</button>
				<button type="submit" name="submit" class="btn btn-primary">
					Login
				</button>
			</div>

		</form>
	</div>
</body>
</html>