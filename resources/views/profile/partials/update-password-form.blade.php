<section>

    <div class="card-header">

        <h2>
            <i class="bi bi-shield-lock-fill"></i>
            Keamanan Akun
        </h2>

        <p>
            Gunakan password yang kuat agar akun Anda tetap aman.
        </p>

    </div>

    <form method="POST" action="{{ route('password.update') }}">

        @csrf
        @method('PUT')

        <div class="form-group">

            <label for="current_password">
                Password Saat Ini
            </label>

            <input
                id="current_password"
                name="current_password"
                type="password"
                class="form-control"
                autocomplete="current-password">

            @error('current_password', 'updatePassword')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        <div class="form-group">

            <label for="password">
                Password Baru
            </label>

            <input
                id="password"
                name="password"
                type="password"
                class="form-control"
                autocomplete="new-password">

            @error('password', 'updatePassword')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        <div class="form-group">

            <label for="password_confirmation">
                Konfirmasi Password Baru
            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                class="form-control"
                autocomplete="new-password">

            @error('password_confirmation', 'updatePassword')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        <div style="margin-top:25px;">

            <button type="submit" class="btn-primary">

                <i class="bi bi-key-fill"></i>

                Ubah Password

            </button>

        </div>

        @if(session('status') === 'password-updated')

            <div class="alert-success">

                Password berhasil diperbarui.

            </div>

        @endif

    </form>

</section>