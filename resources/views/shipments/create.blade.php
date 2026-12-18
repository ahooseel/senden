@extends('layouts.app')

@section('title', 'Kirim barang')
@section('heading', 'Kirim barang')
@section('lead', 'Isi detail barang dan rute dalam kota Banda Aceh. Kode resi dibuat otomatis saat disimpan.')

@section('actions')
    <a href="{{ route('shipments.index') }}" class="btn btn-line">Kembali ke daftar</a>
@endsection

@section('content')
    @include('shipments._form', [
        'action' => route('shipments.store'),
        'submitLabel' => 'Simpan kiriman',
    ])
@endsection
