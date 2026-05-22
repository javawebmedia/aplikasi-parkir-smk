<?php 
require_once('inc/koneksi.php');
$title = 'Edit User';
include('layout/head.php');

// all user
$id_user 	= $_GET['id_user'];
$sqlUser 	= "SELECT * FROM users WHERE id_user = '$id_user' ORDER BY id_user DESC LIMIT 1";
$dataUser 	= $conn->query($sqlUser);
$user 		= $dataUser->fetch_assoc();

// tambah
if(isset($_POST['submit'])) {
	$nama 				= $_POST['nama'];
	$username 			= $_POST['username'];
	$password 			= sha1($_POST['password']);
	$email 				= $_POST['email'];
	$akses_level 		= $_POST['akses_level'];

	if(strlen($password) > 1) {
		$sql 				= "UPDATE users SET nama='$nama', username = '$username', email = '$email', password = '$password', akses_level = '$akses_level' WHERE id_user='$id_user'";
	}else{
		$sql 				= "UPDATE users SET nama='$nama', username = '$username', email = '$email', akses_level = '$akses_level' WHERE id_user='$id_user'";
	}
	

	if ($conn->query($sql) === TRUE) {
	  	header('Location: user.php?status=berhasil');
	  	exit;
	} else {
	  	header('Location: user.php?status=gagal');
	  	exit;
	}
}
?>


<form action="edit-user.php?id_user=<?php echo $user['id_user'] ?>" method="post" accept-charset="utf-8">
	
	        <input type="hidden" name="id_user" value="<?php echo $user['id_user'] ?>">
	        <div class="row mb-3">
	        	<label class="col-md-3">Nama</label>
	        	<div class="col-md-9">
	        		<input type="text" name="nama" class="form-control" value="<?php echo $user['nama'] ?>" placeholder="Nama">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Email</label>
	        	<div class="col-md-9">
	        		<input type="email" name="email" value="<?php echo $user['email'] ?>" class="form-control" placeholder="Email">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Username</label>
	        	<div class="col-md-9">
	        		<input type="text" name="username" value="<?php echo $user['username'] ?>" class="form-control" placeholder="Username">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Password</label>
	        	<div class="col-md-9">
	        		<input type="password" name="password" value="" class="form-control" placeholder="Password">
	        		<small class="text-danger">Jika tidak ingin mengganti password, biarkan kosong.</small>
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Level</label>
	        	<div class="col-md-9">
	        		<select name="akses_level" class="form-control">
	        			<option value="Admin">Admin</option>
	        			<option value="User" <?php if($user['akses_level']=='User') { echo 'selected'; } ?>>User</option>
	        		</select>
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3"></label>
	        	<div class="col-md-9">
	        		<a href="user.php" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</a>
	        		<button type="submit" name="submit" value="tambah" class="btn btn-primary">Update User</button>
	        	</div>
	        </div>

</form>


<?php 
include('layout/footer.php');
?>