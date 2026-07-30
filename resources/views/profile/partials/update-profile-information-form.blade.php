<section>

    <div class="card-header">

        <h2>
            <i class="bi bi-person-fill"></i>
            Informasi Profil
        </h2>

        <p>
            Perbarui nama dan alamat email akun Anda.
        </p>

    </div>

    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST" action="{{ route('profile.update') }}">

        @csrf
        @method('PATCH')

        <div class="form-group">

            <label for="name">
                Nama Lengkap
            </label>

            <input
                id="name"
                name="name"
                type="text"
                class="form-control"
                value="{{ old('name', $user->name) }}"
                required
                autofocus>

            @error('name')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        <div class="form-group">

            <label for="email">
                Email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                class="form-control"
                value="{{ old('email', $user->email) }}"
                required>

            @error('email')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

            <div class="alert-warning">

                Email belum terverifikasi.

                <button
                    type="submit"
                    form="send-verification"
                    class="btn-link">

                    Kirim Ulang Verifikasi

                </button>

            </div>

            @if(session('status') === 'verification-link-sent')

                <div class="alert-success">

                    Link verifikasi berhasil dikirim.

                </div>

            @endif

        @endif

        <div style="margin-top:25px;">

            <button class="btn-primary">

                <i class="bi bi-check-circle-fill"></i>

                Simpan Perubahan

            </button>

        </div>

        @if(session('status') === 'profile-updated')

            <div class="alert-success" style="margin-top:15px;">

                Profil berhasil diperbarui.

            </div>

        @endif

    </form>

</section>