<nav class="navbar navbar-expand-lg bg-success rounded">
  <div class="container-fluid">
    <a class="navbar-brand font-weight-bold text-warning" href="index.php">Java Web Media</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active text-white" aria-current="page" href="index.php"><i class="bi bi-house"></i> Dashboard</a>
        </li>
        
        <li class="nav-item">
          <a href="parkir.php" class="nav-link text-white"><i class="bi bi-p-circle"></i> Transaksi Parkir</a>
        </li>
        <?php if($_SESSION['akses_level']=='Admin') { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-card-checklist"></i> Master
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="jenis-kendaraan.php">Jenis Kendaraan</a></li>
              <!-- <li><a class="dropdown-item" href="tarif-parkir.php">Tarif Parkir</a></li> -->
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="pintu-parkir.php">Pintu Parkir</a></li>
            </ul>
          </li>
          
          <li class="nav-item">
            <a class="nav-link text-white" href="user.php"><i class="bi bi-people"></i> Pengguna</a>
          </li>
        <?php } ?>
      </ul>
      <div class="d-flex" role="search">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active text-white" aria-current="page" href="akun.php">
              <i class="bi bi-person-check"></i> <?php echo $_SESSION['nama'] ?> (<?php echo $_SESSION['akses_level'] ?>)
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-warning" href="logout.php">
              <strong><i class="bi bi-box-arrow-in-right"></i></strong>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
<div class="container mt-3">
  <h1><?php echo $title ?></h1>
  <hr>