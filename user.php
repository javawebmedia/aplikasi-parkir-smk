<?php 
require_once('inc/koneksi.php');

// check level
if($_SESSION['akses_level'] != 'Admin') {
	header('Location: index.php?akses=gagal');
  	exit;
}

$title = 'Data Pengguna';
include('layout/head.php');

// pencarian user
if(isset($_GET['keywords'])) {
	$keywords 	= $_GET['keywords'];
	$sqlTotal 	= "SELECT COUNT(*) AS total 
					FROM users 
					WHERE nama like '%$keywords%' 
						OR email like '%$keywords%' 
						OR username like '%$keywords%' 
						OR akses_level like '%$keywords%'";
	$sqlUser 	= "SELECT * 
					FROM users  
					WHERE nama like '%$keywords%' 
					OR email like '%$keywords%' 
					OR username like '%$keywords%' 
					OR akses_level like '%$keywords%' 
					ORDER BY id_user DESC";
}else{
	// data user semua
	$sqlTotal 	= "SELECT COUNT(*) AS total FROM users";
	$sqlUser 	= "SELECT * FROM users ORDER BY id_user DESC";
}

// hitung jumlah user
$total 		= $conn->query($sqlTotal);
$userTotal 	= $total->fetch_assoc();
$dataUser 	= $conn->query($sqlUser);

// tambah
if(isset($_POST['submit'])) {
	$nama 				= $_POST['nama'];
	$username 			= $_POST['username'];
	$password 			= sha1($_POST['password']);
	$email 				= $_POST['email'];
	$akses_level 		= $_POST['akses_level'];

	$sql 				= "INSERT INTO users (nama, email, username, password, akses_level)
        VALUES ('$nama', '$email', '$username', '$password', '$akses_level')";

	if ($conn->query($sql) === TRUE) {
	  	header('Location: user.php?status=berhasil');
	  	exit;
	} else {
	  	header('Location: user.php?status=gagal');
	  	exit;
	}
}
if(isset($_GET['delete'])) {
	$id_user 	= $_GET['delete'];
	$sql 		= "DELETE FROM users WHERE id_user=$id_user";;

	if ($conn->query($sql) === TRUE) {
	  	header('Location: user.php?status=berhasil');
	  	exit;
	} else {
	  	header('Location: user.php?status=gagal');
	  	exit;
	}
}
?>

<p>Terdapat <strong class="text-danger"><em><?php echo $userTotal['total'] ?></em></strong> pengguna di website ini.</p>
<form action="user.php" method="get" accept-charset="utf-8">
	<div class="input-group mb-3">
		<input type="text" class="form-control" name="keywords" placeholder="Cari pengguna..." aria-label="Nama/Email" aria-describedby="button-addon1" value="<?php if(isset($_GET['keywords'])) { echo $_GET['keywords']; } ?>">
	  <button class="btn btn-info text-white" type="submit" id="button-addon1">
	  	<i class="bi bi-search"></i> Cari
	  </button>
	  <?php if(isset($_GET['keywords'])) { ?>
	  	<a href="user.php" class="btn btn-secondary">
	  		<i class="bi bi-arrow-left"></i> Kembali
	  	</a>
	  <?php } ?>
	  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
		 <i class="bi bi-plus-circle-fill"></i> Tambah Baru
		</button>
	</div>
</form>


<?php if(isset($_GET['status'])) { if($_GET['status']=='berhasil') { ?>
	<div class="alert alert-success">Data berhasil diproses</div>
<?php }else{ ?>
	<div class="alert alert-warning">Oops... Terjadi error.</div>
<?php }} ?>

<form action="user.php" method="post" accept-charset="utf-8">
	<!-- Modal -->
	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pengguna Baru</h1>
	        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      </div>
	      <div class="modal-body">
	        
	        <div class="row mb-3">
	        	<label class="col-md-3">Nama</label>
	        	<div class="col-md-9">
	        		<input type="text" name="nama" class="form-control" placeholder="Nama">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Email</label>
	        	<div class="col-md-9">
	        		<input type="email" name="email" class="form-control" placeholder="Email">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Username</label>
	        	<div class="col-md-9">
	        		<input type="text" name="username" class="form-control" placeholder="Username">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Password</label>
	        	<div class="col-md-9">
	        		<input type="password" name="password" class="form-control" placeholder="Password">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Level</label>
	        	<div class="col-md-9">
	        		<select name="akses_level" class="form-control">
	        			<option value="Admin">Admin</option>
	        			<option value="User">User</option>
	        		</select>
	        	</div>
	        </div>

	      </div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
	        <button type="submit" name="submit" value="tambah" class="btn btn-primary">Tambah Baru</button>
	      </div>
	    </div>
	  </div>
	</div>
</form>

<table class="table table-bordered table-striped">
	<thead>
		<tr>
			<th>No</th>
			<th>Nama</th>
			<th>Username</th>
			<th>Email</th>
			<th>Level</th>
			<th></th>
		</tr>
	</thead>
	<tbody>
		<?php  $no = 1;while($row = $dataUser->fetch_assoc()) { ?>
			<tr>
				<td class="text-center"><?php echo $no ?></td>
				<td><?php echo $row['nama'] ?></td>
				<td><?php echo $row['username'] ?></td>
				<td><?php echo $row['email'] ?></td>
				<td><?php echo $row['akses_level'] ?></td>
				<td>
					<a href="edit-user.php?id_user=<?php echo $row['id_user'] ?>" class="btn btn-sm btn-info">
						<i class="bi bi-pencil-square"></i>
					</a>
					<a href="user.php?delete=<?php echo $row['id_user'] ?>" class="btn btn-sm btn-secondary" onclick="return confirm('Yakin ingin menghapus data ini?')">
						<i class="bi bi-trash-fill"></i>
					</a>
				</td>
			</tr>
		<?php $no++; } ?>
	</tbody>
</table>

<?php 
include('layout/footer.php');
?>