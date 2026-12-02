@extends('admin.layouts.app')

@section('title', 'Konfirmasi Kehadiran & Tiket')
@section('page_title', 'Konfirmasi Kehadiran & Tiket')

@section('content')
  <div class="toolbar">
    <form method="GET" action="{{ route('admin.tickets.index') }}" class="filter-form">
      <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode, nama siswa, kontak..." class="form-control" style="width: 250px;">
      <select name="status" class="form-control" style="width: 160px;">
        <option value="">Semua Status</option>
        <option value="pending" @selected($status === 'pending')>Pending</option>
        <option value="confirmed" @selected($status === 'confirmed')>Terkonfirmasi</option>
        <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
      </select>
      <button type="submit" class="btn btn-outline">Filter</button>
    </form>

    <button type="button" class="btn btn-crimson" data-open-dialog="modal-add-ticket">
      + Tambah Konfirmasi
    </button>
  </div>

  <div class="panel-card">
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Siswa &amp; Orang Tua</th>
            <th>Kategori</th>
            <th>Rincian Tiket</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($orders as $order)
            <tr>
              <td><strong>{{ $order->order_code }}</strong></td>
              <td>
                <div>{{ $order->buyer_name }}</div>
                <div style="font-size: 12px; color: var(--text-muted);">{{ $order->buyer_email }} · {{ $order->buyer_phone }}</div>
                @if ($order->notes)
                  <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 2px;">{{ $order->notes }}</div>
                @endif
              </td>
              <td>
                @if (! $order->is_attending)
                  <span class="badge badge-neutral">Tidak Hadir</span>
                @elseif ($order->category === 'VIP')
                  <span class="badge badge-info">VIP</span>
                @else
                  <span class="badge badge-success">Reguler</span>
                @endif
              </td>
              <td>
                <div><strong>{{ $order->quantity }} tiket</strong></div>
                @if ($order->is_attending)
                  <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 2px;">
                    1 Siswa
                    · {{ $order->parent_tickets_qty }} Ortu
                    @if ($order->upgrade_vip_qty > 0)
                      ({{ $order->upgrade_vip_qty }} VIP)
                    @endif
                    @if ($order->extra_reguler_qty > 0)
                      · +{{ $order->extra_reguler_qty }} Reg
                    @endif
                    @if ($order->extra_vip_qty > 0)
                      · +{{ $order->extra_vip_qty }} VIP
                    @endif
                  </div>
                @endif
              </td>
              <td>{{ $order->total_amount === 0 ? 'Gratis' : 'Rp '.number_format($order->total_amount, 0, ',', '.') }}</td>
              <td>
                <form method="POST" action="{{ route('admin.tickets.status', $order) }}" style="display: flex; gap: 6px; align-items: center;">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                    <option value="pending" @selected($order->status === 'pending')>Pending</option>
                    <option value="confirmed" @selected($order->status === 'confirmed')>Terkonfirmasi</option>
                    <option value="cancelled" @selected($order->status === 'cancelled')>Dibatalkan</option>
                  </select>
                </form>
              </td>
              <td>
                <form method="POST" action="{{ route('admin.tickets.destroy', $order) }}" onsubmit="return confirm('Hapus konfirmasi {{ $order->order_code }}?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger-ghost">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 28px;">Belum ada data konfirmasi kehadiran.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($orders->hasPages())
      <div class="pagination-wrap">{{ $orders->links() }}</div>
    @endif
  </div>

  <dialog id="modal-add-ticket" class="admin-dialog">
    <div class="dialog-head">
      <h3>Tambah Konfirmasi Kehadiran</h3>
      <button type="button" class="btn btn-outline btn-sm" data-close-dialog>Tutup</button>
    </div>
    <form method="POST" action="{{ route('admin.tickets.store') }}" class="dialog-body">
      @csrf
      <div class="form-group">
        <label>Nama Siswa / Pemesan</label>
        <input type="text" name="buyer_name" class="form-control" required>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="buyer_email" class="form-control" required>
        </div>
        <div class="form-group">
          <label>No. Telepon / WA</label>
          <input type="text" name="buyer_phone" class="form-control" required>
        </div>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label>Kategori</label>
          <select name="category" class="form-control">
            <option value="Reguler">Reguler</option>
            <option value="VIP">VIP</option>
          </select>
        </div>
        <div class="form-group">
          <label>Total Tiket (Siswa + Ortu + Tambahan)</label>
          <input type="number" name="quantity" min="1" max="40" value="3" class="form-control" required>
        </div>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label>Total Bayar (Rp)</label>
          <input type="number" name="total_amount" min="0" value="0" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="pending">Pending</option>
            <option value="confirmed">Terkonfirmasi</option>
            <option value="cancelled">Dibatalkan</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Catatan</label>
        <input type="text" name="notes" class="form-control" placeholder="Opsional">
      </div>
      <div class="dialog-foot">
        <button type="button" class="btn btn-outline" data-close-dialog>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Konfirmasi</button>
      </div>
    </form>
  </dialog>
@endsection
