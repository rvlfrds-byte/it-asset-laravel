<form method="POST" action="{{ $asset->exists ? route('assets.update', $asset) : route('assets.store') }}">
    @csrf
    @if($asset->exists) @method('PUT') @endif
    <section class="panel form-panel"><div class="panel-head"><div><h2>Informasi Utama</h2><p>Field bertanda * wajib diisi</p></div></div>
        <div class="form-grid">
            <div class="field"><label for="asset_code">Kode Aset *</label><input id="asset_code" name="asset_code" value="{{ old('asset_code', $asset->asset_code) }}" placeholder="AST-014" maxlength="50" required></div>
            <div class="field"><label for="name">Nama Aset *</label><input id="name" name="name" value="{{ old('name', $asset->name) }}" placeholder="Dell PowerEdge R760" maxlength="180" required></div>
            <div class="field"><label for="type">Tipe Aset *</label><select id="type" name="type" required>@foreach(\App\Models\Asset::TYPES as $value => $label)<option value="{{ $value }}" @selected(old('type', $asset->type ?? 'hardware') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="field"><label for="category">Kategori</label><input id="category" name="category" value="{{ old('category', $asset->category) }}" placeholder="Server, Laptop, Firewall, SaaS"></div>
            <div class="field"><label for="brand">Brand / Vendor Produk</label><input id="brand" name="brand" value="{{ old('brand', $asset->brand) }}" placeholder="Dell, Fortinet, Microsoft"></div>
            <div class="field"><label for="model">Model</label><input id="model" name="model" value="{{ old('model', $asset->model) }}" placeholder="R760, FG-80F"></div>
            <div class="field"><label for="serial_number">Serial Number / License Key (referensi)</label><input id="serial_number" name="serial_number" value="{{ old('serial_number', $asset->serial_number) }}" placeholder="Nomor referensi aset (jangan masukkan secret)"></div>
            <div class="field"><label for="vendor">Supplier / Penjual</label><input id="vendor" name="vendor" value="{{ old('vendor', $asset->vendor) }}" placeholder="PT Vendor"></div>
            <div class="field"><label for="status">Status *</label><select id="status" name="status" required>@foreach(\App\Models\Asset::STATUSES as $value => $label)<option value="{{ $value }}" @selected(old('status', $asset->status ?? 'in_use') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="field"><label for="purchase_date">Tanggal Pembelian</label><input id="purchase_date" type="date" name="purchase_date" value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}"></div>
            <div class="field"><label for="purchase_cost">Harga Pembelian (IDR)</label><input id="purchase_cost" type="number" name="purchase_cost" min="0" step="0.01" value="{{ old('purchase_cost', $asset->purchase_cost) }}"></div>
        </div>
    </section>
    <section class="panel form-panel"><div class="panel-head"><div><h2>Penempatan & Penanggung Jawab</h2><p>Lokasi fisik atau pengguna aset</p></div></div>
        <div class="form-grid">
            <div class="field"><label for="location">Lokasi</label><input id="location" name="location" value="{{ old('location', $asset->location) }}" placeholder="Data Center / HO Lantai 3"></div>
            <div class="field"><label for="department">Departemen</label><input id="department" name="department" value="{{ old('department', $asset->department) }}" placeholder="Infrastructure"></div>
            <div class="field"><label for="assigned_to">PIC / Assigned To</label><input id="assigned_to" name="assigned_to" value="{{ old('assigned_to', $asset->assigned_to) }}" placeholder="Nama pengguna / tim"></div>
        </div>
    </section>
    <section class="panel form-panel"><div class="panel-head"><div><h2>Warranty & Subscription</h2><p>Isi salah satu atau keduanya. Tanggal berakhir digunakan untuk pengingat dashboard.</p></div></div>
        <div class="form-grid">
            <div class="field"><label for="warranty_start">Warranty Mulai</label><input type="date" id="warranty_start" name="warranty_start" value="{{ old('warranty_start', $asset->warranty_start?->format('Y-m-d')) }}"></div>
            <div class="field"><label for="warranty_end">Warranty Berakhir</label><input type="date" id="warranty_end" name="warranty_end" value="{{ old('warranty_end', $asset->warranty_end?->format('Y-m-d')) }}"></div>
            <div class="field"><label for="subscription_start">Subscription Mulai</label><input type="date" id="subscription_start" name="subscription_start" value="{{ old('subscription_start', $asset->subscription_start?->format('Y-m-d')) }}"></div>
            <div class="field"><label for="subscription_end">Subscription Berakhir</label><input type="date" id="subscription_end" name="subscription_end" value="{{ old('subscription_end', $asset->subscription_end?->format('Y-m-d')) }}"></div>
            <div class="field"><label for="subscription_cost">Biaya Subscription (IDR)</label><input type="number" id="subscription_cost" name="subscription_cost" min="0" step="0.01" value="{{ old('subscription_cost', $asset->subscription_cost) }}"></div>
            <div class="field form-wide"><label for="notes">Catatan</label><textarea id="notes" name="notes" rows="4" placeholder="Informasi tambahan, nomor kontrak, proses renewal...">{{ old('notes', $asset->notes) }}</textarea></div>
        </div>
    </section>
    <div class="form-actions"><a class="btn btn-secondary" href="{{ route('assets.index') }}">Batal</a><button class="btn btn-primary" type="submit">{{ $asset->exists ? 'Simpan Perubahan' : 'Simpan Aset' }}</button></div>
</form>
