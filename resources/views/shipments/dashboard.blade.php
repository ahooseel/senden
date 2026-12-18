@extends('layouts.app')

@php
    $total = (int) $totalKiriman;
    $aktif = (int) $kirimanAktif;
    $selesai = (int) $kirimanSelesai;
    $batal = max(0, $total - $aktif - $selesai);
    $persen = $total > 0 ? round($selesai / $total * 100) : 0;
    $pct = fn ($n) => $total > 0 ? round($n / $total * 100, 1) : 0;
    $nama = explode(' ', trim(auth()->user()->name))[0];

    if ($total === 0) {
        $kalimat = 'Belum ada kiriman tercatat. Catat yang pertama untuk mulai.';
    } elseif ($aktif > 0) {
        $kalimat = 'Ada ' . $aktif . ' kiriman yang masih berjalan.';
    } else {
        $kalimat = 'Semua kiriman sudah selesai atau dibatalkan.';
    }
@endphp

@section('title', 'Dashboard')
@section('heading', 'Halo, ' . $nama)
@section('lead', $kalimat)

@section('actions')
    <a href="{{ route('shipments.index') }}" class="btn btn-line">Lihat daftar kiriman</a>
    <a href="{{ route('shipments.create') }}" class="btn btn-primary">Kirim barang</a>
@endsection

@section('content')
    <section class="card ledger" aria-label="Ringkasan kiriman">
        <div class="ledger-cell">
            <span class="ledger-label"><i class="dot" style="--c: var(--ink)"></i>Total kiriman</span>
            <strong class="ledger-num">{{ $total }}</strong>
            <span class="sub">Semua yang pernah dicatat</span>
        </div>
        <div class="ledger-cell">
            <span class="ledger-label"><i class="dot" style="--c: var(--blue)"></i>Berjalan</span>
            <strong class="ledger-num">{{ $aktif }}</strong>
            <span class="sub">Menunggu atau sedang diantar</span>
        </div>
        <div class="ledger-cell">
            <span class="ledger-label"><i class="dot" style="--c: var(--green)"></i>Selesai</span>
            <strong class="ledger-num">{{ $selesai }}</strong>
            <span class="sub">Sudah tiba di tujuan</span>
        </div>
        <div class="ledger-cell">
            <span class="ledger-label"><i class="dot" style="--c: var(--stone)"></i>Dibatalkan</span>
            <strong class="ledger-num">{{ $batal }}</strong>
            <span class="sub">Tidak jadi diantar</span>
        </div>
    </section>

    <div class="two-col">
        <section class="card">
            <div class="card-head">
                <h2>Komposisi kiriman</h2>
            </div>
            <div class="card-body">
                @if($total > 0)
                    <div class="meter" role="img" aria-label="{{ $aktif }} berjalan, {{ $selesai }} selesai, {{ $batal }} dibatalkan">
                        <span style="--c: var(--blue); width: {{ $pct($aktif) }}%"></span>
                        <span style="--c: var(--green); width: {{ $pct($selesai) }}%"></span>
                        <span style="--c: var(--stone); width: {{ $pct($batal) }}%"></span>
                    </div>
                    <ul class="legend">
                        <li><i class="dot" style="--c: var(--blue)"></i>Berjalan <b>{{ $aktif }}</b></li>
                        <li><i class="dot" style="--c: var(--green)"></i>Selesai <b>{{ $selesai }}</b></li>
                        <li><i class="dot" style="--c: var(--stone)"></i>Dibatalkan <b>{{ $batal }}</b></li>
                    </ul>
                    <p class="summary-line"><strong>{{ $persen }}%</strong> kiriman sudah selesai diantar.</p>
                @else
                    <p class="sub">Grafik muncul setelah ada kiriman pertama.</p>
                @endif
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <h2>Alur kerja</h2>
            </div>
            <div class="card-body">
                <ol class="steps">
                    <li>
                        <div>
                            <strong><a href="{{ route('shipments.create') }}">Catat kiriman</a></strong>
                            <span class="sub">Isi barang, pengirim, penerima, dan alamat.</span>
                        </div>
                    </li>
                    <li>
                        <div>
                            <strong><a href="{{ route('shipments.index') }}">Pantau di daftar kiriman</a></strong>
                            <span class="sub">Cari lewat kode resi, nama, atau alamat.</span>
                        </div>
                    </li>
                    <li>
                        <div>
                            <strong>Ubah status jadi selesai</strong>
                            <span class="sub">Buka kiriman, pilih Ubah, lalu simpan.</span>
                        </div>
                    </li>
                </ol>
            </div>
        </section>
    </div>
@endsection
