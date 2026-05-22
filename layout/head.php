<?php 
// proteksi halaman
if(!isset($_SESSION['username'])){
	header('Location: login.php?status=gagal');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php echo $title ?></title>
	<!-- css bootstrap -->
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<!-- css bootstrap icon -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
	<!-- css sendiri -->
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<div class="container dasbor px-3 py-3 mt-3">
		<?php include('header.php'); ?>
