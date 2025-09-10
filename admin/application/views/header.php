<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Marketplace</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  </head>
  <body>
    
    <nav class="navbar navbar-expand-lg navbar-light" style="background: #2052b1ff;">
      <div class="container">
        <a href="" class="navbar-brand" style="color: white">Admin</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#naff">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="naff">
          <ul class="navbar-nav me-auto">
            <li class="nav-item ">
                <a href="<?php echo base_url("home") ?>" class="nav-link" style="color: white">Home</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url("slider") ?>" class="nav-link" style="color: white">Promo</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url("artikel") ?>" class="nav-link" style="color: white">Terlaris</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url("kategori") ?>" class="nav-link" style="color: white">Merek</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url("produk") ?>" class="nav-link" style="color: white">Produk</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url("member") ?>" class="nav-link" style="color: white">Member</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url("transaksi") ?>" class="nav-link" style="color: white">Transaksi</a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url("voucher") ?>" class="nav-link" style="color: white">Voucher</a>
            </li>
            
      </ul>
      <ul class="navbar-nav ms-auto">
    <li class="nav-item">
        <a href="<?php echo base_url("member/akun") ?>" class="nav-link text-white">
            <?php echo $this->session->userdata("nama") ?>
        </a>
    </li>
    <li class="nav-item">
        <a href="http://localhost/marketplace2986/member/akun" class="nav-link text-white">Login pembeli</a>
    </li>
    <li class="nav-item">
        <a href="<?php echo base_url("logout") ?>" class="nav-link text-white">Logout</a>
    </li>
</ul>


        </div>
      </div>
    </nav>