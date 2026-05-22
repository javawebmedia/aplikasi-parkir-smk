<?php 
require_once('inc/koneksi.php');

// check level
if($_SESSION['akses_level'] != 'Admin') {
	header('Location: index.php?akses=gagal');
  	exit;
}

$title = 'Jenis Kendaraan';
include('layout/head.php');

// pencarian 
if(isset($_GET['keywords'])) {
	$keywords 	= $_GET['keywords'];
	$sqlTotal 	= "SELECT COUNT(*) AS total 
					FROM jenis_kendaraan 
					WHERE nama_jenis_kendaraan like '%$keywords%' 
						OR keterangan like '%$keywords%'";
	$sqlJenisKendaraan 	= "SELECT * 
					FROM jenis_kendaraan  
					WHERE nama_jenis_kendaraan like '%$keywords%' 
					OR keterangan like '%$keywords%' 
					ORDER BY id_jenis_kendaraan DESC";
}else{
	// semua
	$sqlTotal 			= "SELECT COUNT(*) AS total FROM jenis_kendaraan";
	$sqlJenisKendaraan 	= "SELECT * FROM jenis_kendaraan ORDER BY id_jenis_kendaraan DESC";
}

// hitung data
$total 					= $conn->query($sqlTotal);
$jenisKendaraanTotal 				= $total->fetch_assoc();
$dataJenisKendaraan 	= $conn->query($sqlJenisKendaraan);

// id_user dari session
$id_user 				= $_SESSION['id_user'];
// tambah
if(isset($_POST['submit'])) {
	$nama_jenis_kendaraan	= $_POST['nama_jenis_kendaraan'];
	$keterangan 			= $_POST['keterangan'];
	$status_default 		= $_POST['status_default'];
	$urutan 				= $_POST['urutan'];
	$durasi_parkir_gratis 	= $_POST['durasi_parkir_gratis'];
	$durasi_parkir_harian	= $_POST['durasi_parkir_harian'];
	$tarif_perjam 			= $_POST['tarif_perjam'];
	$tarif_harian 			= $_POST['tarif_harian'];

	// proses tambah
	if($_POST['submit'] =='tambah') {
		$sql 				= "INSERT INTO jenis_kendaraan (id_user, nama_jenis_kendaraan, keterangan, status_default, urutan,
								durasi_parkir_gratis, durasi_parkir_harian, tarif_perjam, tarif_harian)
        						VALUES ('$id_user', '$nama_jenis_kendaraan', '$keterangan', '$status_default', '$urutan',
        							'$durasi_parkir_gratis', '$durasi_parkir_harian', '$tarif_perjam', '$tarif_harian')";
    }elseif($_POST['submit'] =='update') {
    	// proses update
    	$id_jenis_kendaraan	= $_POST['id_jenis_kendaraan'];
    	$sql 				= "UPDATE jenis_kendaraan SET id_user='$id_user', nama_jenis_kendaraan = '$nama_jenis_kendaraan', 
    						keterangan = '$keterangan', status_default = '$status_default', urutan = '$urutan',
    						durasi_parkir_gratis = '$durasi_parkir_gratis', durasi_parkir_harian = '$durasi_parkir_harian', tarif_perjam = '$tarif_perjam', tarif_harian = '$tarif_harian' 
    						WHERE id_jenis_kendaraan='$id_jenis_kendaraan'";				
    }

	if ($conn->query($sql) === TRUE) {
	  	header('Location: jenis-kendaraan.php?status=berhasil');
	  	exit;
	} else {
	  	header('Location: jenis-kendaraan.php?status=gagal');
	  	exit;
	}
}
if(isset($_GET['delete'])) {
	$id_jenis_kendaraan 	= $_GET['delete'];
	$sql 		= "DELETE FROM jenis_kendaraan WHERE id_jenis_kendaraan=$id_jenis_kendaraan";;

	if ($conn->query($sql) === TRUE) {
	  	header('Location: jenis-kendaraan.php?status=berhasil');
	  	exit;
	} else {
	  	header('Location: jenis-kendaraan.php?status=gagal');
	  	exit;
	}
}
?>

