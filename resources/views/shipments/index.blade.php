@extends('layouts.app')

@section('title', 'Daftar kiriman')
@section('heading', 'Daftar kiriman')
@section('lead', 'Semua pengantaran dalam kota Banda Aceh: barang, rute, ongkos, dan status.')

@section('actions')
    <a href="{{ route('shipments.create') }}" class="btn btn-primary">Kirim barang</a>
@endsection

@section('content')
    @if($shipments->count() === 0)
        <div class="card empty">
            <div class="box">
                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <h2>Belum ada kiriman</h2>
            <p>Catat kiriman pertama kamu, kode resinya dibuat otomatis.</p>
            <a href="{{ route('shipments.create') }}" class="btn btn-primary">Kirim barang</a>
        </div>
    @else
        <div class="toolbar">
            <div class="search">
                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input id="q" class="input" type="search" placeholder="Cari resi, barang, nama, atau alamat" aria-label="Cari kiriman">
            </div>
            <div class="chips" role="group" aria-label="Filter status">
                <button type="button" class="chip" data-status="all" aria-pressed="true">Semua</button>
                <button type="button" class="chip" data-status="menunggu" aria-pressed="false">Menunggu</button>
                <button type="button" class="chip" data-status="diantar" aria-pressed="false">Diantar</button>
                <button type="button" class="chip" data-status="selesai" aria-pressed="false">Selesai</button>
                <button type="button" class="chip" data-status="dibatalkan" aria-pressed="false">Dibatalkan</button>
            </div>
        </div>
        <p class="count-info" id="countInfo" aria-live="polite"></p>

        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Resi dan status</th>
                        <th>Barang</th>
                        <th>Pengirim dan penerima</th>
                        <th>Rute</th>
                        <th>Ongkir</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($shipments as $shipment)
                        <tr data-row
                            data-status="{{ $shipment->status }}"
                            data-search="{{ mb_strtolower(implode(' ', [$shipment->tracking_code, $shipment->item_name, $shipment->sender_name, $shipment->receiver_name, $shipment->pickup_address, $shipment->delivery_address])) }}">
                            <td data-label="Resi">
                                <div class="cell-stack">
                                    <span class="code">{{ $shipment->tracking_code }}</span>
                                    <span class="badge st-{{ $shipment->status }}">{{ ucfirst($shipment->status) }}</span>
                                </div>
                            </td>
                            <td data-label="Barang">
                                <div>
                                    <strong>{{ $shipment->item_name }}</strong><br>
                                    <span class="sub">{{ $shipment->weight_kg }} kg</span>
                                </div>
                            </td>
                            <td data-label="Pengirim">
                                <div>
                                    <strong>{{ $shipment->sender_name }}</strong><br>
                                    <span class="sub">untuk {{ $shipment->receiver_name }}</span>
                                </div>
                            </td>
                            <td data-label="Rute">
                                <div class="route-mini">
                                    <span title="{{ $shipment->pickup_address }}"><b>Jemput</b> {{ $shipment->pickup_address }}</span>
                                    <span title="{{ $shipment->delivery_address }}"><b>Antar</b> {{ $shipment->delivery_address }}</span>
                                </div>
                            </td>
                            <td data-label="Ongkir"><span class="fee">Rp {{ number_format($shipment->shipping_fee, 0, ',', '.') }}</span></td>
                            <td class="actions-cell">
                                <div class="row-actions">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-line btn-sm">Detail</a>
                                    <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-line btn-sm">Ubah</a>
                                    <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" onsubmit="return confirm('Hapus kiriman {{ $shipment->tracking_code }}? Data yang dihapus tidak bisa dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="no-result" id="noResult" hidden>Tidak ada kiriman yang cocok. Ubah kata kunci atau pilih status lain.</div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    (function () {
        var rows = [].slice.call(document.querySelectorAll('[data-row]'));
        var q = document.getElementById('q');
        var chips = [].slice.call(document.querySelectorAll('.chip'));
        var info = document.getElementById('countInfo');
        var none = document.getElementById('noResult');
        if (!q || !rows.length) { return; }
        var status = 'all';

        function apply() {
            var term = (q.value || '').trim().toLowerCase();
            var shown = 0;
            rows.forEach(function (r) {
                var ok = (status === 'all' || r.getAttribute('data-status') === status)
                    && (!term || r.getAttribute('data-search').indexOf(term) > -1);
                r.hidden = !ok;
                if (ok) { shown++; }
            });
            info.textContent = 'Menampilkan ' + shown + ' dari ' + rows.length + ' kiriman';
            none.hidden = shown !== 0;
        }

        chips.forEach(function (c) {
            c.addEventListener('click', function () {
                status = c.getAttribute('data-status');
                chips.forEach(function (x) { x.setAttribute('aria-pressed', x === c ? 'true' : 'false'); });
                apply();
            });
        });
        q.addEventListener('input', apply);
        apply();
    })();
</script>
@endpush
