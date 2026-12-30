<x-filament-widgets::widget>
    <x-filament::section
        heading="Status Fondasi CMS"
        description="Ringkasan konfigurasi keamanan dan kesiapan panel administrasi."
    >
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-lg border border-gray-200 p-4 dark:border-white/10">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                    Pendaftaran Publik
                </p>
                <div class="mt-2">
                    <x-filament::badge color="success">
                        Dinonaktifkan
                    </x-filament::badge>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 p-4 dark:border-white/10">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                    Otorisasi Panel
                </p>
                <div class="mt-2">
                    <x-filament::badge color="primary">
                        Khusus Administrator
                    </x-filament::badge>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 p-4 dark:border-white/10">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                    Modul Konten
                </p>
                <div class="mt-2">
                    <x-filament::badge color="gray">
                        Menunggu Phase 2
                    </x-filament::badge>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
