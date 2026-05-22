<?php 
require_once('inc/koneksi.php');
$title = 'Transaksi Parkir';
include('layout/head.php');

// setting local time
date_default_timezone_set('Asia/Jakarta');

// jenis kendaraan
$sqlJenisKendaraan 		= "SELECT * FROM jenis_kendaraan ORDER BY urutan ASC"; 	
$dataJenisKendaraan 	= $conn->query($sqlJenisKendaraan);

// pintu masuk parkir
$sqlPintuParkir 		= "SELECT * FROM pintu_parkir WHERE jenis_pintu = 'Masuk' ORDER BY urutan ASC"; 	
$dataPintuParkir 		= $conn->query($sqlPintuParkir);
// pintu keluar parkir
$sqlPintuKeluar 		= "SELECT * FROM pintu_parkir WHERE jenis_pintu = 'Keluar' ORDER BY urutan ASC"; 	
$dataPintuKeluar 		= $conn->query($sqlPintuKeluar);

// data parkir
if(isset($_GET['cari'])) {
	$status_bayar 	= $_GET['status_bayar'];
	$tanggal_masuk 	= $_GET['tanggal_masuk'].' 00:00:00';
	$tanggal_keluar = $_GET['tanggal_keluar'].' 23:59:59';
	$keywords 		= $_GET['keywords'];
}else{
	$status_bayar 	= 'Semua';
	$tanggal_masuk 	= 'Semua';
	$tanggal_keluar = 'Semua';
	$keywords 		= '';
}

// query dasar
$sqlParkir = "SELECT parkir.*, 
					jenis_kendaraan.nama_jenis_kendaraan, 
					pintu_parkir.nama_pintu_parkir,
					keluar.nama_pintu_parkir AS nama_pintu_keluar
				FROM parkir 
				LEFT JOIN jenis_kendaraan 
					ON jenis_kendaraan.id_jenis_kendaraan = parkir.id_jenis_kendaraan
				LEFT JOIN pintu_parkir 
					ON pintu_parkir.id_pintu_parkir = parkir.id_pintu_parkir
				LEFT JOIN pintu_parkir keluar 
					ON keluar.id_pintu_parkir = parkir.id_pintu_keluar";

// array kondisi
$where = [];

// filter tanggal masuk
if($tanggal_masuk != 'Semua') {
	$where[] = "parkir.tanggal_masuk >= '$tanggal_masuk'";
}

// filter tanggal keluar
if($tanggal_keluar != 'Semua') {
	$where[] = "parkir.tanggal_keluar <= '$tanggal_keluar'";
}

// filter status bayar
if($status_bayar != 'Semua') {
	$where[] = "parkir.status_bayar = '$status_bayar'";
}

// filter keywords
if($keywords != '') {
	$where[] = "( 
					parkir.kode_parkir LIKE '%$keywords%'
					OR parkir.nomor_polisi LIKE '%$keywords%'
					OR jenis_kendaraan.nama_jenis_kendaraan LIKE '%$keywords%' 
					OR pintu_parkir.nama_pintu_parkir LIKE '%$keywords%'
					OR keluar.nama_pintu_parkir LIKE '%$keywords%'
				)";
}

// gabungkan where
if(count($where) > 0) {
	$sqlParkir .= " WHERE ".implode(' AND ', $where);
}

// sorting
$sqlParkir .= " ORDER BY parkir.id_parkir DESC LIMIT 1000";

$dataParkir = $conn->query($sqlParkir);


// id_user dari session
$id_user 				= $_SESSION['id_user'];
$karakter 				= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
$kode_parkir 			= '';
for($i=0; $i<8; $i++) {
	$acak 			= mt_rand(0, strlen($karakter)-1);
	$kode_parkir  .= $karakter[$acak];
}

