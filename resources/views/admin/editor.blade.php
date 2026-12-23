@php
    $formRoute = match ($tab) {
        'lokasi' => $editing ? 'admin.points.update' : 'admin.points.store',
        'program' => $editing ? 'admin.campaigns.update' : 'admin.campaigns.store',
        'konten' => 'admin.content.update',
    };
@endphp
<details id="editor" class="editor" @if ($editing || $errors->any()) open @endif>
    <summary>{{ $editing ? 'Ubah data' : ($tab === 'lokasi' ? 'Tambah titik pengumpulan' : 'Tambah program') }}</summary>
    <form class="form-grid" method="POST" action="{{ route($formRoute, $editing) }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        @if ($tab === 'lokasi')
            <label>Nama lokasi
                <input name="name" maxlength="120" value="{{ old('name', $editing?->name) }}" required>
            </label>
            <label>Kota
                <input name="city" maxlength="80" value="{{ old('city', $editing?->city) }}" required>
            </label>
            <label>Alamat
                <input name="address" maxlength="255" value="{{ old('address', $editing?->address) }}" required>
            </label>
            <label>Jadwal operasional
                <input name="hours" maxlength="120" value="{{ old('hours', $editing?->hours) }}" required>
            </label>
            <fieldset class="form-wide">
                <legend>Jenis kemasan yang diterima</legend>
                @php($selectedTypes = (array) old('packaging', $editing?->packagingTypes->modelKeys() ?? []))
                @foreach ($types as $type)
                    <label class="check-row">
                        <input type="checkbox" name="packaging[]" value="{{ $type->id }}" @checked(in_array($type->id, $selectedTypes))>
                        {{ $type->name }}
                    </label>
                @endforeach
            </fieldset>
            <label class="form-wide">Ketentuan <span class="optional">(opsional)</span>
                <input name="notes" maxlength="255" value="{{ old('notes', $editing?->notes) }}">
            </label>
        @else
            <label @class(['form-wide' => $tab === 'konten'])>Judul
                <input name="title" maxlength="{{ $tab === 'konten' ? 140 : 120 }}" value="{{ old('title', $editing?->title) }}" required>
            </label>

            @if ($tab === 'program')
                <label>Jenis program
                    <input name="category" maxlength="60" value="{{ old('category', $editing?->category) }}" required>
                </label>
                <label>Tanggal mulai <span class="optional">(opsional)</span>
                    <input type="date" name="starts_on" value="{{ old('starts_on', $editing?->starts_on?->toDateString()) }}">
                </label>
                <label>Tanggal selesai <span class="optional">(opsional)</span>
                    <input type="date" name="ends_on" value="{{ old('ends_on', $editing?->ends_on?->toDateString()) }}">
                </label>
            @endif

            <label class="form-wide">Deskripsi
                <textarea name="description" rows="4" maxlength="1500" required>{{ old('description', $editing?->description) }}</textarea>
            </label>

            @if ($editing?->section === 'hero')
                <label>Foto utama
                    <select name="image">
                        <option value="kemasan-skincare.jpg" @selected(old('image', $editing->imageFile()) === 'kemasan-skincare.jpg')>Kemasan skincare</option>
                        <option value="pengumpulan.jpg" @selected(old('image', $editing->imageFile()) === 'pengumpulan.jpg')>Pengumpulan kemasan</option>
                    </select>
                </label>
                <label>Teks tombol ke titik pengumpulan
                    <input name="cta_label" maxlength="60" value="{{ old('cta_label', $editing->cta_label) }}" required>
                </label>
            @endif
        @endif

        @if ($canCreate)
            <input name="visible" type="hidden" value="0">
            <label class="check-row form-wide">
                <input name="visible" type="checkbox" value="1" @checked(old('visible', $editing?->visible ?? false))>
                Tampilkan di beranda
            </label>
        @endif
        <div class="form-wide editor-actions">
            <button class="button" type="submit">Simpan</button>
            @if ($editing)
                <a class="button button-outline" href="{{ route('admin.dashboard', ['bagian' => $tab]) }}">Batal</a>
            @endif
        </div>
    </form>
</details>
