<?php 
require_once('inc/koneksi.php');

// check level
if($_SESSION['akses_level'] != 'Admin') {
	header('Location: index.php?akses=gagal');
  	exit;
}

$title = 'Pintu Parkir';
include('layout/head.php');

// pencarian 
if(isset($_GET['keywords'])) {
	$keywords 	= $_GET['keywords'];
	$sqlTotal 	= "SELECT COUNT(*) AS total 
					FROM pintu_parkir 
					WHERE nama_pintu_parkir like '%$keywords%' 
						OR keterangan like '%$keywords%'";
	$sqlJenisKendaraan 	= "SELECT * 
					FROM pintu_parkir  
					WHERE nama_pintu_parkir like '%$keywords%' 
					OR keterangan like '%$keywords%' 
					ORDER BY id_pintu_parkir DESC";
}else{
	// data semua
	$sqlTotal 			= "SELECT COUNT(*) AS total FROM pintu_parkir";
	$sqlJenisKendaraan 	= "SELECT * FROM pintu_parkir ORDER BY id_pintu_parkir DESC";
}

// hitung jumlah
$total 					= $conn->query($sqlTotal);
$jenisKendaraanTotal 				= $total->fetch_assoc();
$dataJenisKendaraan 	= $conn->query($sqlJenisKendaraan);

// id_user dari session
$id_user 				= $_SESSION['id_user'];
// tambah
if(isset($_POST['submit'])) {
	$nama_pintu_parkir	= $_POST['nama_pintu_parkir'];
	$keterangan 		= $_POST['keterangan'];
	$jenis_pintu 		= $_POST['jenis_pintu'];
	$urutan 			= $_POST['urutan'];

	// proses tambah
	if($_POST['submit'] =='tambah') {
		$sql 				= "INSERT INTO pintu_parkir (id_user, nama_pintu_parkir, keterangan, jenis_pintu, urutan)
        						VALUES ('$id_user', '$nama_pintu_parkir', '$keterangan', '$jenis_pintu', '$urutan')";
    }elseif($_POST['submit'] =='update') {
    	// proses update
    	$id_pintu_parkir	= $_POST['id_pintu_parkir'];
    	$sql 				= "UPDATE pintu_parkir SET id_user='$id_user', nama_pintu_parkir = '$nama_pintu_parkir', keterangan = '$keterangan', jenis_pintu = '$jenis_pintu', urutan = '$urutan' WHERE id_pintu_parkir='$id_pintu_parkir'";				
    }

	if ($conn->query($sql) === TRUE) {
	  	header('Location: pintu-parkir.php?status=berhasil');
	  	exit;
	} else {
	  	header('Location: pintu-parkir.php?status=gagal');
	  	exit;
	}
}
if(isset($_GET['delete'])) {
	$id_pintu_parkir 	= $_GET['delete'];
	$sql 		= "DELETE FROM pintu_parkir WHERE id_pintu_parkir=$id_pintu_parkir";;

	if ($conn->query($sql) === TRUE) {
	  	header('Location: pintu-parkir.php?status=berhasil');
	  	exit;
	} else {
	  	header('Location: pintu-parkir.php?status=gagal');
	  	exit;
	}
}
?>

