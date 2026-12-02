<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Konfirmasi Kehadiran — GALAKSI {{ $setting->event_year }}</title>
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

  <div class="ticket-container">
    <header class="ticket-header">
      <a href="{{ route('home') }}" class="ticket-back-link lys-sans">
        <span aria-hidden="true">←</span>
        <span>Kembali ke Galaksi</span>
      </a>

      <div class="ticket-header-brand">
        <span class="ticket-header-meta lys-sans"><img style="width: auto;" src="{{ asset('assets/aistudio/7b00066b-1521-4140-86aa-1cafbd042cf7_aff1575e.png') }}" alt=""></span>
      </div>
    </header>

    <div class="ticket-grid">
      <div>
        <div class="ticket-eyebrow-row">
          <span class="ticket-eyebrow lys-sans">Konfirmasi Kehadiran · Galaksi {{ $setting->event_year }}</span>
          <span class="ticket-eyebrow-rule"></span>
        </div>

        <h1 class="ticket-title">Konfirmasi <em>Kehadiran</em></h1>
        <div class="ticket-divider"></div>

        <p class="ticket-lead">
          Setiap siswa yang hadir berhak mendapatkan <strong>gratis 1 Tiket Siswa &amp; 2 Tiket Orang Tua Reguler</strong>. Anda juga dapat memindahkan (upgrade) tiket orang tua ke VIP atau menambah tiket Reguler/VIP tambahan.
        </p>

        <div class="ticket-event-box">
          <div class="ticket-event-row">
            <span class="ticket-event-label lys-sans">Tanggal</span>
            <span class="ticket-event-val lys-sans">{{ $setting->event_date_label }}</span>
          </div>
          <div class="ticket-event-row">
            <span class="ticket-event-label lys-sans">Open Gate</span>
            <span class="ticket-event-val lys-sans">{{ $setting->open_gate_label }}</span>
          </div>
          <div class="ticket-event-row">
            <span class="ticket-event-label lys-sans">Lokasi</span>
            <span class="ticket-event-val lys-sans">{{ $setting->venue_name }}, {{ $setting->venue_city }}</span>
          </div>
        </div>

        <div class="ticket-event-box" style="margin-bottom: 0;">
          <div class="ticket-event-label lys-sans" style="color: #e6e1cf; margin-bottom: 10px;">Ketentuan Hak &amp; Opsi Tiket</div>
          <div class="ticket-event-row">
            <span class="ticket-event-label lys-sans">Hak Siswa Hadir</span>
            <span class="ticket-event-val lys-sans">1 Tiket Siswa + 2 Ortu Reguler (<strong>Gratis</strong>)</span>
          </div>
          <div class="ticket-event-row">
            <span class="ticket-event-label lys-sans">Upgrade Ortu ke VIP</span>
            <span class="ticket-event-val lys-sans">+ Rp {{ number_format($prices['upgrade_vip'], 0, ',', '.') }} / tiket</span>
          </div>
          <div class="ticket-event-row">
            <span class="ticket-event-label lys-sans">Tambah Tiket Reguler</span>
            <span class="ticket-event-val lys-sans">Rp {{ number_format($prices['reguler'], 0, ',', '.') }} / tiket</span>
          </div>
          <div class="ticket-event-row">
            <span class="ticket-event-label lys-sans">Tambah Tiket VIP</span>
            <span class="ticket-event-val lys-sans">Rp {{ number_format($prices['vip'], 0, ',', '.') }} / tiket</span>
          </div>
        </div>
      </div>

      <div class="ticket-panel">
        <h2 class="ticket-panel-title">Formulir Konfirmasi Kehadiran</h2>

        @if ($errors->any())
          <div class="ticket-error-box lys-sans">
            <strong>Mohon periksa kembali isian Anda:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('tickets.store') }}">
          @csrf

          <input type="hidden" id="student_id" name="student_id" value="{{ old('student_id') }}">

          <div class="form-row-2">
            <div class="form-field">
              <label for="jenjang" class="lys-sans">Jenjang</label>
              <select id="jenjang" class="form-input" data-student-level required><option value="">Pilih jenjang</option></select>
            </div>
            <div class="form-field">
              <label for="kelas" class="lys-sans">Kelas</label>
              <select id="kelas" class="form-input" data-student-class disabled required><option value="">Pilih kelas</option></select>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="rombel" class="lys-sans">Rombel</label>
              <select id="rombel" class="form-input" data-student-group disabled required><option value="">Pilih rombel</option></select>
            </div>
            <div class="form-field">
              <label for="student_name" class="lys-sans">Nama Lengkap Siswa</label>
              <select id="student_name" class="form-input" data-student-name disabled required><option value="">Pilih nama siswa</option></select>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="parent_one" class="lys-sans">Nama Orang Tua 1</label>
              <input id="parent_one" type="text" class="form-input" readonly aria-readonly="true" placeholder="Terisi setelah memilih siswa">
            </div>
            <div class="form-field">
              <label for="parent_two" class="lys-sans">Nama Orang Tua 2</label>
              <input id="parent_two" type="text" class="form-input" readonly aria-readonly="true" placeholder="Terisi setelah memilih siswa">
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="buyer_email" class="lys-sans">Email</label>
              <input id="buyer_email" type="email" name="buyer_email" value="{{ old('buyer_email') }}" class="form-input" placeholder="nama@email.com" required>
            </div>

            <div class="form-field">
              <label for="buyer_phone" class="lys-sans">No. WhatsApp</label>
              <input id="buyer_phone" type="text" name="buyer_phone" value="{{ old('buyer_phone') }}" class="form-input" placeholder="08xxxxxxxxxx" required>
            </div>
          </div>

          <div class="ticket-event-box lys-sans" data-family-quota-notice hidden style="padding: 14px 16px; margin-bottom: 18px; font-size: 13px; line-height: 1.5; color: #e6e1cf;">
            Kuota <strong>2 Tiket Orang Tua gratis</strong> untuk keluarga ini sudah tercatat pada konfirmasi siswa sebelumnya. Siswa ini tetap mendapat <strong>1 Tiket Siswa gratis</strong>, dan Anda masih dapat menambah tiket tambahan di bawah.
          </div>

          <div class="form-field" data-upgrade-field>
            <label for="upgrade_vip_qty" class="lys-sans">Pindah / Upgrade Tiket Orang Tua (Awalnya 2 Reguler Gratis)</label>
            <select id="upgrade_vip_qty" name="upgrade_vip_qty" class="form-input" data-upgrade-select>
              <option value="0" @selected((int) old('upgrade_vip_qty', 0) === 0)>Tetap 2 Tiket Ortu Reguler (Gratis — Rp 0)</option>
              <option value="1" @selected((int) old('upgrade_vip_qty', 0) === 1)>1 Reguler + 1 Pindah ke VIP (+Rp {{ number_format($prices['upgrade_vip'], 0, ',', '.') }})</option>
              <option value="2" @selected((int) old('upgrade_vip_qty', 0) === 2)>2 Pindah ke VIP Semua (+Rp {{ number_format($prices['upgrade_vip'] * 2, 0, ',', '.') }})</option>
            </select>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="extra_reguler_qty" class="lys-sans">Tambah Reguler (Rp {{ number_format($prices['reguler'], 0, ',', '.') }})</label>
              <input id="extra_reguler_qty" type="number" name="extra_reguler_qty" min="0" max="20" value="{{ old('extra_reguler_qty', 0) }}" class="form-input" data-extra-reguler>
            </div>

            <div class="form-field">
              <label for="extra_vip_qty" class="lys-sans">Tambah VIP (Rp {{ number_format($prices['vip'], 0, ',', '.') }})</label>
              <input id="extra_vip_qty" type="number" name="extra_vip_qty" min="0" max="20" value="{{ old('extra_vip_qty', 0) }}" class="form-input" data-extra-vip>
            </div>
          </div>

          <div class="ticket-breakdown lys-sans" data-breakdown-box>
            <div class="ticket-breakdown-row">
              <span>Tiket Siswa</span>
              <strong data-summary-student>1 tiket (Gratis)</strong>
            </div>
            <div class="ticket-breakdown-row">
              <span>Tiket Orang Tua</span>
              <strong data-summary-parent>2 Reguler (Gratis)</strong>
            </div>
            <div class="ticket-breakdown-row" data-summary-extra-row hidden>
              <span>Tiket Tambahan</span>
              <strong data-summary-extra>-</strong>
            </div>
          </div>

          <div class="ticket-summary">
            <span class="ticket-summary-label lys-sans">Estimasi Biaya</span>
            <span class="ticket-summary-total" data-total-display>Gratis (Rp 0)</span>
          </div>

          <button type="submit" class="lys-btn lys-sans">
            <span>Kirim Konfirmasi Kehadiran</span>
            <span aria-hidden="true">→</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const PRICE_REGULER = {{ $prices['reguler'] }};
    const PRICE_VIP = {{ $prices['vip'] }};
    const PRICE_UPGRADE = {{ $prices['upgrade_vip'] }};

    const levelSelect = document.querySelector('[data-student-level]');
    const classSelect = document.querySelector('[data-student-class]');
    const groupSelect = document.querySelector('[data-student-group]');
    const studentSelect = document.querySelector('[data-student-name]');
    const studentId = document.querySelector('#student_id');
    const studentFields = {
      parent_one: document.querySelector('#parent_one'),
      parent_two: document.querySelector('#parent_two'),
      buyer_email: document.querySelector('#buyer_email'),
      buyer_phone: document.querySelector('#buyer_phone'),
    };

    const upgradeField = document.querySelector('[data-upgrade-field]');
    const familyQuotaNotice = document.querySelector('[data-family-quota-notice]');
    const upgradeSelect = document.querySelector('[data-upgrade-select]');
    const extraRegulerInput = document.querySelector('[data-extra-reguler]');
    const extraVipInput = document.querySelector('[data-extra-vip]');

    let parentQuotaClaimed = false;

    const summaryStudent = document.querySelector('[data-summary-student]');
    const summaryParent = document.querySelector('[data-summary-parent]');
    const summaryExtraRow = document.querySelector('[data-summary-extra-row]');
    const summaryExtra = document.querySelector('[data-summary-extra]');
    const totalDisplay = document.querySelector('[data-total-display]');

    const resetOptions = (element, label) => {
      element.replaceChildren(new Option(label, ''));
      element.disabled = true;
    };

    const loadOptions = async (element, label, params) => {
      resetOptions(element, label);
      const query = new URLSearchParams(params);
      const response = await fetch(`{{ route('tickets.students.options') }}?${query}`);
      if (!response.ok) return;
      (await response.json()).forEach((item) => {
        const value = typeof item === 'string' ? item : item.id;
        const text = typeof item === 'string' ? item : item.nama_lengkap;
        element.add(new Option(text, value));
      });
      element.disabled = false;
    };

    loadOptions(levelSelect, 'Pilih jenjang', {});

    levelSelect.addEventListener('change', () => {
      resetOptions(classSelect, 'Pilih kelas');
      resetOptions(groupSelect, 'Pilih rombel');
      resetOptions(studentSelect, 'Pilih nama siswa');
      studentId.value = '';
      parentQuotaClaimed = false;
      updateSummary();
      if (levelSelect.value) loadOptions(classSelect, 'Pilih kelas', { jenjang: levelSelect.value });
    });

    classSelect.addEventListener('change', () => {
      resetOptions(groupSelect, 'Pilih rombel');
      resetOptions(studentSelect, 'Pilih nama siswa');
      studentId.value = '';
      parentQuotaClaimed = false;
      updateSummary();
      if (classSelect.value) loadOptions(groupSelect, 'Pilih rombel', { jenjang: levelSelect.value, kelas: classSelect.value });
    });

    groupSelect.addEventListener('change', () => {
      resetOptions(studentSelect, 'Pilih nama siswa');
      studentId.value = '';
      parentQuotaClaimed = false;
      updateSummary();
      if (groupSelect.value) loadOptions(studentSelect, 'Pilih nama siswa', { jenjang: levelSelect.value, kelas: classSelect.value, rombel: groupSelect.value, q: '' });
    });

    studentSelect.addEventListener('change', async () => {
      studentId.value = studentSelect.value;
      if (!studentId.value) return;
      const response = await fetch(`{{ url('/tiket/siswa') }}/${studentId.value}`);
      if (!response.ok) return;
      const student = await response.json();
      studentFields.parent_one.value = student.nama_orang_tua_1 || '';
      studentFields.parent_two.value = student.nama_orang_tua_2 || '';
      studentFields.buyer_email.value = student.email || '';
      studentFields.buyer_phone.value = student.whatsapp || '';
      parentQuotaClaimed = Boolean(student.parent_quota_claimed);
      if (parentQuotaClaimed) {
        upgradeSelect.value = '0';
      }
      updateSummary();
    });

    const updateSummary = () => {
      familyQuotaNotice.hidden = !parentQuotaClaimed;
      upgradeField.hidden = parentQuotaClaimed;

      const upgradeQty = parentQuotaClaimed ? 0 : Math.max(0, Math.min(2, Number(upgradeSelect.value || 0)));
      const extraReg = Math.max(0, Math.min(20, Number(extraRegulerInput.value || 0)));
      const extraVip = Math.max(0, Math.min(20, Number(extraVipInput.value || 0)));

      summaryStudent.textContent = '1 tiket (Gratis)';

      if (parentQuotaClaimed) {
        summaryParent.textContent = '0 tiket (Kuota keluarga sudah terpakai)';
      } else {
        const parentReg = 2 - upgradeQty;
        const parentParts = [];
        if (parentReg > 0) parentParts.push(`${parentReg} Reguler (Gratis)`);
        if (upgradeQty > 0) parentParts.push(`${upgradeQty} Upgrade VIP`);
        summaryParent.textContent = parentParts.join(' + ');
      }

      const extraParts = [];
      if (extraReg > 0) extraParts.push(`${extraReg} Reguler`);
      if (extraVip > 0) extraParts.push(`${extraVip} VIP`);

      if (extraParts.length > 0) {
        summaryExtraRow.hidden = false;
        summaryExtra.textContent = extraParts.join(', ');
      } else {
        summaryExtraRow.hidden = true;
        summaryExtra.textContent = '-';
      }

      const total = (upgradeQty * PRICE_UPGRADE) + (extraReg * PRICE_REGULER) + (extraVip * PRICE_VIP);
      totalDisplay.textContent = total === 0
        ? 'Gratis (Rp 0)'
        : 'Rp ' + total.toLocaleString('id-ID');
    };

    upgradeSelect.addEventListener('change', updateSummary);
    extraRegulerInput.addEventListener('input', updateSummary);
    extraRegulerInput.addEventListener('change', updateSummary);
    extraVipInput.addEventListener('input', updateSummary);
    extraVipInput.addEventListener('change', updateSummary);
    updateSummary();
  });
</script>
</body>
</html>
