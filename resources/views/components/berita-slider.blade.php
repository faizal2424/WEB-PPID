<!-- resources/views/components/berita-slider.blade.php -->

<div class="swiper swiper-berita">
    <div class="swiper-wrapper">
        @forelse ($beritaList as $berita)
            <div class="swiper-slide">
                <div class="box-berita-sidebar">
                    <img src="{{ $berita['featured_image'] ?? '' }}" alt="{{ $berita['title'] ?? 'Tanpa Judul' }}"
                        style="width: 150px; border-radius: 7px; max-height: 100px;"
                        onerror="this.onerror=null;this.src='{{ asset('img/no-photo.png') }}';">

                    <div style="flex: 1;">
                        <div style="font-size: 12px; color: #666;">
                            {{ !empty($berita['modified'])
                                ? \Carbon\Carbon::parse($berita['modified'])->locale('id')->translatedFormat('l, d M Y H:i')
                                : '' }}
                            @if(!empty($berita['author']))
                                | {{ $berita['author'] }}
                            @endif
                        </div>
                        <h4 style="margin-top: 5px; font-size: 16px; font-weight: bold;">
                            <a href="{{ $berita['link'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                                style="color: #003366; font-weight: bold; text-decoration: none !important;">
                                {{ $berita['title'] ?? 'Tanpa Judul' }}
                            </a>
                        </h4>
                        <p style="font-size: 14px; color: #444;">
                            {{ Str::limit(strip_tags($berita['excerpt'] ?? ''), 250) }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="swiper-slide">
                <div style="text-align: center; padding: 20px; color: #a00; font-weight: bold;">
                    🚨 Berita gagal termuat
                </div>
            </div>
        @endforelse
    </div>

    @if(count($beritaList) > 0)
        <div style="text-align: center; margin-top: 10px;">
            <a href="https://main.semarangkab.go.id" target="_blank"
                style="font-weight: bold; color: #800000; text-decoration: none">
                ( Lihat Semua )</a>
        </div>
    @endif

    <div class="swiper-pagination mt-2"></div>
</div>
