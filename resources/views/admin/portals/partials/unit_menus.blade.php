@php
    $unitMenus = [];
    $docScope = $portal === 'lpm' ? 'unit:lpm' : 'unit:lp2m';

    if ($portal === 'lpm') {
        $unitMenus = [
            [
                'group' => 'Profil LPM',
                'icon' => 'account_balance',
                'items' => [
                    ['label' => 'Sejarah LPM', 'url' => route('frontend.lpm.profil', 'sejarah'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Visi & Misi', 'url' => route('frontend.lpm.profil', 'visi-misi'), 'admin' => '#section-visi-misi', 'action' => 'Edit di Bawah'],
                    ['label' => 'Struktur Organisasi', 'url' => route('frontend.lpm.profil', 'struktur-organisasi'), 'admin' => route('admin.structure.index'), 'action' => 'Kelola'],
                    ['label' => 'Sumber Daya Manusia', 'url' => route('frontend.lpm.profil', 'sdm'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Tugas Pokok & Fungsi', 'url' => route('frontend.lpm.profil', 'tupoksi'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'RKAT LPM', 'url' => route('frontend.lpm.profil', 'rkat'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                ],
            ],
            [
                'group' => 'Bidang Pengawasan',
                'icon' => 'fact_check',
                'items' => [
                    ['label' => 'Pedoman Institut', 'url' => route('frontend.lpm.pengawasan', 'pedoman'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Kalender Akademik', 'url' => route('frontend.lpm.pengawasan', 'kalender'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Kontrak Kinerja', 'url' => route('frontend.lpm.pengawasan', 'kontrak-kinerja'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Monev Kinerja', 'url' => route('frontend.lpm.pengawasan', 'monev-kinerja'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Laporan Audit Kinerja', 'url' => route('frontend.lpm.pengawasan', 'audit-kinerja'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'RTM (Rapat Tinjauan Tahunan)', 'url' => route('frontend.lpm.pengawasan', 'rtm'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'RTL (Rapat Tinjauan Manajemen)', 'url' => route('frontend.lpm.pengawasan', 'rtl'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                ],
            ],
            [
                'group' => 'Bidang Penjaminan',
                'icon' => 'verified',
                'items' => [
                    ['label' => 'Kebijakan Mutu', 'url' => route('frontend.lpm.penjaminan', 'kebijakan-mutu'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Sistem Penjaminan Mutu Internal (SPMI)', 'url' => route('frontend.lpm.penjaminan', 'spmi'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Audit Mutu Internal (AMI)', 'url' => route('frontend.lpm.penjaminan', 'ami'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Peraturan Akreditasi', 'url' => route('frontend.lpm.penjaminan', 'peraturan-akreditasi'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Data Akreditasi', 'url' => route('frontend.lpm.penjaminan', 'data-akreditasi'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Laporan Kepuasan', 'url' => route('frontend.lpm.penjaminan', 'laporan-kepuasan'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Monev GJM & GKM', 'url' => route('frontend.lpm.penjaminan', 'monev-gjm-gkm'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Kalender Mutu', 'url' => route('frontend.lpm.penjaminan', 'kalender-mutu'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                ],
            ],
            [
                'group' => 'Informasi & Kontak',
                'icon' => 'campaign',
                'items' => [
                    ['label' => 'Pengumuman LPM', 'url' => route('frontend.lpm.pengumuman'), 'admin' => route('admin.announcements.index'), 'action' => 'Kelola'],
                    ['label' => 'Berita LPM', 'url' => route('frontend.lpm.berita'), 'admin' => route('admin.news.index'), 'action' => 'Kelola'],
                    ['label' => 'Kontak LPM', 'url' => route('frontend.lpm.kontak'), 'admin' => '#section-kontak', 'action' => 'Edit di Bawah'],
                ],
            ],
        ];
    } elseif ($portal === 'lp2m') {
        $unitMenus = [
            [
                'group' => 'Profil LP2M',
                'icon' => 'account_balance',
                'items' => [
                    ['label' => 'Sejarah LP2M', 'url' => route('frontend.lp2m.profil', 'sejarah'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Visi, Misi, dan Tujuan', 'url' => route('frontend.lp2m.profil', 'visi-misi'), 'admin' => '#section-visi-misi', 'action' => 'Edit di Bawah'],
                    ['label' => 'Tugas Pokok dan Fungsi', 'url' => route('frontend.lp2m.profil', 'tupoksi'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Dokumen Resmi', 'url' => route('frontend.lp2m.profil', 'dokumen-resmi'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Struktur Organisasi', 'url' => route('frontend.lp2m.profil', 'struktur-organisasi'), 'admin' => route('admin.structure.index'), 'action' => 'Kelola'],
                ],
            ],
            [
                'group' => 'Riset & Publikasi',
                'icon' => 'biotech',
                'items' => [
                    ['label' => 'Jurnal (Profil / Rekap / JRCE / E-Journal)', 'url' => route('frontend.lp2m.riset', 'jurnal'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Penelitian (Litapdimas)', 'url' => route('frontend.lp2m.riset', 'penelitian'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Pengabdian Litapdimas', 'url' => route('frontend.lp2m.riset', 'pengabdian'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'HKI (Hak Cipta & Rekap)', 'url' => route('frontend.lp2m.riset', 'hki'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Rekapitulasi Penelitian', 'url' => route('frontend.lp2m.riset', 'rekap-penelitian'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Rekapitulasi Pengabdian', 'url' => route('frontend.lp2m.riset', 'rekap-pengabdian'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Relevansi Penelitian & PKM dengan SDGs', 'url' => route('frontend.lp2m.riset', 'sdgs'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                ],
            ],
            [
                'group' => 'Pusat & Studi',
                'icon' => 'hub',
                'items' => [
                    ['label' => 'Pusat Penelitian', 'url' => route('frontend.lp2m.pusat', 'penelitian'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Pusat Pengabdian Masyarakat', 'url' => route('frontend.lp2m.pusat', 'pengabdian'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Pusat Publikasi Ilmiah', 'url' => route('frontend.lp2m.pusat', 'publikasi'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Pusat Studi Gender dan Anak (PSGA)', 'url' => route('frontend.lp2m.pusat', 'psga'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                ],
            ],
            [
                'group' => 'Layanan, Survei & Kontak',
                'icon' => 'support_agent',
                'items' => [
                    ['label' => 'SOP', 'url' => route('frontend.lp2m.layanan', 'sop'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Motto dan Maklumat Pelayanan', 'url' => route('frontend.lp2m.layanan', 'motto-maklumat'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Panduan dan Pedoman', 'url' => route('frontend.lp2m.layanan', 'panduan-pedoman'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Layanan Pembuatan Surat Online', 'url' => route('frontend.lp2m.layanan', 'surat-online'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Dokumen Kerjasama Kumpulan SK', 'url' => route('frontend.lp2m.layanan', 'dokumen-kerjasama'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Indeks Kepuasan Pelanggan', 'url' => route('frontend.lp2m.survei', 'indeks-kepuasan'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Survei Penelitian & PKM Kolaborasi', 'url' => route('frontend.lp2m.survei', 'kolaborasi'), 'admin' => route('admin.document.index', ['scope' => $docScope]), 'action' => 'Dokumen'],
                    ['label' => 'Kontak LP2M', 'url' => route('frontend.lp2m.kontak'), 'admin' => '#section-kontak', 'action' => 'Edit di Bawah'],
                ],
            ],
        ];
    }
@endphp

@if(!empty($unitMenus))
<div class="form-section-card mb-4">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: {{ $config['color'] }}; color: #fff;">
            <i class="material-symbols-rounded text-sm">menu_book</i>
        </div>
        <div>
            <h5 class="form-section-title">Daftar Menu &amp; Sub-Menu Website {{ strtoupper($portal) }}</h5>
            <p class="form-section-desc">Pintasan pengelolaan seluruh menu yang tampil di website publik {{ $config['name'] }}. Dokumen tiap sub-menu dapat dikelola di menu <strong>Dokumen</strong> dengan target <strong>{{ strtoupper($portal) }}</strong>.</p>
        </div>
    </div>

    <div class="row g-3">
        @foreach($unitMenus as $group)
            <div class="col-md-6">
                <div class="border rounded-3 bg-white h-100 overflow-hidden">
                    <div class="px-3 py-2 border-bottom d-flex align-items-center gap-2" style="background: rgba(15, 23, 42, 0.03);">
                        <i class="material-symbols-rounded text-sm" style="color: {{ $config['color'] }};">{{ $group['icon'] }}</i>
                        <span class="text-xs font-weight-bold text-dark text-uppercase">{{ $group['group'] }}</span>
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach($group['items'] as $item)
                            <li class="list-group-item d-flex align-items-center justify-content-between gap-2 py-2 px-3">
                                <span class="text-xs text-dark fw-semibold">{{ $item['label'] }}</span>
                                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                    <a href="{{ $item['admin'] }}"
                                       class="btn btn-sm py-1 px-2 mb-0 text-white"
                                       style="background: {{ $config['color'] }}; font-size: 0.7rem;">
                                        {{ $item['action'] }}
                                    </a>
                                    <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-sm btn-outline-secondary py-1 px-2 mb-0"
                                       style="font-size: 0.7rem;"
                                       title="Lihat halaman publik">
                                        <i class="material-symbols-rounded align-middle" style="font-size: 13px;">open_in_new</i>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
