<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Clothing</title>
  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <!-- Custom catalog styles -->
  <link href="<?= base_url('assets/css/catalog.css') ?>" rel="stylesheet">
  <!-- Icons & animation libraries -->
  <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js" crossorigin="anonymous"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.28.0/feather.min.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <!-- If JS is disabled, ensure reveal elements are visible -->
  <noscript>
    <style>
      .reveal-on-scroll{opacity:1;transform:none !important}
    </style>
  </noscript>
  </head>
  <body>
    <?= view('partials/navbar') ?>

  <section class="hero bg-light py-5 reveal-on-scroll">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <h1 class="display-5">Katalog Produk</h1>
            <p class="lead text-muted">Pilihan clothing terbaik. Temukan desain dan ukuran yang cocok, lalu pesan langsung lewat WhatsApp.</p>

            <form class="d-flex my-3" role="search">
              <input class="form-control me-2" type="search" placeholder="Cari produk, mis. hoodie, kaos" aria-label="Search">
              <button class="btn btn-primary" type="submit">Cari</button>
            </form>

            <div class="mt-3">
              <small class="text-muted">Contoh kategori:</small>
              <div class="mt-2">
                <a class="chip me-2">Kaos</a>
                <a class="chip me-2">Hoodie</a>
                <a class="chip">Jaket</a>
              </div>
            </div>
          </div>
          <div class="col-lg-6 d-none d-lg-block">
            <img src="https://via.placeholder.com/700x420?text=Katalog+Clothing" class="img-fluid rounded shadow" alt="Hero">
          </div>
        </div>
      </div>
    </section>

    <main class="container py-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0">Semua Produk</h2>
        <div class="text-muted">Menampilkan <?= is_array($products) ? count($products) : 0 ?> produk</div>
      </div>

      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        <?php if (!empty($products) && is_array($products)): ?>
          <?php foreach ($products as $p): ?>
            <?php
        // If product has a local image path, ensure it's converted to a full URL via base_url().
        $img = '';
        if (!empty($p['image_url'])) {
          $img = base_url($p['image_url']);
        } else {
          $img = 'https://via.placeholder.com/800x500?text=' . rawurlencode($p['name']);
        }
              $msg = !empty($p['whatsapp_text']) ? $p['whatsapp_text'] : "Halo, saya tertarik dengan produk " . $p['name'] . " (Rp " . number_format($p['price'],0,',','.') . "). Apakah masih tersedia?";
              $waLink = 'https://wa.me/' . rawurlencode($waNumber) . '?text=' . rawurlencode($msg);
            ?>
            <div class="col reveal-on-scroll">
              <div class="card product-card h-100 shadow-sm">
                <div class="ratio ratio-4x3">
                  <img src="<?= $img ?>" class="card-img-top object-cover" alt="<?= esc($p['name']) ?>">
                </div>
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title mb-1"><?= esc($p['name']) ?></h5>
                  <div class="mb-2 text-muted small">Rp <?= number_format($p['price'],0,',','.') ?></div>
                  <p class="card-text text-muted small mb-3 flex-grow-1"><?= esc($p['description']) ?></p>
                  <div class="d-grid">
                    <a href="<?= $waLink ?>" target="_blank" class="btn btn-success">Pesan via WhatsApp</a>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-12">
            <div class="alert alert-info">Belum ada produk untuk ditampilkan.</div>
          </div>
        <?php endif; ?>
      </div>
    </main>

    <footer class="site-footer bg-white border-top py-4">
      <div class="container text-center text-muted">&copy; <?= date('Y') ?> Katalog Clothing — dibuat sebagai contoh</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/catalog.js') ?>"></script>
  </body>
</html>
