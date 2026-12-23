<div>
    <h1>Buat akun.</h1>
    <p>Gunakan akun pengunjung untuk mengisi nama dan email secara otomatis saat mengirim pesan atau pengajuan.</p>
    <form class="form-stack" wire:submit="register">
        <label>Nama
            <input type="text" wire:model="name" autocomplete="name" maxlength="100" required>
            @error('name') <span class="field-error" role="alert">{{ $message }}</span> @enderror
        </label>
        <label>Username
            <input type="text" wire:model="username" autocomplete="username" minlength="3" maxlength="32" required>
            @error('username') <span class="field-error" role="alert">{{ $message }}</span> @enderror
        </label>
        <label>Email
            <input type="email" wire:model="email" autocomplete="email" maxlength="255" required>
            @error('email') <span class="field-error" role="alert">{{ $message }}</span> @enderror
        </label>
        <label>Kata sandi
            <input type="password" wire:model="password" autocomplete="new-password" minlength="8" maxlength="72" required>
            @error('password') <span class="field-error" role="alert">{{ $message }}</span> @enderror
        </label>
        <label>Ulangi kata sandi
            <input type="password" wire:model="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" required>
        </label>
        <button type="submit" class="button" wire:loading.attr="disabled">Buat akun <span aria-hidden="true">↗</span></button>
    </form>
</div>
