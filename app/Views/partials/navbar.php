<?php /**
 * Shared navbar partial. Use in all pages for a consistent header.
 * Expects no variables. Uses site_url()/base_url() for links.
 */
?>
<?php $s = site_settings(); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= site_url('/') ?>">
      <?php if (! empty($s['logo'])): ?>
        <img src="<?= base_url($s['logo']) ?>" alt="logo" style="height:36px;margin-right:10px;object-fit:contain">
      <?php endif; ?>
      <span><?= esc($s['site_title'] ?? 'Katalog Clothing') ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('catalog') ?>">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="#features">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
      </ul>

      <div class="d-flex align-items-center">
        <a class="btn btn-outline-secondary me-2 d-none d-lg-inline" href="<?= site_url('catalog') ?>">Lihat Katalog</a>
        <?php $wa = $s['wa_number'] ?? getenv('WA_NUMBER') ?: '6280000000000'; ?>
        <a class="btn btn-success" href="https://wa.me/<?= esc(preg_replace('/[^0-9]/','',$wa)) ?>">Hubungi</a>
      </div>
    </div>
  </div>
</nav>
