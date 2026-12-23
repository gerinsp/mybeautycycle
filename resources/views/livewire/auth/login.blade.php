<div>
    <h1>Masuk ke akun.</h1>
    <p>Gunakan username dan kata sandi My Beauty Cycle.</p>
    <form class="form-stack" wire:submit="authenticate">
        <label>Username
            <input type="text" wire:model="username" autocomplete="username" maxlength="32" required>
            @error('username') <span class="field-error" role="alert">{{ $message }}</span> @enderror
        </label>
        <label>Kata sandi
            <input type="password" wire:model="password" autocomplete="current-password" maxlength="72" required>
            @error('password') <span class="field-error" role="alert">{{ $message }}</span> @enderror
        </label>
        <button type="submit" class="button" wire:loading.attr="disabled">Masuk <span aria-hidden="true">↗</span></button>
    </form>
</div>
