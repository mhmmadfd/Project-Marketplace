<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Member Marketplace</title>
    <link rel="stylesheet" href=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light" style="background: #2c2c2c;">
        <div class="container">
            <a href=""class="navbar-brand" href="#" style="color: white">Member</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#naff">
                <span class="navbar-toggler-icon"></span>
            </button>
                
            <div class="collapse navbar-collapse"id="naff">
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a href="<?php echo base_url("")?>" class="nav-link" style="color: white">Home</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url("kategori")?>"class="nav-link" style="color: white">Merek</a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('produk') ?>" class="nav-link" style="color: white">Produk</a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('keranjang') ?>" class="nav-link" style="color: white">Keranjang</a>
            </li>
        </ul>

             <?php if ($this->session->userdata("id_member")): ?>
                <ul class="navbar-nav ms-auto">
                         <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: white">
              Toko
                  </a>
                  <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="<?php echo base_url("seller/produk")?>" > Produk saya</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?php echo base_url("seller/transaksi")?>">Riwayat Penjualan Saya</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?php echo base_url("transaksi") ?>" >Riwayat Pembelian Saya</a>
                    </li> 
                  </ul>
                </li>
                <li class="nav-item">
                    <a href="<?php  echo base_url('home') ?>" class="nav-link" style="color: white">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php  echo base_url('akun') ?>" class="nav-link" style="color: white">
                        <?= $this->session->userdata('nama_member') ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo base_url("logout")?>" class="nav-link" style="color: white">Logout</a>
                </li>  
                
            <?php endif ?>

            <?php if (!$this->session->userdata("id_member")): ?>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#login" class="nav-link" style="color: white">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo base_url("register") ?>" class="nav-link" style="color: white">Register</a>
                    </li>
                </ul>
            <?php endif ?>
        </ul>
    </div>
</div>
</nav>