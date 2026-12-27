@php
    $sidebarRelated = (isset($relatedNews) && $relatedNews->count() > 0)
        ? $relatedNews
        : ($latestNews ?? collect());

    if (!isset($categoryStats)) {
        $categoryStats = collect([
            [
                'label' => 'Berita Kampus',
                'count' => \App\Models\News::published()->whereNull('study_program_id')->count(),
                'url' => route('frontend.informasi.berita'),
            ],
        ])->merge(
            \App\Models\StudyProgram::orderBy('id')->get()->map(function ($sp) {
                $code = strtolower((string) ($sp->code ?: $sp->slug));
                return [
                    'label' => $sp->name,
                    'count' => \App\Models\News::published()->where('study_program_id', $sp->id)->count(),
                    'url' => in_array($code, ['hki', 'hes', 'mbs', 'ekos', 'pai'], true)
                        ? route('frontend.prodi.berita', $code)
                        : route('frontend.informasi.berita'),
                ];
            })
        );
    }
@endphp

<aside class="col-lg-4">

    {{-- KATEGORI BERITA --}}
    @if($categoryStats->count() > 0)
        <div class="am-side-card">
            <h3 class="am-side-title">Kategori Berita</h3>
            <div class="am-side-cat-list">
                @foreach($categoryStats as $cat)
                    <a href="{{ $cat['url'] }}" class="am-side-cat-item">
                        <span>{{ $cat['label'] }}</span>
                        <span class="am-side-cat-count">{{ $cat['count'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- BERITA TERKAIT --}}
    @if($sidebarRelated->count() > 0)
        <div class="am-side-card">
            <h3 class="am-side-title">Berita Terkait</h3>
            <div class="am-side-list">
                @foreach($sidebarRelated as $item)
                    @php
                        $itemUrl = isset($itemUrlResolver) && is_callable($itemUrlResolver)
                            ? $itemUrlResolver($item)
                            : $item->frontend_url;
                    @endphp
                    <a href="{{ $itemUrl }}" class="am-side-item">
                        <img src="{{ $item->display_thumbnail_url }}"
                             alt="{{ $item->title }}" loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                        <div>
                            <div class="am-side-item-title">{{ $item->title }}</div>
                            <div class="am-side-date">{{ ($item->display_date ?? $item->created_at)->translatedFormat('d M Y') }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- CTA PMB --}}
    <div class="am-cta am-pattern">
        <div class="position-relative">
            <h4>Penerimaan Mahasiswa Baru</h4>
            <p>Bergabunglah bersama IAI Darul Falah Bondowoso dan raih masa depan gemilang berlandaskan ilmu dan iman.</p>
            <a href="{{ route('frontend.akademik.pmb') }}" class="am-btn-gold w-100">
                Daftar PMB Online <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

</aside>
