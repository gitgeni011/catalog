<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Clothing — Landing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
      :root{
        /* configurable colors (can be set in writable/settings.json or via SettingsModel)
           - hero_text_color: color for hero text
           - feature_title_color: color for feature titles
        */
        --hero-text-color: <?= esc($s['hero_text_color'] ?? '#ffffff') ?>;
        --feature-title-color: <?= esc($s['feature_title_color'] ?? '#222222') ?>;
        --feature-muted-color: <?= esc($s['feature_muted_color'] ?? '#6c757d') ?>;
      }

      body{font-family:'Inter',sans-serif;background:#fff}
      .hero{height:80vh;display:flex;align-items:center;position:relative}
      /* apply gradient overlay together with banner image */
      .hero-bg{background-position:center;background-size:cover;background-repeat:no-repeat;}
      .hero .left{max-width:640px}
      .hero h1{color:var(--hero-text-color);text-shadow:0 2px 12px rgba(0,0,0,0.35)}
      .hero .lead{color:rgba(255,255,255,0.95)}
      .cta-btn{padding:14px 28px;border-radius:999px}
      .muted{color:var(--feature-muted-color)}

      /* features styling */
      .feature-card{background:transparent;border:0;padding:18px 8px}
      .feature-icon{width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,rgba(255,255,255,0.08),rgba(255,255,255,0.02));box-shadow:0 6px 20px rgba(8,20,50,0.06)}
      .feature-title{color:var(--feature-title-color);margin-top:14px;font-weight:600}
      .feature-card:hover .feature-icon{transform:translateY(-6px);transition:transform .28s ease}
    </style>
  <!-- Icons & animation libraries -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" crossorigin="anonymous">
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.28.0/feather.min.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <!-- AOS for scroll animations -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  </head>
  <body>
    <?php $s = site_settings(); ?>
    <?= view('partials/navbar') ?>
  <header class="hero">
      <?php $bannerUrl = ! empty($s['banner'] ?? '') ? base_url($s['banner']) : 'https://via.placeholder.com/1400x500?text=Katalog+Clothing'; ?>
      <div class="hero-bg" style="background:linear-gradient(90deg, rgba(2,27,71,0.75) 0%, rgba(0,123,255,0.25) 60%), url('<?= $bannerUrl ?>') center/cover no-repeat; position:absolute;inset:0;z-index:0;filter:brightness(.95)"></div>
      <div class="container" style="position:relative;z-index:2">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 left">
            <h1 class="display-4"><?= esc($s['site_title'] ?? 'Katalog Clothing') ?></h1>
            <p class="lead muted">Pilihan pakaian berkualitas yang mudah dipesan. Temukan produk terbaik dan pesan langsung melalui katalog kami.</p>
            <div class="mt-4">
              <a class="btn btn-success cta-btn me-3" href="<?= site_url('catalog') ?>">Lihat Katalog</a>
              <a class="btn btn-outline-primary cta-btn" href="#features">Pelajari Selengkapnya</a>
            </div>
          </div>
          <div class="col-lg-6 d-none d-lg-block text-end">
            <!-- optional hero image shown on large screens in addition to banner background -->
            <?php if (! empty($s['logo'] ?? '')): ?>
              <img src="<?= base_url($s['logo']) ?>" class="img-fluid rounded shadow" style="max-height:240px;filter:drop-shadow(0 6px 20px rgba(0,0,0,.18))" alt="Logo">
            <?php else: ?>
              <img src="https://via.placeholder.com/720x420?text=Katalog+Clothing" class="img-fluid rounded shadow" style="max-height:240px;filter:drop-shadow(0 6px 20px rgba(0,0,0,.18))" alt="Hero">
            <?php endif; ?>
          </div>
        </div>
      </div>
    </header>

    <section id="features" class="py-5">
      <div class="container">
        <div class="row gy-4">
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="50">
            <div class="feature-card text-center">
              <div class="feature-icon mx-auto">
                <!-- Use a broadly-available Font Awesome icon for reliability -->
                <i class="fa-solid fa-award fa-2x" style="color:var(--feature-title-color)"></i>
              </div>
              <div class="feature-title">Kualitas Terjamin</div>
              <p class="muted">Kami memastikan setiap produk melewati QC ketat sebelum dikirim.</p>
            </div>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
            <div class="feature-card text-center">
              <div class="feature-icon mx-auto">
                <i class="fa-solid fa-box-open fa-2x" style="color:var(--feature-title-color)"></i>
              </div>
              <div class="feature-title">Minimum Order Rendah</div>
              <p class="muted">Mulai dari 24 pcs untuk pesanan custom.</p>
            </div>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="250">
            <div class="feature-card text-center">
              <div class="feature-icon mx-auto">
                <i class="fa-solid fa-truck-fast fa-2x" style="color:var(--feature-title-color)"></i>
              </div>
              <div class="feature-title">Pengiriman Seluruh Indonesia</div>
              <p class="muted">Kirim ke alamat Anda dengan partner logistik terpercaya.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer id="contact" class="py-5 bg-light">
      <div class="container text-center">
        <p class="mb-1">Butuh bantuan? Hubungi kami via WhatsApp.</p>
        <a class="btn btn-success" href="https://wa.me/6280000000000">Chat WhatsApp</a>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS init -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function(){
        AOS.init({duration:700,once:true});
        if (window.feather) { try{ feather.replace(); }catch(e){} }
      });
    </script>

    <!--
      How to change the text colors:
      - Edit writable/settings.json (or use the Settings admin to set keys):
        {
          "hero_text_color": "#ffffff",
          "feature_title_color": "#0b2f5a",
          "feature_muted_color": "#6c757d"
        }
      - The view reads these via site_settings() and exposes them as CSS variables.
    -->
  </body>
  </html>