// tambah
if(isset($_POST['submit'])) {
	

	// proses tambah
	if($_POST['submit'] =='tambah') {
		$id_jenis_kendaraan	= $_POST['id_jenis_kendaraan'];
		$kode_parkir 		= strtoupper($kode_parkir);
		$nomor_polisi 		= strtoupper(str_replace(' ','',$_POST['nomor_polisi']));
		$tanggal_masuk 		= $_POST['tanggal_masuk'].' '.$_POST['jam_masuk'];
		$tanggal_keluar 	= $_POST['tanggal_masuk'].' '.$_POST['jam_masuk'];
		$id_pintu_parkir 	= $_POST['id_pintu_parkir'];
		$status_bayar 		= 'Menunggu';

		$sql 				= "INSERT INTO parkir (id_user, id_jenis_kendaraan, id_pintu_parkir, kode_parkir, 
								nomor_polisi, tanggal_masuk, tanggal_keluar, status_bayar)
        						VALUES ('$id_user', '$id_jenis_kendaraan', '$id_pintu_parkir', '$kode_parkir', 
        						'$nomor_polisi', '$tanggal_masuk', '$tanggal_keluar', '$status_bayar')";
    }elseif($_POST['submit'] =='update') {
    	// proses update
    	$id_jenis_kendaraan	= $_POST['id_jenis_kendaraan'];
    	$id_parkir			= $_POST['id_parkir'];
    	$tanggal_masuk 		= $_POST['tanggal_masuk'].' '.$_POST['jam_masuk'];
    	$tanggal_keluar 	= $_POST['tanggal_keluar'].' '.$_POST['jam_keluar'];
    	$id_pintu_keluar 	= $_POST['id_pintu_keluar'];
    	// ubah ke object datetime
		$masuk  			= new DateTime($tanggal_masuk);
		$keluar 			= new DateTime($tanggal_keluar);
		// hitung selisih
		$selisih 			= $masuk->diff($keluar);

		// total jam
		$total_jam  		= ($selisih->days * 24) + $selisih->h;

		// hasil format jam dan menit
		$durasi_hari 		= $selisih->days;
		$durasi_jam 		= $total_jam;
		$durasi_menit 		= $selisih->i;

    	$sqlTarif 			= "SELECT * 
								FROM jenis_kendaraan 
								WHERE id_jenis_kendaraan 	= '$id_jenis_kendaraan' 
								LIMIT 1";
		$hasilTarif 		= $conn->query($sqlTarif);
		$tarif 				= $hasilTarif->fetch_assoc();

		if($durasi_jam < 1 && $durasi_menit <= $tarif['durasi_parkir_gratis']) {
			$harga_harian 	= 0;
			$harga_perjam 	= 0;
			$total_bayar 	= 0;

		}elseif($durasi_hari <= 1 && $durasi_jam <= $tarif['durasi_parkir_harian']) {
			$harga_harian 	= $tarif['tarif_harian'];
			$harga_perjam 	= $tarif['tarif_perjam'];
			$total_bayar 	= ($durasi_hari * $tarif['tarif_harian']) + ($durasi_jam * $tarif['tarif_perjam']);

		}elseif($durasi_hari >= 1 && $durasi_jam > $tarif['durasi_parkir_harian']) {
			$harga_harian 	= $tarif['tarif_perjam'];
			$harga_perjam 	= $tarif['tarif_perjam'];
			$total_bayar 	= ($durasi_hari * $tarif['tarif_harian']) + ($tarif['durasi_parkir_harian'] * $tarif['tarif_perjam']);

		}else{
			$harga_harian 	= $tarif['tarif_perjam'];
			$harga_perjam 	= $tarif['tarif_harian'];
			$total_bayar 	= $durasi_jam * $tarif['tarif_perjam'];
		}

    	$sql 				= "UPDATE parkir 
    						SET id_user='$id_user', id_jenis_kendaraan = '$id_jenis_kendaraan', 
    							durasi_hari = '$durasi_hari', durasi_jam = '$durasi_jam', durasi_menit = '$durasi_menit', 
    							harga_harian = '$harga_harian', harga_perjam = '$harga_perjam', 
    							total_bayar = '$total_bayar',
    							status_bayar = 'Sudah'
    							WHERE id_parkir='$id_parkir'";				
    }

	if ($conn->query($sql) === TRUE) {
	  	header('Location: parkir.php?status=berhasil');
	  	exit;
	} else {
	  	header('Location: parkir.php?status=gagal');
	  	exit;
	}
}
if(isset($_GET['delete'])) {
	$id_parkir 	= $_GET['delete'];
	$sql 		= "DELETE FROM parkir WHERE id_parkir=$id_parkir";;

	if ($conn->query($sql) === TRUE) {
	  	header('Location: parkir.php?status=berhasil');
	  	exit;
	} else {
	  	header('Location: parkir.php?status=gagal');
	  	exit;
	}
}
?>

