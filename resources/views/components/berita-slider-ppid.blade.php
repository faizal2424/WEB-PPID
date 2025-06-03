<!-- resources/views/components/berita-slider.blade.php -->

<div class="swiper swiper-berita">
    <div class="swiper-wrapper">
        @foreach ($beritaPPID as $berita)
            <div class="swiper-slide">
                <div
                    style="display: flex; gap: 16px; box-shadow: 0 0 10px #ccc; border-radius: 10px; padding: 16px; background-color: white;
    margin-bottom: 2%;">
                    <img src="{{ $berita['featured_image'] ?? '' }}" alt="{{ $berita['title'] }}"
                        style="width: 150px; border-radius: 7px;  max-height: 100px;"
                        onerror="this.onerror=null;this.src='{{ asset('img/no-photo.png') }}';">

                    <div style="flex: 1;">
                        <div style="font-size: 12px; color: #666;">
                            {{ \Carbon\Carbon::parse($berita['modified'])->locale('id')->translatedFormat('l, d M Y H:i') }}
                            {{-- | --}}
                            {{-- {{ $berita['author'] }} --}}
                        </div>
                        <h4 style="margin-top: 5px; font-size: 16px; font-weight: bold;">
                            <a href="{{ route('berita.show', $berita['slug']) }}"
                                style="color: #003366; font-weight: bold; text-decoration: none !important;">
                                {{ $berita['title'] }}
                            </a>
                        </h4>
                        <p style="font-size: 14px; color: #444;">
                            {{ Str::limit(strip_tags($berita['excerpt']), 250) }}
                        </p>

                    </div>
                </div>
            </div>
        @endforeach
        <div style="text-align: center; margin-top: 10px;">
            <a href="https://kominfo.go.id" target="_blank" style="font-weight: bold; color: #800000; text-decoration: none;">
                ( Lihat Semua )
            </a>
        </div>
    </div>

    <div class="swiper-pagination mt-2"></div>
</div>
