@extends('layouts.app')

@php
    // Barcode dekoratif, dibentuk dari kode resi supaya tiap kiriman punya pola sendiri.
    $widths = [2, 1, 2];
    foreach (str_split((string) $shipment->tracking_code) as $ch) {
        $n = ord($ch);
        $widths[] = ($n % 3) + 1;
        $widths[] = (($n >> 2) % 2) + 1;
    }
    $widths = array_merge($widths, [1, 2, 2]);
    $barcodeTotal = array_sum($widths);

    // Tautan WhatsApp dari nomor HP (08xx menjadi 628xx).
    $wa = function ($phone) {
        $d = preg_replace('/\D/', '', (string) $phone);
        if ($d === '') {
            return null;
        }
        $d = str_starts_with($d, '62') ? $d : '62' . ltrim($d, '0');
        return 'https://wa.me/' . $d;
    };

    $order = ['menunggu' => 0, 'diantar' => 1, 'selesai' => 2];
    $cur = $order[$shipment->status] ?? -1;
    $steps = [
        ['Kiriman dicatat', 'Menunggu kurir menjemput barang'],
        ['Sedang diantar', 'Kurir menuju alamat tujuan'],
        ['Sampai di tujuan', 'Barang sudah diterima'],
    ];
@endphp

@section('title', 'Detail ' . $shipment->tracking_code)
@section('heading', 'Detail kiriman')
@section('lead', $shipment->item_name . ', diantar dalam kota Banda Aceh.')

@section('actions')
    <a href="{{ route('shipments.index') }}" class="btn btn-line">Kembali ke daftar</a>
    <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-tape">Ubah kiriman</a>
@endsection

@section('content')
    <div class="detail-layout">
        <article class="waybill">
            <div class="wb-tape"></div>
            <div class="wb-top">
                <div class="wb-brand">SENDEN<small>Antar barang dalam kota Banda Aceh</small></div>
                <div class="wb-code">
                    <svg class="barcode" viewBox="0 0 {{ $barcodeTotal }} 50" preserveAspectRatio="none" aria-hidden="true">
                        @php $x = 0; @endphp
                        @foreach($widths as $i => $w)
                            @if($i % 2 === 0)
                                <rect x="{{ $x }}" y="0" width="{{ $w }}" height="50" fill="#101820"/>
                            @endif
                            @php $x += $w; @endphp
                        @endforeach
                    </svg>
                    <div class="wb-codetxt">{{ $shipment->tracking_code }}</div>
                </div>
            </div>

            <div class="perf" aria-hidden="true"></div>

            <div class="wb-section">
                <div class="parties">
                    <div>
                        <p class="wb-label">Pengirim</p>
                        <p class="party-name">{{ $shipment->sender_name }}</p>
                        <p class="party-phone">
                            <a href="tel:{{ $shipment->sender_phone }}">{{ $shipment->sender_phone }}</a>
                            @if($link = $wa($shipment->sender_phone))
                                <a class="wa" href="{{ $link }}" target="_blank" rel="noopener">WhatsApp</a>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="wb-label">Penerima</p>
                        <p class="party-name">{{ $shipment->receiver_name }}</p>
                        <p class="party-phone">
                            <a href="tel:{{ $shipment->receiver_phone }}">{{ $shipment->receiver_phone }}</a>
                            @if($link = $wa($shipment->receiver_phone))
                                <a class="wa" href="{{ $link }}" target="_blank" rel="noopener">WhatsApp</a>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="wb-section">
                <div class="route">
                    <div class="route-stop">
                        <p class="wb-label">Jemput di</p>
                        <p>{{ $shipment->pickup_address }}</p>
                    </div>
                    <div class="route-stop to">
                        <p class="wb-label">Antar ke</p>
                        <p>{{ $shipment->delivery_address }}</p>
                    </div>
                </div>
            </div>

            <div class="wb-section">
                <div class="facts">
                    <div>
                        <p class="wb-label">Barang</p>
                        <p class="fact-value">{{ $shipment->item_name }}</p>
                    </div>
                    <div>
                        <p class="wb-label">Berat</p>
                        <p class="fact-value">{{ $shipment->weight_kg }} kg</p>
                    </div>
                    <div>
                        <p class="wb-label">Ongkos kirim</p>
                        <p class="fact-value big">Rp {{ number_format($shipment->shipping_fee, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="wb-section">
                <p class="wb-label">Catatan</p>
                <p>{{ $shipment->notes ?: 'Tidak ada catatan tambahan.' }}</p>
            </div>
        </article>

        <aside class="form-side" style="position: static;">
            <section class="card">
                <div class="card-head">
                    <h2>Status</h2>
                    <p><span class="badge st-{{ $shipment->status }}">{{ ucfirst($shipment->status) }}</span></p>
                </div>
                <div class="card-body">
                    @if($shipment->status === 'dibatalkan')
                        <div class="cancelled">
                            <strong>Kiriman dibatalkan</strong>
                            Barang ini tidak jadi diantar.
                        </div>
                    @else
                        <ol class="tl">
                            @foreach($steps as $i => [$judul, $ket])
                                <li class="{{ $i < $cur ? 'done' : ($i === $cur ? 'current' : '') }}">
                                    {{ $judul }}
                                    <small>{{ $ket }}</small>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </section>

            <section class="card">
                <div class="card-body side-actions">
                    <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-line">Ubah status atau data</a>
                    <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" onsubmit="return confirm('Hapus kiriman {{ $shipment->tracking_code }}? Data yang dihapus tidak bisa dikembalikan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="width: 100%;">Hapus kiriman</button>
                    </form>
                </div>
            </section>
        </aside>
    </div>
@endsection
