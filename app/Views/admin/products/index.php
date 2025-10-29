<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js" crossorigin="anonymous"></script>
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.28.0/feather.min.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>body{font-family:'Inter',sans-serif;background:#f8f9fa}</style>
  </head>
  <body>
    <?= view('partials/navbar') ?>

    <main class="py-5">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h3 class="mb-0">Produk</h3>
            <p class="text-muted small mb-0">Kelola katalog produk Anda</p>
          </div>
          <div>
            <a href="<?= site_url('admin/settings') ?>" class="btn btn-outline-secondary me-2">Pengaturan Situs</a>
            <a href="<?= site_url('admin/product/create') ?>" class="btn btn-primary">Tambah Produk</a>
          </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="card">
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="table-light">
                  <tr>
                    <th style="width:60px">#</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th class="text-end">Aksi</th>
                  </tr>
                </thead>
                <tbody>
          <?php foreach ($products as $i => $p): ?>
                    <tr>
            <td><?= ($i + 1) ?></td>
                      <td style="width:120px">
                        <?php if (!empty($p['image_url'])): ?>
                          <img src="<?= base_url($p['image_url']) ?>" alt="<?= esc($p['name']) ?>" style="width:100px;object-fit:cover;border-radius:6px">
                        <?php else: ?>
                          <div class="text-muted small">-</div>
                        <?php endif; ?>
                      </td>
                      <td><?= esc($p['name']) ?></td>
                      <td>Rp <?= number_format($p['price'],0,',','.') ?></td>
                      <td class="text-end">
                        <a href="<?= site_url('admin/product/edit/'.$p['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <a href="<?= site_url('admin/product/delete/'.$p['id']) ?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>try{feather.replace()}catch(e){}</script>
  </body>
  </html>