<form action="parkir.php" method="get" accept-charset="utf-8" class="bg-body-secondary border-secondary p-3 rounded mb-2">
	<div class="input-group">
		<select name="status_bayar" class="form-control">
			<option value="Semua">Semua Status</option>
			<option value="Belum" <?php if(isset($_GET['status_bayar']) && $_GET['status_bayar'] == 'Belum') { echo 'selected'; } ?>>Belum Bayar</option>
			<option value="Sudah" <?php if(isset($_GET['status_bayar']) && $_GET['status_bayar'] == 'Sudah') { echo 'selected'; } ?>>Sudah Bayar</option>
		</select>
		<input type="date" class="form-control" name="tanggal_masuk" placeholder="Tanggal masuk" value="<?php if(isset($_GET['tanggal_masuk'])) { echo $_GET['tanggal_masuk']; }else{ echo date('Y-m-d'); } ?>">

		<input type="date" class="form-control" name="tanggal_keluar" placeholder="Tanggal masuk" value="<?php if(isset($_GET['tanggal_keluar'])) { echo $_GET['tanggal_keluar']; }else{ echo date('Y-m-d'); } ?>">

		<input type="text" class="form-control" name="keywords" placeholder="Cari..." aria-label="Cari..." aria-describedby="button-addon1" value="<?php if(isset($_GET['keywords'])) { echo $_GET['keywords']; } ?>">

		  <button class="btn btn-success" type="submit" name="cari" value="Cari" id="button-addon1">
		  	<i class="bi bi-search"></i> Cari
		  </button>
	  <?php if(count($_GET) > 0) { ?>
	  	<a href="parkir.php" class="btn btn-secondary">
	  		<i class="bi bi-arrow-left"></i> Kembali
	  	</a>
	  <?php } ?>
	  	
	</div>
</form>


