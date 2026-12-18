@extends('layouts.app')

@section('title', 'Ubah ' . $shipment->tracking_code)
@section('heading', 'Ubah kiriman')
@section('lead', 'Perbarui barang, alamat, ongkos, atau status untuk resi ' . $shipment->tracking_code . '.')

@section('actions')
    <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-line">Kembali ke detail</a>
@endsection

@section('content')
    @include('shipments._form', [
        'action' => route('shipments.update', $shipment),
        'method' => 'PUT',
        'submitLabel' => 'Simpan perubahan',
    ])
@endsection
