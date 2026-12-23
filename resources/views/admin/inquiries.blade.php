<div class="admin-list">
    @forelse ($items as $item)
        <article class="inquiry">
            <header class="inquiry-header">
                <div>
                    <h2>{{ $item->subject }}</h2>
                    <p>{{ $item->name }}@if ($tab === 'mitra') · {{ $item->organization }}@endif</p>
                </div>
                <span class="status-pill">{{ $statuses[$item->status] }}</span>
            </header>
            <dl>
                <div><dt>Email</dt><dd><a href="mailto:{{ $item->email }}">{{ $item->email }}</a></dd></div>
                <div><dt>Dikirim</dt><dd>{{ $item->created_at->timezone('Asia/Jakarta')->translatedFormat('j F Y, H:i') }} WIB</dd></div>
                @if ($item->phone)
                    <div><dt>Telepon</dt><dd>{{ $item->phone }}</dd></div>
                @endif
                @if ($tab === 'mitra')
                    <div><dt>Jenis mitra</dt><dd>{{ $item->partnerType->name }}</dd></div>
                    @if ($item->campaign)
                        <div><dt>Program</dt><dd>{{ $item->campaign->title }}</dd></div>
                    @endif
                    @if ($item->proposed_location)
                        <div><dt>Lokasi usulan</dt><dd>{{ $item->proposed_location }}</dd></div>
                    @endif
                @endif
            </dl>
            <p class="inquiry-message">{{ $item->message }}</p>
            <form class="form-grid" method="POST" action="{{ route($tab === 'mitra' ? 'admin.partnerships.update' : 'admin.contacts.update', $item) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="entry_id" value="{{ $item->id }}">
                @if ($tab === 'mitra')
                    <label class="form-wide">Catatan admin
                        <textarea name="admin_notes" maxlength="1500" rows="2">{{ old('entry_id') == $item->id ? old('admin_notes') : $item->admin_notes }}</textarea>
                    </label>
                @endif
                <label>Status
                    <select name="status">
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected((old('entry_id') == $item->id ? old('status') : $item->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="save-status"><button class="button button-small" type="submit">Simpan status</button></div>
            </form>
        </article>
    @empty
        <p class="empty">Belum ada {{ $tab === 'mitra' ? 'pengajuan kemitraan' : 'pesan kontak' }}.</p>
    @endforelse
</div>
