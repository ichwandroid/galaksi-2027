@extends('admin.layouts.app')

@section('title', 'Data Siswa')
@section('page_title', 'Data Siswa Sekolah Alam Anak Saleh')

@section('content')
  <div class="panel-card" style="margin-bottom: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; padding: 20px;">
      <div>
        <strong style="font-size: 18px;">Roster Siswa</strong>
        <div style="color: var(--text-muted); margin-top: 5px;">{{ number_format($totalStudents, 0, ',', '.') }} siswa terdaftar. Data ini digunakan untuk konfirmasi kehadiran.</div>
      </div>
      <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('admin.students.template') }}" class="btn btn-outline" style="white-space: nowrap;">Unduh Template CSV</a>
        <form method="POST" action="{{ route('admin.students.import') }}" enctype="multipart/form-data" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
          @csrf
          <input type="file" name="roster" accept=".csv,text/csv" class="form-control" required aria-label="Pilih file roster CSV" style="width: auto; max-width: 260px;">
          <button type="submit" class="btn btn-crimson" style="white-space: nowrap;">Import CSV</button>
        </form>
      </div>
    </div>
    <div style="border-top: 1px solid var(--border-color); padding: 14px 20px; color: var(--text-muted); font-size: 12px; line-height: 1.6;">
      Format CSV UTF-8 dengan header: <code>jenjang,kelas,rombel,nama_lengkap,no_kk,nama_orang_tua_1,nama_orang_tua_2,email,whatsapp</code>. Kolom <code>no_kk</code> digunakan untuk mendeteksi 1 keluarga (kakak-adik) agar kuota 2 tiket orang tua gratis tidak ganda, dan tidak ditampilkan di form publik. Baris dengan identitas sama akan memperbarui data yang ada. Maksimal ukuran file 20 MB.
    </div>
  </div>

  <div class="toolbar">
    <form method="GET" action="{{ route('admin.students.index') }}" class="filter-form">
      <input type="text" name="q" value="{{ $search }}" placeholder="Cari siswa, orang tua, atau No. KK..." class="form-control" style="width: 260px;">
      <select name="jenjang" class="form-control" style="width: 160px;">
        <option value="">Semua Jenjang</option>
        @foreach ($levels as $level)
          <option value="{{ $level }}" @selected($jenjang === $level)>{{ $level }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-outline">Filter</button>
    </form>
  </div>

  <div class="panel-card">
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Siswa</th>
            <th>Kelas</th>
            <th>No. KK</th>
            <th>Orang Tua 1</th>
            <th>Orang Tua 2</th>
            <th>Email</th>
            <th>WhatsApp</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($students as $student)
            <tr>
              <td><strong>{{ $student->nama_lengkap }}</strong></td>
              <td>{{ $student->jenjang }} · {{ $student->kelas }}{{ $student->rombel ? ' · '.$student->rombel : '' }}</td>
              <td>{{ $student->no_kk ?: '—' }}</td>
              <td>{{ $student->nama_orang_tua_1 }}</td>
              <td>{{ $student->nama_orang_tua_2 }}</td>
              <td>{{ $student->email ?: '—' }}</td>
              <td>{{ $student->whatsapp ?: '—' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 28px;">Belum ada data siswa. Pilih file CSV lalu tekan Import CSV.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($students->hasPages())
      <div class="pagination-wrap">{{ $students->links() }}</div>
    @endif
  </div>
@endsection
