<?php 
require_once('inc/koneksi.php');
$title = 'Halaman Dashboard';
include('layout/head.php');
?>
	<p>Halo <strong class="text-danger"><em><?php echo $_SESSION['nama'] ?></em></strong>, Selamat datang.</p>

	<?php if(isset($_GET['akses'])) { ?>
		<div class="alert alert-warning">
			<strong>Oops!</strong> Mohon maaf Anda tidak diizinkan mengakses halaman khusus admin.
		</div>
	<?php } ?>

	
<?php 
include('layout/footer.php');
?>