<p>Terdapat <strong class="text-danger"><em><?php echo $jenisKendaraanTotal['total'] ?></em></strong> jenis kendaraan di website ini.</p>
<form action="jenis-kendaraan.php" method="get" accept-charset="utf-8">
	<div class="input-group mb-3">
		<input type="text" class="form-control" name="keywords" placeholder="Cari pengguna..." aria-label="Nama/Email" aria-describedby="button-addon1" value="<?php if(isset($_GET['keywords'])) { echo $_GET['keywords']; } ?>">
	  <button class="btn btn-info text-white" type="submit" id="button-addon1">
	  	<i class="bi bi-search"></i> Cari
	  </button>
	  <?php if(isset($_GET['keywords'])) { ?>
	  	<a href="jenis-kendaraan.php" class="btn btn-secondary">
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

<form action="jenis-kendaraan.php" method="post" accept-charset="utf-8">
	<!-- Modal -->
	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-xl">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Jenis Kendaraan Baru</h1>
	        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      </div>
	      <div class="modal-body">
	        
	        <div class="row mb-3">
	        	<label class="col-md-3">Nama</label>
	        	<div class="col-md-9">
	        		<input type="text" name="nama_jenis_kendaraan" class="form-control" placeholder="Nama">
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Durasi Parkir</label>
	        	<div class="col-md-4">
	        		<input type="number" name="durasi_parkir_gratis" class="form-control" placeholder="Durasi Parkir Gratis">
	        		<small class="text-secondary">Durasi parkir gratis (menit)</small>
	        	</div>
	        	<div class="col-md-4">
	        		<input type="number" name="durasi_parkir_harian" class="form-control" placeholder="Durasi Parkir Harian">
	        		<small class="text-secondary">Durasi parkir harian (jam)</small>
	        	</div>
	        </div>

	        <div class="row mb-3">
	        	<label class="col-md-3">Tarif Parkir</label>
	        	
	        	<div class="col-md-4">
	        		<input type="number" name="tarif_perjam" class="form-control" placeholder="Tarif perjam">
	        		<small class="text-secondary">Tarif perjam</small>
	        	</div>
	        	<div class="col-md-5">
	        		<input type="number" name="tarif_harian" class="form-control" placeholder="Tarif Harian">
	        		<small class="text-secondary">Tarif Harian</small>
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
	        	<label class="col-md-3">Status Default</label>
	        	<div class="col-md-9">
	        		<select name="status_default" class="form-control">
	        			<option value="Ya">Ya</option>
	        			<option value="Tidak">Tidak</option>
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
			<th>Durasi Gratis</th>
			<th>Durasi Parkir Harian</th>
			<th>Tarif Perjam</th>
			<th>Tarif Harian</th>
			<th>Default</th>
			<th>Urutan</th>
			<th></th>
		</tr>
	</thead>
	<tbody>
		<?php  $no = 1;while($row = $dataJenisKendaraan->fetch_assoc()) { ?>
			<tr>
				<td class="text-center"><?php echo $no ?></td>
				<td><?php echo $row['nama_jenis_kendaraan'] ?></td>
				<td><?php echo $row['keterangan'] ?></td>
				<td><?php echo $row['durasi_parkir_gratis'] ?> Menit</td>
				<td><?php echo $row['durasi_parkir_harian'] ?> Jam</td>
				<td><?php echo number_format($row['tarif_perjam']) ?></td>
				<td><?php echo number_format($row['tarif_harian']) ?></td>
				<td>
					<?php if($row['status_default']=='Ya') { ?>
						<span class="badge text-bg-success"><i class="bi bi-check-circle-fill"></i> <?php echo $row['status_default'] ?></span>
					<?php }else{ ?>
						<span class="badge text-bg-secondary"><i class="bi bi-x-circle-fill"></i> <?php echo $row['status_default'] ?></span>
					<?php } ?>
				</td>
				<td><?php echo $row['urutan'] ?></td>
				<td>
					<button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#edit-<?php echo $row['id_jenis_kendaraan'] ?>">
					 <i class="bi bi-pencil-square"></i>
					</button>
					<a href="jenis-kendaraan.php?delete=<?php echo $row['id_jenis_kendaraan'] ?>" class="btn btn-sm btn-secondary" onclick="return confirm('Yakin ingin menghapus data ini?')">
						<i class="bi bi-trash-fill"></i>
					</a>

					<form action="jenis-kendaraan.php" method="post" accept-charset="utf-8">
						<!-- Modal -->
						<div class="modal fade" id="edit-<?php echo $row['id_jenis_kendaraan'] ?>" tabindex="-1" aria-labelledby="edit-<?php echo $row['id_jenis_kendaraan'] ?>" aria-hidden="true">
						  <div class="modal-dialog modal-xl">
						    <div class="modal-content">
						      <div class="modal-header">
						        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Jenis Kendaraan Baru</h1>
						        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						      </div>
						      <div class="modal-body">

						      	<input type="hidden" name="id_jenis_kendaraan" value="<?php echo $row['id_jenis_kendaraan'] ?>">
						        
						        <div class="row mb-3">
						        	<label class="col-md-3">Nama</label>
						        	<div class="col-md-9">
						        		<input type="text" name="nama_jenis_kendaraan" class="form-control" placeholder="Nama" value="<?php echo $row['nama_jenis_kendaraan'] ?>">
						        	</div>
						        </div>

						        <div class="row mb-3">
						        	<label class="col-md-3">Durasi Parkir</label>
						        	<div class="col-md-4">
						        		<input type="number" name="durasi_parkir_gratis" class="form-control" placeholder="Durasi Parkir Gratis"  value="<?php echo $row['durasi_parkir_gratis'] ?>">
						        		<small class="text-secondary">Durasi parkir gratis (menit)</small>
						        	</div>
						        	<div class="col-md-4">
						        		<input type="number" name="durasi_parkir_harian" class="form-control" placeholder="Durasi Parkir Harian"  value="<?php echo $row['durasi_parkir_harian'] ?>">
						        		<small class="text-secondary">Durasi parkir harian (jam)</small>
						        	</div>
						        </div>

						        <div class="row mb-3">
						        	<label class="col-md-3">Tarif Parkir</label>
						        	
						        	<div class="col-md-4">
						        		<input type="number" name="tarif_perjam" class="form-control" placeholder="Tarif perjam"  value="<?php echo $row['tarif_perjam'] ?>">
						        		<small class="text-secondary">Tarif perjam</small>
						        	</div>
						        	<div class="col-md-5">
						        		<input type="number" name="tarif_harian" class="form-control" placeholder="Tarif Harian"  value="<?php echo $row['tarif_harian'] ?>">
						        		<small class="text-secondary">Tarif Harian</small>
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
						        		<select name="status_default" class="form-control">
						        			<option value="Ya">Ya</option>
						        			<option value="Tidak" <?php if($row['status_default']=='Tidak') { echo 'selected'; } ?>>Tidak</option>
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