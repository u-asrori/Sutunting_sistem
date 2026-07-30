<section>

    <div class="card-header">

        <h2 style="color:#dc3545;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Zona Berbahaya
        </h2>

        <p>
            Menghapus akun akan menghilangkan seluruh data akun secara permanen.
            Tindakan ini tidak dapat dibatalkan.
        </p>

    </div>

    <button
        type="button"
        class="btn-danger"
        x-data
        x-on:click.prevent="$dispatch('open-modal','confirm-user-deletion')">

        <i class="bi bi-trash-fill"></i>
        Hapus Akun

    </button>


    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable>

        <form method="POST" action="{{ route('profile.destroy') }}" class="delete-form">

            @csrf
            @method('DELETE')

            <h2>

                <i class="bi bi-exclamation-circle-fill"></i>

                Konfirmasi Hapus Akun

            </h2>

            <p>

                Semua data akun akan dihapus permanen.

                Masukkan password untuk melanjutkan.

            </p>

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password">

                @error('password','userDeletion')

                    <small class="text-danger">

                        {{ $message }}

                    </small>

                @enderror

            </div>

            <div class="delete-actions">

                <button
                    type="button"
                    class="btn-secondary"
                    x-on:click="$dispatch('close')">

                    Batal

                </button>

                <button
                    type="submit"
                    class="btn-danger">

                    <i class="bi bi-trash-fill"></i>

                    Hapus Akun

                </button>

            </div>

        </form>

    </x-modal>

</section>