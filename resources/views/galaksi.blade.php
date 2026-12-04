<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'GALAKSI 2027 — Sekolah Alam Anak Saleh' }}</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/aistudio/logo galaktus.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/aistudio/logo galaktus.png') }}">
  <meta name="description" content="{{ $metaDescription ?? 'Gelaran Aktualisasi Talenta Seni dan Prestasi Sekolah Alam Anak Saleh — Sabtu, 16 Januari 2027 di Graha Cakrawala Universitas Negeri Malang.' }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap">
  <link rel="stylesheet" href="{{ asset('css/galaksi.css') }}">
</head>
<body>
@php
  $year = $year ?? '2027';
  $ticketHref = $ticketFormUrl ?? '#form-tiket';
  $tenantHref = $tenantUrl ?? '#info-tenant';
  $sponsorHref = $sponsorUrl ?? '#info-sponsor';
  $emblemSrc = $emblemSrc ?? asset('assets/aistudio/logo galaktus.png');
  $saansLogoSrc = $saansLogoSrc ?? asset('assets/aistudio/7b00066b-1521-4140-86aa-1cafbd042cf7_aff1575e.png');

  $socials = collect($socialLinks ?? [
      ['platform' => 'Instagram', 'handle' => '@sekolahalamanaksaleh', 'href' => null],
      ['platform' => 'YouTube', 'handle' => 'Anak Saleh', 'href' => null],
      ['platform' => 'TikTok', 'handle' => '@galaksi.saans', 'href' => null],
  ])->filter(fn ($item) => strtolower($item['platform'] ?? '') !== 'website');

  $taglineLines = [
      ['text' => 'Pastikan', 'small' => false],
      ['text' => 'Kehadiranmu', 'small' => true],
      ['text' => 'Sekarang', 'small' => false],
  ];

  $showAttendanceSection = false;
  $contactSceneIndex = $showAttendanceSection ? 6 : 5;

  $navItems = array_values(array_filter([
      'Cover',
      'Galaksi',
      'Jenjang',
      'Expo',
      'Jadwal',
      $showAttendanceSection ? 'Kehadiran' : null,
      'Kontak',
  ]));
@endphp