<div class="row">
	<div class="col-md-12">
		<div class="card mb-2 mt-2">
			<div class="card-header">
				<strong><i class="bi bi-plus-circle-fill"></i> INPUT DATA KENDARAAN PARKIR</strong>
			</div>
			<div class="card-body bg-warning-subtle">
				<form action="parkir.php" method="post" accept-charset="utf-8">
					<div class="row g-3 align-items-stretch">

						<div class="col-md-9">
							<div class="row">
								<div class="col-md-6 mb-2">
									<div class="form-floating">
										<select name="id_jenis_kendaraan" class="form-control">
						        			<?php while($row = $dataJenisKendaraan->fetch_assoc()) { ?>
							        			<option value="<?php echo $row['id_jenis_kendaraan'] ?>" <?php if($row['status_default']=='Ya') { echo 'selected'; } ?>>
							        				<?php echo $row['nama_jenis_kendaraan'] ?> - <?php echo $row['keterangan'] ?>
							        			</option>
							        		<?php } ?>
						        		</select>
						        		<label>Jenis Kendaraan</label>
									</div>
								</div>

								<div class="col-md-6 mb-2">
									<div class="form-floating">
										<select name="id_pintu_parkir" class="form-control">
						        			<?php while($row = $dataPintuParkir->fetch_assoc()) { ?>
							        			<option value="<?php echo $row['id_pintu_parkir'] ?>">
							        				<?php echo $row['nama_pintu_parkir'] ?> - <?php echo $row['keterangan'] ?>
							        			</option>
							        		<?php } ?>
						        		</select>
						        		<label>Pintu Masuk</label>
									</div>
								</div>

								<div class="col-md-4 mb-2">
									<div class="form-floating">
									    <input type="date" 
									    	   name="tanggal_masuk" 
									    	   id="tanggal_masuk" 
									    	   class="form-control" 
									    	   placeholder="Tanggal masuk" value="<?php echo date('Y-m-d') ?>">
									    <label>Tanggal Masuk</label>
									</div>
								</div>

								<div class="col-md-4 mb-2">
									<div class="form-floating">
									    <input type="time" 
									    	   name="jam_masuk" 
									    	   id="jam_masuk" 
									    	   class="form-control" 
									    	   placeholder="Jam masuk" value="<?php echo date('H:i') ?>">
									    <label>Jam Masuk</label>
									</div>
								</div>

								<script>
									function updateJamMasuk() {
									    const now = new Date();

									    const jam   = String(now.getHours()).padStart(2, '0');
									    const menit = String(now.getMinutes()).padStart(2, '0');

									    // format HH:MM
									    const waktu = `${jam}:${menit}`;

									    document.getElementById('jam_masuk').value = waktu;
									}

									// jalankan pertama kali
									updateJamMasuk();

									// update setiap 1 detik
									setInterval(updateJamMasuk, 1000);
								</script>

								<div class="col-md-4 mb-2">
									<div class="form-floating">
										<input type="text" 
											   name="nomor_polisi" 
											   class="form-control text-uppercase" 
											   placeholder="Nomor Kendaraan">
										<label>Nomor Polisi</label>
									</div>
								</div>

							</div>
						</div>

						
							<div class="col-md-3 d-flex">
								<button type="submit" name="submit" 
										value="tambah" 
										id="tambah" 
										class="btn btn-primary w-100 h-100">
									<i class="bi bi-plus-circle-fill"></i> Simpan 
								</button>
							</div>
						

					</div>
				</form>

				
			</div>
		</div>
	</div>
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<strong><i class="bi bi-p-circle-fill"></i> DATA KENDARAAN PARKIR</strong>
			</div>
			<div class="card-body">
				<!-- tabel -->
				<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No</th>
							<th>Informasi</th>
							<th>Tgl Masuk</th>
							<th>Tgl Keluar</th>
							<th>Durasi</th>
							<th>Tarif</th>
							<th>Total</th>
							<th>Status Bayar</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<?php  $no = 1;while($row = $dataParkir->fetch_assoc()) { ?>
							<tr>
								<td class="text-center"><?php echo $no ?></td>
								<td><strong><?php echo $row['nama_jenis_kendaraan'] ?></strong>
									<br>
									<small class="text-secondary">
										No Plat: <?php echo $row['nomor_polisi'] ?>
										<br>No Tiket: <?php echo $row['kode_parkir'] ?>
										<br>Gate Masuk: <?php echo $row['nama_pintu_parkir'] ?>
										<br>Gate Keluar: <?php echo $row['nama_pintu_keluar'] ?>
									</small>
								</td>
								<td><?php echo date('d-m-Y',strtotime($row['tanggal_masuk'])) ?>
									<br><small>Jam: <?php echo date('H:i:s',strtotime($row['tanggal_masuk'])) ?>
								</td>
								<td><?php echo date('d-m-Y',strtotime($row['tanggal_keluar'])) ?>
									<br><small>Jam: <?php echo date('H:i:s',strtotime($row['tanggal_keluar'])) ?>
								</td>
								<td>
									<?php echo $row['durasi_hari'] ?> Hari
									<br>
									<small class="text-secondary">
										<?php echo $row['durasi_jam'] ?> Jam <?php echo $row['durasi_menit'] ?> Menit
									</small>
								</td>
								<td>
									<?php echo number_format($row['harga_harian'] ?? 0) ?>
								</td>
								<td>
									<?php echo number_format($row['total_bayar'] ?? 0) ?>
								</td>
								<td>
									<?php if($row['status_bayar']=='Sudah') { ?>
										<span class="badge text-bg-success"><i class="bi bi-check-circle-fill"></i> <?php echo $row['status_bayar'] ?></span>
									<?php }else{ ?>
										<span class="badge text-bg-secondary"><i class="bi bi-x-circle-fill"></i> <?php echo $row['status_bayar'] ?></span>
									<?php } ?>
								</td>
								<td>
									
									<button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#edit-<?php echo $row['id_parkir'] ?>">
									 <i class="bi bi-box-arrow-right"></i> Keluar
									</button>
									<a href="parkir.php?delete=<?php echo $row['id_parkir'] ?>" class="btn btn-sm btn-secondary" onclick="return confirm('Yakin ingin menghapus data ini?')">
										<i class="bi bi-trash-fill"></i>
									</a>

									<form action="parkir.php" method="post" accept-charset="utf-8">
										<!-- Modal -->
										<div class="modal fade" id="edit-<?php echo $row['id_parkir'] ?>" tabindex="-1" aria-labelledby="edit-<?php echo $row['id_parkir'] ?>" aria-hidden="true">
										  <div class="modal-dialog modal-xl">
										    <div class="modal-content">
										      <div class="modal-header">
										        <h1 class="modal-title fs-5" id="exampleModalLabel">Keluar Parkiran: <?php echo $row['kode_parkir'] ?></h1>
										        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										      </div>
										      <div class="modal-body">

										      	<input type="hidden" name="id_parkir" value="<?php echo $row['id_parkir'] ?>">
										      	<input type="hidden" name="id_jenis_kendaraan" value="<?php echo $row['id_jenis_kendaraan'] ?>">
										        
										        <table class="table table-striped">
										        	<tbody>
										        		<tr>
										        			<td width="30%">Nomor Polisi</td>
										        			<td><?php echo $row['nomor_polisi'] ?></td>
										        		</tr>
										        		<tr>
										        			<td>Jenis Kendaraan</td>
										        			<td><?php echo $row['nama_jenis_kendaraan'] ?></td>
										        		</tr>
										        		<tr>
										        			<td>Pintu Masuk</td>
										        			<td><?php echo $row['nama_pintu_parkir'] ?></td>
										        		</tr>
										        		<tr>
										        			<td>Pintu Keluar</td>
										        			<td>
										        				<select name="id_pintu_keluar" class="form-control">
												        			<?php 
												        			$pintuKeluar 			= "SELECT * FROM pintu_parkir WHERE jenis_pintu = 'Keluar' ORDER BY urutan ASC";
																	$dataPintuKeluarUpdate 	= $conn->query($pintuKeluar);

																	while($rowKeluar = $dataPintuKeluarUpdate->fetch_assoc()) { 
												        			 ?>
													        			<option value="<?php echo $rowKeluar['id_pintu_parkir'] ?>"  <?php if($row['id_pintu_keluar']==$rowKeluar['id_pintu_parkir']) { echo 'selected'; } ?>>
													        				<?php echo $rowKeluar['nama_pintu_parkir'] ?> - <?php echo $rowKeluar['keterangan'] ?>
													        			</option>
													        		<?php } ?>
												        		</select>
										        			</td>
										        		</tr>
										        		<tr>
										        			<td>Tanggal jam Masuk</td>
										        			<td>
										        				<div class="row g-2">
																  <div class="col-md">
																    <div class="form-floating">
																      <input type="date" class="form-control" id="floatingInputGrid<?php echo $row['id_parkir'] ?>" placeholder="Tanggal masuk" name="tanggal_masuk" value="<?php echo date('Y-m-d',strtotime($row['tanggal_masuk'])) ?>">
																      <label for="floatingInputGrid<?php echo $row['id_parkir'] ?>">Tanggal Masuk</label>
																    </div>
																  </div>
																  <div class="col-md">
																    <div class="form-floating">
																      <input type="time" class="form-control" id="floatingInputGrid<?php echo $row['id_parkir']+1 ?>" placeholder="Jam masuk" name="jam_masuk" value="<?php echo date('H:i',strtotime($row['tanggal_masuk'])) ?>">
																      <label for="floatingInputGrid<?php echo $row['id_parkir']+1 ?>">Jam Masuk</label>
																    </div>
																  </div>
																</div>
										        			</td>
										        		</tr>
										        		
										        		<tr>
										        			<td>Tanggal jam Keluar</td>
										        			<td>
										        				<div class="row g-2">
																  <div class="col-md">
																    <div class="form-floating">
																      <input type="date" class="form-control" id="Keluar<?php echo $row['id_parkir'] ?>" placeholder="Tanggal keluar" name="tanggal_keluar" value="<?php echo date('Y-m-d') ?>">
																      <label for="Keluar<?php echo $row['id_parkir'] ?>">Tanggal keluar</label>
																    </div>
																  </div>
																  <div class="col-md">
																    <div class="form-floating">
																      <input type="time" class="form-control" id="Keluar<?php echo $row['id_parkir']+1 ?>" placeholder="Jam keluar" name="jam_keluar" value="<?php echo date('H:i') ?>">
																      <label for="Keluar<?php echo $row['id_parkir']+1 ?>">Jam keluar</label>
																    </div>
																  </div>
																</div>

										        				
										        			</td>
										        		</tr>
										        	</tbody>
										        </table>
										        

										      </div>
										      <div class="modal-footer">
										        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
										        <button type="submit" name="submit" value="update" class="btn btn-primary">
										        	<i class="bi bi-box-arrow-right"></i> Ya, Keluarkan dari Tempat Parkir
										        </button>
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
				<!-- end tabel -->
			</div>
		</div>
	</div>
</div>

<?php 
include('layout/footer.php');
?>