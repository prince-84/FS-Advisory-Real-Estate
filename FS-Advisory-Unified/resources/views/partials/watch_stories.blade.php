@php
    $watchData = is_array($watchBlock ?? null) ? $watchBlock : [];
    $showWatch = !isset($watchBlockModel) || !$watchBlockModel || $watchBlockModel->is_visible !== false;
    $rawItems = is_array($watchData['items'] ?? null) ? $watchData['items'] : [];
    $stories = array_values(array_filter($rawItems, function ($it) {
        return is_array($it) && (
            trim((string) ($it['title'] ?? '')) !== ''
            || trim((string) ($it['image'] ?? '')) !== ''
            || trim((string) ($it['video_url'] ?? '')) !== ''
        );
    }));
    $watchHeading = trim((string) ($watchData['heading'] ?? 'Watch')) ?: 'Watch';
    $watchSubtitle = trim((string) ($watchData['subtitle'] ?? '60-second answers from our team'));
    $watchLinkLabel = trim((string) ($watchData['buttonText'] ?? 'All videos'));
    $watchLinkUrl = trim((string) ($watchData['buttonUrl'] ?? ''));
    $uid = 'watch_' . uniqid();
@endphp

@if($showWatch && count($stories) > 0)
<section class="w-full bg-[#F9F7F2] py-8 sm:py-10 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <!-- Header Row -->
        <div class="flex items-center justify-between gap-4 mb-6">
            <div class="flex flex-wrap items-center gap-2 text-sm sm:text-base font-inter">
                <span class="w-2 h-2 rounded-full bg-[#BFA16A] inline-block"></span>
                <span class="font-semibold text-[#1C1B1A]">{{ $watchHeading }}</span>
                @if($watchSubtitle !== '')
                    <span class="text-[#858585]">&bull; {{ $watchSubtitle }}</span>
                @endif
            </div>
            @if($watchLinkLabel !== '' && $watchLinkUrl !== '')
                <a href="{{ $watchLinkUrl }}" target="_blank" rel="noopener noreferrer"
                    class="font-inter text-xs sm:text-sm font-medium text-[#9E7B3B] hover:text-[#1C1B1A] transition-colors shrink-0">
                    {{ $watchLinkLabel }}
                </a>
            @endif
        </div>

        <!-- Horizontal Scrollable Circular Stories -->
        <div class="flex items-start gap-5 sm:gap-7 overflow-x-auto pb-2 scrollbar-none">
            @foreach($stories as $sIdx => $st)
                @php
                    $thumb = trim((string) ($st['image'] ?? ''));
                    $thumbSrc = $thumb !== '' ? (str_starts_with($thumb, 'http') ? $thumb : asset(ltrim($thumb, '/'))) : asset('home_hero.png');
                    $stTitle = trim((string) ($st['title'] ?? ''));
                @endphp
                <button type="button"
                    onclick="window['{{ $uid }}_open']({{ $sIdx }})"
                    class="group flex flex-col items-center text-center w-[96px] sm:w-[112px] shrink-0 cursor-pointer focus:outline-none">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-full p-[3px] bg-gradient-to-tr from-[#BFA16A] via-[#D8BE91] to-[#BFA16A] transition-transform duration-200 group-hover:scale-105">
                        <div class="w-full h-full rounded-full overflow-hidden bg-white p-[2px]">
                            <img src="{{ $thumbSrc }}" alt="{{ $stTitle ?: 'FS Advisory Instagram Story' }}"
                                class="w-full h-full rounded-full object-cover object-center" width="96" height="96" loading="lazy">
                        </div>
                        <span class="absolute -bottom-0.5 -right-0.5 w-6 h-6 rounded-full bg-[#1C1B1A] border-2 border-white flex items-center justify-center text-white shadow-sm">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </span>
                    </div>
                    @if($stTitle !== '')
                        <span class="mt-2.5 font-inter text-xs font-medium text-[#1C1B1A] group-hover:text-[#9E7B3B] leading-snug line-clamp-3">
                            {{ $stTitle }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>
</section>

<!-- Story Lightbox Modal -->
<div id="{{ $uid }}_modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/85 backdrop-blur-xs p-4">
    <button type="button" onclick="window['{{ $uid }}_close']()" aria-label="Close"
        class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-xl cursor-pointer">
        &times;
    </button>

    <div class="w-full max-w-md flex flex-col items-center">
        <!-- Top Progress Bars -->
        <div id="{{ $uid }}_bars" class="w-full flex items-center gap-1.5 mb-3 px-2">
            @foreach($stories as $sIdx => $st)
                <div class="h-1 flex-1 rounded-full bg-white/25 overflow-hidden">
                    <div data-bar="{{ $sIdx }}" class="h-full w-0 bg-[#C5A47E] transition-all duration-300"></div>
                </div>
            @endforeach
        </div>

        <!-- Story Frame + Prev/Next -->
        <div class="relative w-full flex items-center justify-center">
            <button type="button" onclick="window['{{ $uid }}_step'](-1)" aria-label="Previous"
                class="hidden sm:flex absolute -left-14 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white items-center justify-center cursor-pointer">
                &lsaquo;
            </button>

            <div id="{{ $uid }}_frame" class="w-full max-w-[330px] sm:max-w-[340px] h-[460px] sm:h-[475px] max-h-[68vh] bg-[#141312] rounded-[16px] overflow-hidden border border-white/15 shadow-2xl pb-9 flex flex-col relative">
                <video id="{{ $uid }}_video" class="w-full flex-1 min-h-0 object-contain bg-black hidden" controls autoplay playsinline></video>
                <div id="{{ $uid }}_iframe_wrap" class="w-full flex-1 min-h-0 hidden relative overflow-hidden bg-black">
                    <iframe id="{{ $uid }}_iframe" scrolling="no" class="w-full h-full border-0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                </div>
                <img id="{{ $uid }}_img" src="" alt="Story preview" class="w-full flex-1 min-h-0 object-contain bg-black hidden">
                <button type="button" id="{{ $uid }}_play_overlay" aria-label="Play video"
                    class="hidden absolute inset-0 m-auto w-16 h-16 rounded-full bg-black/65 hover:bg-[#BFA16A] text-white flex items-center justify-center shadow-lg transition cursor-pointer">
                    <svg class="w-7 h-7 ml-1 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                </button>
                <button type="button" onclick="window['{{ $uid }}_step'](-1)" class="sm:hidden absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/50 text-white flex items-center justify-center">&lsaquo;</button>
                <button type="button" onclick="window['{{ $uid }}_step'](1)" class="sm:hidden absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/50 text-white flex items-center justify-center">&rsaquo;</button>
            </div>

            <button type="button" onclick="window['{{ $uid }}_step'](1)" aria-label="Next"
                class="hidden sm:flex absolute -right-14 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white items-center justify-center cursor-pointer">
                &rsaquo;
            </button>
        </div>

        <!-- Caption & Action Buttons -->
        <p id="{{ $uid }}_title" class="mt-4 text-center font-inter text-sm sm:text-base font-medium text-white px-2"></p>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
            <a id="{{ $uid }}_wa" href="#" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white font-inter text-xs font-semibold shadow-sm transition">
                <span>Ask on WhatsApp</span>
            </a>
            <a id="{{ $uid }}_ig" href="#" target="_blank" rel="noopener noreferrer"
                class="hidden inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white font-inter text-xs font-semibold transition">
                <span>Instagram</span>
            </a>
        </div>
    </div>
</div>

@php
    $storiesJson = array_map(function ($st) {
        $thumb = trim((string) ($st['image'] ?? ''));
        $vid = trim((string) ($st['video_url'] ?? ''));
        return [
            'title' => trim((string) ($st['title'] ?? '')),
            'image' => $thumb !== '' ? (str_starts_with($thumb, 'http') ? $thumb : asset(ltrim($thumb, '/'))) : asset('home_hero.png'),
            'video' => $vid !== '' ? (str_starts_with($vid, 'http') ? $vid : asset(ltrim($vid, '/'))) : '',
            'ig' => trim((string) ($st['instagram_url'] ?? '')),
        ];
    }, $stories);
@endphp
<script>
(function () {
    const stories = @json($storiesJson);

    const uid = @json($uid);
    const modal = document.getElementById(`${uid}_modal`);
    const frameEl = document.getElementById(`${uid}_frame`);
    const videoEl = document.getElementById(`${uid}_video`);
    const iframeEl = document.getElementById(`${uid}_iframe`);
    const imgEl = document.getElementById(`${uid}_img`);
    const playOverlay = document.getElementById(`${uid}_play_overlay`);
    const titleEl = document.getElementById(`${uid}_title`);
    const waEl = document.getElementById(`${uid}_wa`);
    const igEl = document.getElementById(`${uid}_ig`);
    let currentIdx = 0;

    videoEl.addEventListener('play', () => playOverlay.classList.add('hidden'));
    videoEl.addEventListener('pause', () => {
        if (!videoEl.classList.contains('hidden')) playOverlay.classList.remove('hidden');
    });

    function getYoutubeEmbed(url) {
        const m = String(url || '').match(/(?:youtube\.com\/shorts\/|youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
        return m ? `https://www.youtube.com/embed/${m[1]}?autoplay=1&rel=0` : '';
    }

    function getInstagramEmbed(url) {
        const m = String(url || '').match(/instagram\.com\/(?:reel|p|tv)\/([A-Za-z0-9_-]+)/i);
        return m ? `https://www.instagram.com/p/${m[1]}/embed/` : '';
    }

    function renderStory(idx) {
        currentIdx = (idx + stories.length) % stories.length;
        const s = stories[currentIdx];

        document.querySelectorAll(`#${uid}_bars [data-bar]`).forEach((b, i) => {
            b.style.width = i <= currentIdx ? '100%' : '0%';
        });

        titleEl.textContent = s.title || '';
        const msg = `Hello FS Advisory, I watched your story "${s.title || 'Dubai Property Update'}" on ${window.location.href} and would like to ask a question.`;
        waEl.href = `https://wa.me/971524474422?text=${encodeURIComponent(msg)}`;

        if (s.ig) {
            igEl.href = s.ig;
            igEl.classList.remove('hidden');
        } else {
            igEl.classList.add('hidden');
        }

        playOverlay.classList.add('hidden');
        playOverlay.onclick = null;

        const yt = getYoutubeEmbed(s.video || s.ig);
        const igEmbed = !yt && !s.video ? getInstagramEmbed(s.ig) : '';
        const iframeWrap = document.getElementById(`${uid}_iframe_wrap`);

        if (yt) {
            videoEl.pause();
            videoEl.removeAttribute('src');
            videoEl.classList.add('hidden');
            imgEl.classList.add('hidden');
            iframeWrap.className = 'w-full flex-1 min-h-0 relative overflow-hidden bg-black';
            iframeEl.style.top = '0';
            iframeEl.style.height = '100%';
            iframeEl.style.transform = '';
            iframeEl.style.transformOrigin = '';
            iframeEl.className = 'w-full h-full border-0';
            iframeEl.src = yt;
        } else if (s.video) {
            iframeEl.src = '';
            iframeWrap.className = 'w-full flex-1 min-h-0 hidden relative overflow-hidden bg-black';
            imgEl.classList.add('hidden');
            videoEl.src = s.video;
            videoEl.classList.remove('hidden');
            videoEl.play().catch(() => {
                videoEl.muted = true;
                videoEl.play().catch(() => {
                    playOverlay.classList.remove('hidden');
                });
            });
            playOverlay.onclick = () => { videoEl.play(); };
        } else if (igEmbed) {
            videoEl.pause();
            videoEl.removeAttribute('src');
            videoEl.classList.add('hidden');
            imgEl.classList.add('hidden');
            iframeWrap.className = 'w-full flex-1 min-h-0 relative overflow-hidden bg-black';
            iframeEl.className = 'absolute left-0 w-full border-0';
            iframeEl.style.top = '-68px';
            iframeEl.style.height = '720px';
            iframeEl.style.transform = 'scale(1.22)';
            iframeEl.style.transformOrigin = 'top center';
            iframeEl.src = igEmbed;
        } else {
            iframeEl.src = '';
            iframeWrap.className = 'w-full flex-1 min-h-0 hidden relative overflow-hidden bg-black';
            videoEl.pause();
            videoEl.removeAttribute('src');
            videoEl.classList.add('hidden');
            imgEl.src = s.image;
            imgEl.classList.remove('hidden');
            if (s.ig) {
                playOverlay.classList.remove('hidden');
                playOverlay.onclick = () => window.open(s.ig, '_blank', 'noopener,noreferrer');
            }
        }
    }

    window[`${uid}_open`] = function (idx) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        renderStory(idx);
    };

    window[`${uid}_close`] = function () {
        videoEl.pause();
        videoEl.removeAttribute('src');
        iframeEl.src = '';
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    window[`${uid}_step`] = function (delta) {
        renderStory(currentIdx + delta);
    };

    modal.addEventListener('click', (e) => {
        if (e.target === modal) window[`${uid}_close`]();
    });
})();
</script>
@endif
