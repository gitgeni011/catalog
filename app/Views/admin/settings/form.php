<?php /** @var array $settings */
$settings = $settings ?? [];
?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Pengaturan Situs</title>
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
                        <h3 class="mb-0">Pengaturan Situs</h3>
                        <p class="text-muted small mb-0">Atur logo, banner, dan informasi kontak</p>
                    </div>
                    <div>
                        <a href="<?= site_url('admin/products') ?>" class="btn btn-outline-secondary">Kembali ke Produk</a>
                    </div>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form action="<?= site_url('admin/settings/save') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Site Title</label>
                                        <input type="text" name="site_title" class="form-control" value="<?= esc($settings['site_title'] ?? '') ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">WhatsApp Number (WA)</label>
                                        <input type="text" name="wa_number" class="form-control" value="<?= esc($settings['wa_number'] ?? '') ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Warna Teks Hero (Banner)</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="color" name="hero_text_color" class="form-control form-control-color" value="<?= esc($settings['hero_text_color'] ?? '#ffffff') ?>" style="width:64px;padding:0;border:none;background:transparent">
                                            <input type="text" name="hero_text_color_text" class="form-control" value="<?= esc($settings['hero_text_color'] ?? '#ffffff') ?>" oninput="document.querySelector('[name=hero_text_color]').value = this.value">
                                        </div>
                                        <div class="form-text">Pilih warna huruf utama pada hero/banner (hex, mis. #ffffff).</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Warna Judul Fitur</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="color" name="feature_title_color" class="form-control form-control-color" value="<?= esc($settings['feature_title_color'] ?? '#222222') ?>" style="width:64px;padding:0;border:none;background:transparent">
                                            <input type="text" name="feature_title_color_text" class="form-control" value="<?= esc($settings['feature_title_color'] ?? '#222222') ?>" oninput="document.querySelector('[name=feature_title_color]').value = this.value">
                                        </div>
                                        <div class="form-text">Warna untuk judul-judul feature pada halaman depan.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Warna Teks Pendukung (muted)</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="color" name="feature_muted_color" class="form-control form-control-color" value="<?= esc($settings['feature_muted_color'] ?? '#6c757d') ?>" style="width:64px;padding:0;border:none;background:transparent">
                                            <input type="text" name="feature_muted_color_text" class="form-control" value="<?= esc($settings['feature_muted_color'] ?? '#6c757d') ?>" oninput="document.querySelector('[name=feature_muted_color]').value = this.value">
                                        </div>
                                        <div class="form-text">Warna untuk teks kecil/penjelasan pada card fitur.</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Current Logo</label>
                                        <div>
                                            <?php if (! empty($settings['logo'])): ?>
                                                <img src="<?= base_url($settings['logo']) ?>" alt="logo" style="max-height:80px;">
                                            <?php else: ?>
                                                <div class="text-muted">No logo uploaded</div>
                                            <?php endif; ?>
                                        </div>
                                        <label class="form-label mt-2">Upload New Logo</label>
                                        <input type="file" name="logo" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Current Banner</label>
                                        <div>
                                            <?php if (! empty($settings['banner'])): ?>
                                                <img src="<?= base_url($settings['banner']) ?>" alt="banner" style="max-width:100%;height:auto;">
                                            <?php else: ?>
                                                <div class="text-muted">No banner uploaded</div>
                                            <?php endif; ?>
                                        </div>
                                        <label class="form-label mt-2">Upload New Banner</label>
                                        <input type="file" name="banner" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-primary" type="submit">Simpan Pengaturan</button>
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
