<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kolaborasi &amp; Kemitraan — GALAKSI 2027</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/aistudio/logo_GALAKSI_NEW_c6e4942a.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/aistudio/logo_GALAKSI_NEW_c6e4942a.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap">
  <link rel="stylesheet" href="{{ asset('css/galaksi-ticket.css') }}">
</head>
<body>
<div class="ticket-shell">
  <div class="ticket-vignette" aria-hidden="true"></div>
  <svg aria-hidden="true" class="ticket-grain" width="100%" height="100%">
    <filter id="lys-grain">
      <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" stitchTiles="stitch" />
      <feColorMatrix values="0 0 0 0 1  0 0 0 0 1  0 0 0 0 1  0 0 0 0.55 0" />
    </filter>
    <rect width="100%" height="100%" filter="url(#lys-grain)" />
  </svg>

  <main class="ticket-container">
    <header class="ticket-header">
      <a href="{{ route('home') }}" class="ticket-back-link lys-sans">
        <span aria-hidden="true">←</span>
        <span>Kembali ke Galaksi</span>
      </a>
      <div class="ticket-header-brand">
        <span class="ticket-header-meta lys-sans"><img style="width: auto;" src="{{ asset('assets/aistudio/7b00066b-1521-4140-86aa-1cafbd042cf7_aff1575e.png') }}" alt="Sekolah Alam Anak Saleh"></span>
      </div>
    </header>

    <section class="ticket-grid" aria-labelledby="sponsor-title">
      <div>
        <div class="ticket-eyebrow-row">
          <span class="ticket-eyebrow lys-sans">GALAKSI 2027</span>
          <span class="ticket-eyebrow-rule" aria-hidden="true"></span>
        </div>
        <h1 class="ticket-title" id="sponsor-title">Kolaborasi &amp; <em>Kemitraan</em></h1>
        <div class="ticket-divider"></div>
        <p class="ticket-lead">
          Tertarik mendukung GALAKSI 2027? Hubungi panitia untuk memperoleh informasi paket sponsor dan peluang kolaborasi.
        </p>
      </div>

      <div class="ticket-panel">
        <h2 class="ticket-panel-title">Informasi Sponsor</h2>
        <p class="ticket-tier-desc lys-sans" style="margin: 0 0 20px;">
          Kami terbuka untuk berkolaborasi dengan mitra yang ingin mendukung penyelenggaraan GALAKSI 2027.
        </p>
        <a href="https://wa.me/6287700938754?text=Halo%2C%20saya%20ingin%20mengetahui%20informasi%20sponsor%20GALAKSI%202027." target="_blank" rel="noopener noreferrer" class="lys-btn lys-sans">
          <span>Hubungi Panitia Sponsor via WhatsApp</span>
          <span aria-hidden="true">→</span>
        </a>
      </div>
    </section>
  </main>
</div>
</body>
</html>
