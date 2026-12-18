{{-- Formulir bersama untuk Tambah dan Ubah kiriman.
     Variabel: $action, $submitLabel, $method (opsional: 'PUT'), $shipment (opsional) --}}
@php
    $s = $shipment ?? null;
    $statuses = [
        'menunggu' => ['Menunggu', '#c58a00'],
        'diantar' => ['Diantar', '#1d4ed8'],
        'selesai' => ['Selesai', '#0f7b55'],
        'dibatalkan' => ['Dibatalkan', '#55606b'],
    ];
    $currentStatus = old('status', $s->status ?? 'menunggu');
@endphp

<form action="{{ $action }}" method="POST" class="form-layout">
    @csrf
    @if(!empty($method))
        @method($method)
    @endif

    <div class="form-main">
        <section class="card">
            <div class="card-head"><h2>Barang</h2></div>
            <div class="card-body">
                <div class="field">
                    <label for="item_name">Nama barang</label>
                    <input id="item_name" class="input" type="text" name="item_name" value="{{ old('item_name', $s->item_name ?? '') }}" placeholder="Contoh: dokumen, kue basah, paket makanan" required>
                </div>
                <div class="field">
                    <label for="weight_kg">Berat</label>
                    <div class="affix">
                        <input id="weight_kg" type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg', $s->weight_kg ?? 1) }}" required>
                        <span>kg</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-head"><h2>Pengirim dan penerima</h2></div>
            <div class="card-body">
                <div class="grid-2">
                    <div class="field">
                        <label for="sender_name">Nama pengirim</label>
                        <input id="sender_name" class="input" type="text" name="sender_name" value="{{ old('sender_name', $s->sender_name ?? '') }}" required>
                    </div>
                    <div class="field">
                        <label for="sender_phone">No. HP pengirim</label>
                        <input id="sender_phone" class="input" type="tel" inputmode="tel" name="sender_phone" value="{{ old('sender_phone', $s->sender_phone ?? '') }}" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="field">
                        <label for="receiver_name">Nama penerima</label>
                        <input id="receiver_name" class="input" type="text" name="receiver_name" value="{{ old('receiver_name', $s->receiver_name ?? '') }}" required>
                    </div>
                    <div class="field">
                        <label for="receiver_phone">No. HP penerima</label>
                        <input id="receiver_phone" class="input" type="tel" inputmode="tel" name="receiver_phone" value="{{ old('receiver_phone', $s->receiver_phone ?? '') }}" placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-head"><h2>Rute</h2></div>
            <div class="card-body">
                <div class="field">
                    <label for="pickup_address">Alamat jemput</label>
                    <textarea id="pickup_address" class="textarea" name="pickup_address" rows="2" placeholder="Contoh: Jl. T. Hasan Dek, Baiturrahman" required>{{ old('pickup_address', $s->pickup_address ?? '') }}</textarea>
                </div>
                <div class="field">
                    <label for="delivery_address">Alamat tujuan</label>
                    <textarea id="delivery_address" class="textarea" name="delivery_address" rows="2" placeholder="Contoh: Jl. Syiah Kuala, Kuta Alam" required>{{ old('delivery_address', $s->delivery_address ?? '') }}</textarea>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-head"><h2>Ongkos dan status</h2></div>
            <div class="card-body">
                <div class="field">
                    <label for="shipping_fee">Ongkos kirim</label>
                    <div class="affix">
                        <span>Rp</span>
                        <input id="shipping_fee" type="number" name="shipping_fee" value="{{ old('shipping_fee', $s->shipping_fee ?? 15000) }}" required>
                    </div>
                </div>

                <div class="field">
                    <span class="label" id="status-label">Status pengiriman</span>
                    <div class="status-options" role="radiogroup" aria-labelledby="status-label">
                        @foreach($statuses as $value => [$label, $color])
                            <label class="status-opt">
                                <input type="radio" name="status" value="{{ $value }}" @checked($currentStatus === $value) required>
                                <span class="opt"><i class="dot" style="--c: {{ $color }}"></i>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="field">
                    <label for="notes">Catatan <span class="opt-note">(boleh dikosongkan)</span></label>
                    <textarea id="notes" class="textarea" name="notes" rows="2" placeholder="Patokan lokasi, jam antar, atau pesan untuk kurir">{{ old('notes', $s->notes ?? '') }}</textarea>
                </div>
            </div>
        </section>

        <div class="form-actions">
            <a href="{{ route('shipments.index') }}" class="btn btn-line">Batal</a>
            <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        </div>
    </div>

    <aside class="form-side">
        @if($s)
            <div class="card resi-card">
                <span>Kode resi</span>
                <span class="code">{{ $s->tracking_code }}</span>
            </div>
        @endif
        <div class="card tips">
            <h3>Biar kurir tidak nyasar</h3>
            <ul>
                <li>Tulis nama jalan, gampong, dan kecamatan.</li>
                <li>Tambah patokan, misalnya dekat masjid atau warung.</li>
                <li>Pastikan nomor HP aktif dan diawali 08.</li>
            </ul>
        </div>
    </aside>
</form>
