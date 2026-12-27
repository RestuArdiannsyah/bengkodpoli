<x-layouts.app title="Profil">
    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Profil</h2>
            <p class="mt-1 text-sm text-slate-500">Informasi akun dan pengaturan password.</p>
        </div>

        <section class="card bg-base-100 shadow-sm border border-slate-200">
            <div class="card-body">
                <h3 class="text-lg font-semibold text-slate-800">Informasi Akun</h3>

                <dl class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-slate-500">Nama</dt>
                        <dd class="font-medium text-slate-800">{{ auth()->user()->nama }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-slate-500">Email</dt>
                        <dd class="font-medium text-slate-800">{{ auth()->user()->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-slate-500">Role</dt>
                        <dd class="font-medium capitalize text-slate-800">{{ auth()->user()->role }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <section class="card bg-base-100 shadow-sm border border-slate-200">
            <div class="card-body">
                <div>
                    <h3 class="text-lg font-semibold text-slate-800">Ganti Password</h3>
                    <p class="mt-1 text-sm text-slate-500">Masukkan password lama untuk mengatur password baru.</p>
                </div>

                <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="label">
                            <span class="label-text font-medium">Password Lama</span>
                        </label>
                        <input
                            id="current_password"
                            type="password"
                            name="current_password"
                            autocomplete="current-password"
                            class="input input-bordered w-full @error('current_password') input-error @enderror"
                            required
                        >
                        @error('current_password')
                            <p class="mt-1 text-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="label">
                            <span class="label-text font-medium">Password Baru</span>
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            autocomplete="new-password"
                            minlength="6"
                            class="input input-bordered w-full @error('password') input-error @enderror"
                            required
                        >
                        @error('password')
                            <p class="mt-1 text-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="label">
                            <span class="label-text font-medium">Konfirmasi Password Baru</span>
                        </label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            autocomplete="new-password"
                            class="input input-bordered w-full @error('password_confirmation') input-error @enderror"
                            required
                        >
                        @error('password_confirmation')
                            <p class="mt-1 text-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Password
                    </button>
                </form>
            </div>
        </section>
    </div>
</x-layouts.app>
