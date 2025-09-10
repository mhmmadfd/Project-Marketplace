<!-- Slider -->
<div id="carouselExampleCaptions" class="carousel slide mt-4" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php foreach ($slider as $key => $value): ?>
            <div class="carousel-item <?= $key == 0 ? 'active' : '' ?>">
                <img src="<?= $this->config->item("url_slider") . $value["foto_slider"] ?>" class="d-block w-100 rounded" style="max-height: 400px; object-fit: cover;">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
                    <h5><?= $value['caption_slider'] ?></h5>
                </div>
            </div>
        <?php endforeach ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Search Form -->
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form class="d-flex" method="GET" action="<?= base_url('produk/cari') ?>">
                <input class="form-control me-2" type="search" name="keyword" placeholder="Cari produk favoritmu..." value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>
        </div>
    </div>
</div>

<!-- Kategori Produk -->
<section class="bg-white py-5">
    <div class="container">
        <h4 class="text-center mb-4">Merek Produk</h4>
        <div class="row text-center">
            <?php foreach ($kategori as $value): ?>
                <div class="col-md-3 mb-4">
                    <a href="<?= base_url("kategori/detail/" . $value["id_kategori"]) ?>" class="text-decoration-none text-dark">
                        <img src="<?= $this->config->item("url_kategori") . $value["foto_kategori"] ?>" class="rounded-circle shadow" style="width: 120px; height: 120px; object-fit: cover;">
                        <h6 class="mt-3"><?= $value['nama_kategori'] ?></h6>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- Produk Terbaru -->
<section class="bg-light py-5">
    <div class="container">
        <h4 class="text-center mb-4">Produk Terbaru</h4>
        <div class="row">
            <?php foreach ($produk as $value): ?>
                <div class="col-md-3 mb-4">
                    <a href="<?= base_url("produk/detail/" . $value["id_produk"]) ?>" class="text-decoration-none">
                        <div class="card shadow-sm h-100 border-0">
                            <img src="<?= $this->config->item("url_produk") . $value["foto_produk"] ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h6 class="card-title"><?= $value['nama_produk'] ?></h6>
                                <p class="text-danger">Rp <?= number_format($value['harga_produk'], 0, ',', '.') ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- Artikel Terbaru -->
<section class="bg-white py-5">
    <div class="container">
        <h4 class="text-center mb-4">Produk Terlaris</h4>
        <div class="row">
            <?php foreach ($artikel as $value): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= $this->config->item("url_artikel") . $value["foto_artikel"] ?>" class="card-img-top" style="height: 160px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="card-title"><?= $value['judul_artikel'] ?></h6>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