<p>Terdapat <strong class="text-danger"><em><?php echo $jenisKendaraanTotal['total'] ?></em></strong> pintu parkir di website ini.</p>
<form action="pintu-parkir.php" method="get" accept-charset="utf-8">
	<div class="input-group mb-3">
		<input type="text" class="form-control" name="keywords" placeholder="Cari..." aria-label="Cari..." aria-describedby="button-addon1" value="<?php if(isset($_GET['keywords'])) { echo $_GET['keywords']; } ?>">
	  <button class="btn btn-info text-white" type="submit" id="button-addon1">
	  	<i class="bi bi-search"></i> Cari
	  </button>
	  <?php if(isset($_GET['keywords'])) { ?>
	  	<a href="pintu-parkir.php" class="btn btn-secondary">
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

<form action="pintu-parkir.php" method="post" accept-charset="utf-8">
	<!-- Modal -->
	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pintu Parkir Baru</h1>
	        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      </div>
	      <div class="modal-body">
	        
	        <div class="row mb-3">
	        	<label class="col-md-3">Nama</label>
	        	<div class="col-md-9">
	        		<input type="text" name="nama_pintu_parkir" class="form-control" placeholder="Nama">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Keterangan</label>
	        	<div class="col-md-9">
	        		<textarea name="keterangan" class="form-control" placeholder="Keterangan"></textarea>
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Urutan</label>
	        	<div class="col-md-9">
	        		<input type="number" name="urutan" class="form-control" placeholder="Urutan">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Jenis Pintu</label>
	        	<div class="col-md-9">
	        		<select name="jenis_pintu" class="form-control">
	        			<option value="Masuk">Masuk</option>
	        			<option value="Keluar">Keluar</option>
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
			<th>Keterangan</th>
			<th>Jenis</th>
			<th>Urutan</th>
			<th></th>
		</tr>
	</thead>
	<tbody>
		<?php  $no = 1;while($row = $dataJenisKendaraan->fetch_assoc()) { ?>
			<tr>
				<td class="text-center"><?php echo $no ?></td>
				<td><?php echo $row['nama_pintu_parkir'] ?></td>
				<td><?php echo $row['keterangan'] ?></td>
				<td><?php echo $row['jenis_pintu'] ?></td>
				<td><?php echo $row['urutan'] ?></td>
				<td>
					<button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#edit-<?php echo $row['id_pintu_parkir'] ?>">
					 <i class="bi bi-pencil-square"></i>
					</button>
					<a href="pintu-parkir.php?delete=<?php echo $row['id_pintu_parkir'] ?>" class="btn btn-sm btn-secondary" onclick="return confirm('Yakin ingin menghapus data ini?')">
						<i class="bi bi-trash-fill"></i>
					</a>

					<form action="pintu-parkir.php" method="post" accept-charset="utf-8">
						<!-- Modal -->
						<div class="modal fade" id="edit-<?php echo $row['id_pintu_parkir'] ?>" tabindex="-1" aria-labelledby="edit-<?php echo $row['id_pintu_parkir'] ?>" aria-hidden="true">
						  <div class="modal-dialog">
						    <div class="modal-content">
						      <div class="modal-header">
						        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pintu Parkir Baru</h1>
						        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						      </div>
						      <div class="modal-body">

						      	<input type="hidden" name="id_pintu_parkir" value="<?php echo $row['id_pintu_parkir'] ?>">
						        
						        <div class="row mb-3">
						        	<label class="col-md-3">Nama</label>
						        	<div class="col-md-9">
						        		<input type="text" name="nama_pintu_parkir" class="form-control" placeholder="Nama" value="<?php echo $row['nama_pintu_parkir'] ?>">
						        	</div>
						        </div>

						        <div class="row mb-3">
						        	<label class="col-md-3">Keterangan</label>
						        	<div class="col-md-9">
						        		<textarea name="keterangan" class="form-control" placeholder="Keterangan"><?php echo $row['keterangan'] ?></textarea>
						        	</div>
						        </div>

						        <div class="row mb-3">
						        	<label class="col-md-3">Urutan</label>
						        	<div class="col-md-9">
						        		<input type="number" name="urutan" class="form-control" placeholder="Urutan" value="<?php echo $row['urutan'] ?>">
						        	</div>
						        </div>

						        <div class="row mb-3">
						        	<label class="col-md-3">Level</label>
						        	<div class="col-md-9">
						        		<select name="jenis_pintu" class="form-control">
						        			<option value="Masuk">Masuk</option>
						        			<option value="Keluar" <?php if($row['jenis_pintu']=='Keluar') { echo 'selected'; } ?>>Keluar</option>
						        		</select>
						        	</div>
						        </div>

						      </div>
						      <div class="modal-footer">
						        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						        <button type="submit" name="submit" value="update" class="btn btn-primary">Update Data</button>
						      </div>
						    </div>
						  </div>
						</div>
					</form>
				</td>
			</tr>
		<?php $no++; } ?>
	</tbody>
</table>

<?php 
include('layout/footer.php');
?>