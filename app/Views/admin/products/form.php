<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Produk</title>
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
        <div class="card">
          <div class="card-body">
            <h4 class="card-title"><?= isset($product) ? 'Edit Produk' : 'Tambah Produk' ?></h4>

            <?php if (session()->getFlashdata('errors')): ?>
              <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $e): ?>
                  <div><?= $e ?></div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" action="<?= isset($product) ? site_url('admin/product/update/'.$product['id']) : site_url('admin/product/store') ?>">
              <div class="row">
                <div class="col-md-8">
                  <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" value="<?= old('name', isset($product) ? $product['name'] : '') ?>">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="text" name="price" class="form-control" value="<?= old('price', isset($product) ? $product['price'] : '') ?>">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4"><?= old('description', isset($product) ? $product['description'] : '') ?></textarea>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">WhatsApp Text (opsional)</label>
                    <input type="text" name="whatsapp_text" class="form-control" value="<?= old('whatsapp_text', isset($product) ? $product['whatsapp_text'] : '') ?>">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="mb-3">
                    <label class="form-label">Gambar (jpg/png)</label>
                    <input type="file" name="image" class="form-control">
                    <?php if (isset($product) && !empty($product['image_url'])): ?>
                      <div class="mt-2"><img src="<?= base_url($product['image_url']) ?>" style="width:100%;border-radius:6px" alt="current"></div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-secondary" href="<?= site_url('admin/products') ?>">Batal</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>try{feather.replace()}catch(e){}</script>
  </body>
  </html>
