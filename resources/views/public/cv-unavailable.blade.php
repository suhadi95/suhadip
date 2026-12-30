<x-layouts.public title="CV Publik Belum Tersedia" robots="noindex, nofollow">
    <x-public.page-header
        title="CV Publik Belum Tersedia"
        description="Berkas CV PDF publik belum diunggah atau belum diterbitkan oleh pengelola portofolio."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'CV']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <div class="rounded-xl border border-line bg-surface p-6 sm:p-8 max-w-2xl">
            <p class="text-sm leading-relaxed text-body">
                Ringkasan riwayat pendidikan, pengalaman, jabatan akademik, dan keahlian tetap dapat ditelusuri langsung melalui halaman Profil.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('profile.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">
                    Buka Halaman Profil
                </a>
                <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-4 py-2 text-sm font-semibold text-brand-950 hover:bg-surface-soft">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</x-layouts.public>
