<x-admin-layout title="Masuk admin">
    <div class="grid items-start gap-10 lg:grid-cols-2 lg:gap-20">
        <section class="pt-4 lg:pt-12" aria-labelledby="login-intro">
            <p class="mb-4 text-sm font-semibold uppercase tracking-[0.16em] text-leaf-700">Data yang bisa dipercaya</p>
            <h1 id="login-intro" class="max-w-lg font-display text-4xl leading-tight sm:text-5xl">Tempat yang tepat dimulai dari data yang baik.</h1>
            <p class="mt-6 max-w-lg leading-7 text-text-secondary">Kelola informasi kedai, periksa hasil survei, dan bantu pengunjung menemukan tempat ngopi yang sesuai kebutuhannya.</p>
            <p class="mt-8 max-w-lg border-l-2 border-terracotta-600 pl-5 text-sm leading-6 text-text-secondary">Akses pengelola hanya tersedia untuk akun admin aktif. Pengunjung dapat menggunakan website tanpa akun.</p>
        </section>
        <section class="rounded-[20px] border border-border bg-cream-100 p-6 sm:p-8" aria-labelledby="login-heading">
            <h2 id="login-heading" class="font-display text-3xl">Masuk admin</h2>
            <p class="mt-2 text-sm leading-6 text-text-secondary">Gunakan email dan kata sandi akun pengelola.</p>
            @if (session('status'))
                <p role="status" class="mt-6 rounded-lg bg-success-surface p-4 text-sm text-success">{{ session('status') }}</p>
            @endif
            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-7 space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold">Alamat email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" maxlength="255" autocapitalize="none" spellcheck="false"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                    @error('email')<p id="email-error" role="alert" class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" maxlength="1024"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                    @error('password')<p id="password-error" role="alert" class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="min-h-12 w-full rounded-xl bg-coffee-900 px-5 py-3 font-semibold text-cream-50 hover:bg-coffee-700">Masuk ke panel</button>
            </form>
        </section>
    </div>
</x-admin-layout>