<div class="galaksi-shell">
  <div class="galaksi-bg-wrap">
    <canvas id="galaksi-bg-canvas" class="galaksi-bg-canvas" aria-hidden="true"></canvas>
  </div>

  <main class="galaksi-main">
    <section
      id="galaksi-specimen-root"
      class="galaksi-root"
      data-emblem-src="{{ $emblemSrc }}"
      data-hide-attendance="{{ $showAttendanceSection ? '0' : '1' }}"
      aria-label="GALAKSI 2027 — Sekolah Alam Anak Saleh"
    >
      <div class="lys-stage">
        <div class="lys-vignette" aria-hidden="true"></div>
        <div class="lys-glow" aria-hidden="true"></div>
        <canvas class="lys-gl-canvas" aria-hidden="true"></canvas>

        {{-- ================================ 0 · cover ================================ --}}
        <div class="lys-scene-panel is-active" data-scene-panel="0">
          <div class="lys-cover-top">
            <div class="lys-display lys-hidden-init lys-cover-heading" data-sc="0" data-fx="clip" data-d="0">
              Sekolah Alam<br>Anak Saleh
            </div>
            <div class="lys-display lys-hidden-init lys-cover-tagline" data-sc="0" data-fx="clip" data-d="0.5">
              Gelaran Aktualisasi<br>Talenta Seni<br>dan Prestasi
            </div>
          </div>

          <div class="lys-cover-bottom">
            <div class="lys-hidden-init" data-sc="0" data-fx="rise" data-d="0.3">
              <img
                src="{{ $saansLogoSrc }}"
                alt="SAANS — Sekolah Alam Anak Saleh"
                class="lys-saans-cover-logo"
                draggable="false"
              >
            </div>
          </div>
        </div>

        {{-- ================================ 1 · galaksi ============================== --}}
        <div class="lys-scene-panel" data-scene-panel="1">
          <div class="lys-sec2">
            <div class="lys-eyebrow-row">
              <span class="lys-sans lys-hidden-init lys-sec2-eyebrow" data-sc="1" data-fx="rise" data-d="0">
                Babak I — Sekolah Alam Anak Saleh
              </span>
              <span class="lys-hidden-init lys-eyebrow-rule" data-sc="1" data-fx="line" data-d="0.06"></span>
            </div>
            <h2 class="lys-display lys-hidden-init" data-sc="1" data-fx="clip" data-d="0.1">
              Pertunjukan <em>Teater Musikal</em>
            </h2>
            <div class="lys-hidden-init lys-sec2-line" data-sc="1" data-fx="line" data-d="0.18"></div>
            <p class="lys-display lys-hidden-init lys-sec2-lead" data-sc="1" data-fx="rise" data-d="0.24">
              GALAKSI (Gelaran Aktualisasi Talenta Seni dan Prestasi) dirancang sebagai pertunjukan teater musikal yang memadukan akting, dialog, musik, lagu, gerak, dan tata artistik dalam satu cerita.
            </p>
            <p class="lys-display lys-hidden-init lys-sec2-sub" data-sc="1" data-fx="rise" data-d="0.36">
              Pertunjukan ini melibatkan siswa Playgroup, TK, SD, dan SMP untuk berkarya bersama, dengan peran dan kontribusi yang disesuaikan dengan tahap perkembangan serta kesiapan masing-masing.
            </p>
            <div class="lys-sans lys-hidden-init lys-sec2-keywords" data-sc="1" data-fx="rise" data-d="0.48">
              Akting · Dialog · Musik · Lagu · Gerak · Tata Artistik
            </div>
          </div>
          <div class="lys-sans lys-hidden-init lys-scene-caption" data-sc="1" data-fx="rise" data-d="0.6">
            <span class="lys-crimson">02</span> — Teater Musikal Galaksi
          </div>
        </div>

        {{-- =============================== 2 · jenjang ============================== --}}
        <div class="lys-scene-panel" data-scene-panel="2">
          <div class="lys-sec2">
            <div class="lys-eyebrow-row">
              <span class="lys-sans lys-hidden-init lys-sec2-eyebrow" data-sc="2" data-fx="rise" data-d="0">
                Babak II — Kolaborasi Lintas Jenjang
              </span>
              <span class="lys-hidden-init lys-eyebrow-rule" data-sc="2" data-fx="line" data-d="0.06"></span>
            </div>
            <h2 class="lys-display lys-hidden-init" data-sc="2" data-fx="clip" data-d="0.1">
              Satu Panggung <em>Semua Jenjang</em>
            </h2>
            <div class="lys-hidden-init lys-sec2-line" data-sc="2" data-fx="line" data-d="0.18"></div>
            <p class="lys-display lys-hidden-init lys-sec2-lead lys-sec2-lead--compact" data-sc="2" data-fx="rise" data-d="0.24">
              Setiap jenjang menjadi bagian dari satu rangkaian pertunjukan: siswa Playgroup dan TK berkontribusi melalui gerak dan ekspresi sederhana; siswa SD melalui tari, musik, dialog, dan karya kreatif; sementara siswa SMP dapat berperan dalam seni peran, musik, produksi, serta kolaborasi artistik.
            </p>
            <p class="lys-display lys-hidden-init lys-sec2-sub" data-sc="2" data-fx="rise" data-d="0.36">
              Seluruh bagian dirangkai menjadi pengalaman panggung yang utuh dan mencerminkan semangat belajar serta kreativitas siswa Sekolah Alam Anak Saleh.
            </p>
            <div class="lys-sans lys-hidden-init lys-sec2-keywords" data-sc="2" data-fx="rise" data-d="0.48">
              Playgroup · TK · SD · SMP
            </div>
          </div>
          <div class="lys-sans lys-hidden-init lys-scene-caption" data-sc="2" data-fx="rise" data-d="0.6">
            <span class="lys-crimson">03</span> — Rangkaian Antar Jenjang
          </div>
        </div>

        {{-- ================================= 3 · expo =============================== --}}
        <div class="lys-scene-panel" data-scene-panel="3">
          <div class="lys-sec2">
            <div class="lys-eyebrow-row">
              <span class="lys-sans lys-hidden-init lys-sec2-eyebrow" data-sc="3" data-fx="rise" data-d="0">
                Babak III — Pameran &amp; Ruang Publik
              </span>
              <span class="lys-hidden-init lys-eyebrow-rule" data-sc="3" data-fx="line" data-d="0.06"></span>
            </div>
            <h2 class="lys-display lys-hidden-init" data-sc="3" data-fx="clip" data-d="0.1">
              Expo Pendidikan <em>untuk Publik</em>
            </h2>
            <div class="lys-hidden-init lys-sec2-line" data-sc="3" data-fx="line" data-d="0.18"></div>
            <p class="lys-display lys-hidden-init lys-sec2-lead" data-sc="3" data-fx="rise" data-d="0.24">
              Selain pertunjukan, GALAKSI menghadirkan expo pendidikan yang terbuka bagi masyarakat. Expo menjadi ruang bagi pengunjung untuk mengenal karya, aktivitas, dan lingkungan belajar di Sekolah Alam Anak Saleh.
            </p>
            <p class="lys-display lys-hidden-init lys-sec2-sub" data-sc="3" data-fx="rise" data-d="0.36">
              GALAKSI menjadi wadah aktualisasi siswa sekaligus sarana bagi sekolah untuk berbagi pengalaman pendidikan dengan publik.
            </p>
            <div class="lys-sans lys-hidden-init lys-sec2-keywords" data-sc="3" data-fx="rise" data-d="0.48">
              Karya Siswa · Aktivitas · Lingkungan Belajar
            </div>
          </div>
          <div class="lys-sans lys-hidden-init lys-scene-caption" data-sc="3" data-fx="rise" data-d="0.6">
            <span class="lys-crimson">04</span> — Expo Pendidikan Galaksi
          </div>
        </div>

        {{-- ================================ 4 · jadwal ============================== --}}
        <div class="lys-scene-panel" data-scene-panel="4">
          <div class="lys-jadwal-wrap">
            <div class="lys-jadwal-top">
              <span class="lys-sans lys-hidden-init lys-jadwal-meta lys-jadwal-meta--muted" data-sc="4" data-fx="rise" data-d="0">
                Sekolah Alam Anak Saleh
              </span>
              <span class="lys-hidden-init lys-jadwal-rule" data-sc="4" data-fx="line" data-d="0.05"></span>
              <span class="lys-sans lys-hidden-init lys-jadwal-meta lys-jadwal-meta--crimson" data-sc="4" data-fx="rise" data-d="0">
                Galaksi {{ $year }}
              </span>
            </div>

            <div class="lys-display lys-hidden-init lys-jadwal-day" data-sc="4" data-fx="fade" data-d="0.08">
              Sabtu,
            </div>

            <h2 class="lys-display lys-hidden-init lys-jadwal-date" data-sc="4" data-fx="clip" data-d="0.14">
              16 Januari 2027
            </h2>

            <div class="lys-jadwal-gate-row">
              <span class="lys-hidden-init lys-jadwal-gate-line-left" data-sc="4" data-fx="line" data-d="0.22"></span>
              <span class="lys-sans lys-hidden-init lys-jadwal-gate" data-sc="4" data-fx="rise" data-d="0.24">
                (Open Gate 07.00 WIB)
              </span>
              <span class="lys-hidden-init lys-jadwal-gate-line-right" data-sc="4" data-fx="line" data-d="0.22"></span>
            </div>

            <div class="lys-display lys-hidden-init lys-jadwal-venue" data-sc="4" data-fx="clip" data-d="0.34">
              Graha Cakrawala
            </div>
            <div class="lys-display lys-hidden-init lys-jadwal-uni" data-sc="4" data-fx="rise" data-d="0.42">
              Universitas Negeri Malang
            </div>
          </div>
          <div class="lys-sans lys-hidden-init lys-scene-caption" data-sc="4" data-fx="rise" data-d="0.6">
            <span class="lys-crimson">05</span> — Jadwal &amp; Lokasi
          </div>
        </div>

        {{-- ================================ 5 · tiket =============================== --}}
        <div class="lys-scene-panel lys-display" data-scene-panel="5" @unless ($showAttendanceSection) hidden @endunless>
          <div class="lys-bloom">
            @foreach ($taglineLines as $i => $t)
              <div
                class="lys-hidden-init lys-bloom-line"
                data-sc="5"
                data-fx="clip"
                data-d="{{ $i * 0.14 }}"
                style="{{ $t['small']
                  ? 'font-size:0.4em;font-style:italic;line-height:1.15;margin-left:' . ($i < 2 ? '5.2em' : '4.4em') . ';margin-top:-0.08em;margin-bottom:0.25em;'
                  : 'margin-left:' . ($i > 1 ? '0.35em' : '0') . ';' }}"
              >
                {{ $t['text'] }}
              </div>
            @endforeach

            <div class="lys-hidden-init lys-bloom-cta" data-sc="5" data-fx="rise" data-d="0.65">
              <a
                href="{{ $ticketHref }}"
                class="lys-btn lys-sans"
                data-ticket-btn
              >
                <span>Konfirmasi Kehadiran</span>
                <span class="lys-btn-arr" aria-hidden="true">→</span>
              </a>
              <div class="lys-sans lys-hint-text" data-ticket-hint hidden>
                Tautan formulir konfirmasi kehadiran dapat dihubungkan melalui variabel <code>$ticketFormUrl</code> di controller/route Laravel.
              </div>
            </div>
          </div>
          <div class="lys-sans lys-hidden-init lys-scene-caption" data-sc="5" data-fx="rise" data-d="0.7">
            <span class="lys-crimson">06</span> — Konfirmasi Kehadiran
          </div>
        </div>

        {{-- ============================== 6 · kontak =============================== --}}
        <div class="lys-scene-panel lys-display" data-scene-panel="{{ $contactSceneIndex }}">
          <div class="lys-fin">
            {{-- Left: Sponsored By & Collaboration Partners --}}
            <div class="lys-fin-left lys-fin-partners">
              @php
                $sponsoredBy = $sponsoredBy ?? [
                    [
                        'name' => 'Vauza Tamma Abadi',
                        'logo' => asset('assets/aistudio/sponsor/vauza tamma abadi.jpg'),
                    ],
                ];

                if (!isset($collaborationPartners)) {
                    $umkmDir = public_path('assets/aistudio/umkm');
                    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
                    $collaborationPartners = is_dir($umkmDir)
                        ? collect(\Illuminate\Support\Facades\File::allFiles($umkmDir))
                            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), $allowedExt, true))
                            ->sortBy(fn ($file) => $file->getFilename(), SORT_NATURAL | SORT_FLAG_CASE)
                            ->map(function ($file) {
                                $relative = ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen(public_path()))), '/');
                                $encoded = implode('/', array_map('rawurlencode', explode('/', $relative)));
                                return [
                                    'name' => pathinfo($file->getFilename(), PATHINFO_FILENAME),
                                    'logo' => asset($encoded),
                                ];
                            })
                            ->values()
                            ->all()
                        : [];
                }
              @endphp

              <div class="lys-hidden-init lys-fin-partner-group" data-sc="{{ $contactSceneIndex }}" data-fx="rise" data-d="0.15">
                <div class="lys-sans lys-fin-eyebrow lys-fin-partner-label">Sponsored By</div>
                <div class="lys-fin-partner-grid">
                  @forelse ($sponsoredBy as $sponsor)
                    <div class="lys-fin-partner-item">
                      @if (!empty($sponsor['logo']))
                        <img src="{{ $sponsor['logo'] }}" alt="{{ $sponsor['name'] ?? 'Sponsor' }}" class="lys-fin-partner-logo" draggable="false">
                      @else
                        <span class="lys-sans">{{ $sponsor['name'] ?? '' }}</span>
                      @endif
                    </div>
                  @empty
                    <div class="lys-fin-partner-item is-empty">
                      <span class="lys-sans">Segera Hadir</span>
                    </div>
                  @endforelse
                </div>
              </div>

              <div class="lys-hidden-init lys-fin-partner-group" data-sc="{{ $contactSceneIndex }}" data-fx="rise" data-d="0.35">
                <div class="lys-sans lys-fin-eyebrow lys-fin-partner-label">Collaboration Partners</div>
                <div class="lys-fin-partner-grid is-compact">
                  @forelse ($collaborationPartners as $partner)
                    <div class="lys-fin-partner-item is-compact" title="{{ $partner['name'] ?? 'Partner' }}">
                      @if (!empty($partner['logo']))
                        <img src="{{ $partner['logo'] }}" alt="{{ $partner['name'] ?? 'Partner' }}" class="lys-fin-partner-logo" loading="lazy" draggable="false">
                      @else
                        <span class="lys-sans">{{ $partner['name'] ?? '' }}</span>
                      @endif
                    </div>
                  @empty
                    <div class="lys-fin-partner-item is-empty">
                      <span class="lys-sans">Segera Hadir</span>
                    </div>
                  @endforelse
                </div>
              </div>
            </div>

            {{-- Right: Info Booth Tenant & Info Sponsor --}}
            <div class="lys-fin-right">
              <div class="lys-hidden-init lys-fin-eyebrow" data-sc="{{ $contactSceneIndex }}" data-fx="fade" data-d="0.3">
                Info Booth &amp; Kemitraan
              </div>
              <div class="lys-hidden-init lys-fin-sub" data-sc="{{ $contactSceneIndex }}" data-fx="clip" data-d="0.35">
                @php
                  $isExternalTenant = preg_match('/^https?:\/\//', $tenantHref);
                  $isExternalSponsor = preg_match('/^https?:\/\//', $sponsorHref);
                @endphp
                <a
                  href="{{ $tenantHref }}"
                  @if ($isExternalTenant) target="_blank" rel="noreferrer" @endif
                  data-partner-trigger="tenant"
                >Tenant</a><span class="lys-crimson">·</span><a
                  href="{{ $sponsorHref }}"
                  @if ($isExternalSponsor) target="_blank" rel="noreferrer" @endif
                  data-partner-trigger="sponsor"
                >Sponsor</a>
              </div>

              <div class="lys-hidden-init lys-fin-actions-wrap" data-sc="{{ $contactSceneIndex }}" data-fx="fade" data-d="0.5">
                <div class="lys-fin-actions">
                  <a
                    href="{{ $tenantHref }}"
                    @if ($isExternalTenant) target="_blank" rel="noreferrer" @endif
                    data-partner-trigger="tenant"
                    class="lys-btn lys-sans"
                  >
                    <span>Info UMKM</span>
                    <span class="lys-btn-arr" aria-hidden="true">→</span>
                  </a>
                  <a
                    href="{{ $sponsorHref }}"
                    @if ($isExternalSponsor) target="_blank" rel="noreferrer" @endif
                    data-partner-trigger="sponsor"
                    class="lys-btn lys-sans"
                  >
                    <span>Info Sponsor</span>
                    <span class="lys-btn-arr" aria-hidden="true">→</span>
                  </a>
                </div>
                <div class="lys-sans lys-fin-hint" data-partner-hint hidden></div>
              </div>
            </div>
          </div>

          <div class="lys-sans lys-hidden-init lys-footer" data-sc="{{ $contactSceneIndex }}" data-fx="rise" data-d="0.75">
            <span>SEKOLAH ALAM ANAK SALEH</span>
            <div class="lys-footer-logo">
              <img
                src="{{ $saansLogoSrc }}"
                alt="SAANS — Sekolah Alam Anak Saleh"
                class="lys-footer-logo-img"
                draggable="false"
              >
            </div>
            <span>GALAKSI {{ $year }} · DESIGN BY SAANS</span>
          </div>
        </div>

        {{-- ================================== nav ================================== --}}
        <nav aria-label="Navigasi bagian" class="lys-nav lys-sans">
          @foreach ($navItems as $i => $navLabel)
            <button type="button" data-jump="{{ $i }}" @if ($i === 0) aria-current="step" @endif>
              <span class="lys-lab">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }} {{ $navLabel }}</span>
              <span class="lys-tick"></span>
            </button>
          @endforeach
        </nav>

        {{-- Static print grain --}}
        <svg aria-hidden="true" class="lys-grain" width="100%" height="100%">
          <filter id="lys-grain">
            <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" stitchTiles="stitch" />
            <feColorMatrix values="0 0 0 0 1  0 0 0 0 1  0 0 0 0 1  0 0 0 0.55 0" />
          </filter>
          <rect width="100%" height="100%" filter="url(#lys-grain)" />
        </svg>
      </div>
    </section>
  </main>
</div>

<script src="{{ asset('js/galaksi-experience.js') }}" defer></script>
</body>
</html>
