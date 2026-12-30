<x-filament-widgets::widget>
    <x-filament::section
        heading="Status Operasional CMS"
        description="Status modul konten, keamanan panel, dan kesiapan tampilan publik."
    >
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem;">
            <div style="border: 1px solid rgba(148, 163, 184, 0.25); border-radius: 0.75rem; padding: 1rem;">
                <p style="font-size: 0.75rem; font-weight: 500; opacity: 0.75; margin: 0;">
                    Akses &amp; Pendaftaran Panel
                </p>
                <div style="margin-top: 0.5rem;">
                    <x-filament::badge color="success">
                        Privat (Khusus Administrator)
                    </x-filament::badge>
                </div>
            </div>

            <div style="border: 1px solid rgba(148, 163, 184, 0.25); border-radius: 0.75rem; padding: 1rem;">
                <p style="font-size: 0.75rem; font-weight: 500; opacity: 0.75; margin: 0;">
                    Modul Manajemen Konten
                </p>
                <div style="margin-top: 0.5rem;">
                    <x-filament::badge color="primary">
                        {{ $resourceCount }} Resource Aktif
                    </x-filament::badge>
                </div>
            </div>

            <div style="border: 1px solid rgba(148, 163, 184, 0.25); border-radius: 0.75rem; padding: 1rem;">
                <p style="font-size: 0.75rem; font-weight: 500; opacity: 0.75; margin: 0;">
                    Profil Akademik Utama
                </p>
                <div style="margin-top: 0.5rem;">
                    @if ($hasPublishedPrimaryProfile)
                        <x-filament::badge color="success">
                            Terbit &amp; Aktif di Publik
                        </x-filament::badge>
                    @elseif ($hasAnyProfile)
                        <x-filament::badge color="warning">
                            Belum Terbit / Belum Utama
                        </x-filament::badge>
                    @else
                        <x-filament::badge color="warning">
                            Belum Diisi
                        </x-filament::badge>
                    @endif
                </div>
            </div>

            <div style="border: 1px solid rgba(148, 163, 184, 0.25); border-radius: 0.75rem; padding: 1rem;">
                <p style="font-size: 0.75rem; font-weight: 500; opacity: 0.75; margin: 0;">
                    Pengaturan &amp; Media Publik
                </p>
                <div style="margin-top: 0.5rem;">
                    @if ($hasSiteSettings && $storageLinked)
                        <x-filament::badge color="success">
                            Pengaturan &amp; Storage Siap
                        </x-filament::badge>
                    @elseif (! $storageLinked)
                        <x-filament::badge color="warning">
                            Storage Link Belum Aktif
                        </x-filament::badge>
                    @else
                        <x-filament::badge color="warning">
                            Pengaturan Situs Belum Diisi
                        </x-filament::badge>
                    @endif
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
