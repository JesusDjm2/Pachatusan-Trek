{{--
    Video de YouTube liviano: muestra la miniatura con un botón de play y solo carga
    el reproductor cuando el visitante hace clic. Ahorra ~0,5–1 MB por video.

    Uso (dentro de un contenedor con position: relative y tamaño definido):
        @include('partials.youtube', [
            'id'    => 'pbeiDsnMkxo',
            'title' => 'Carpa sauna en los Andes',
            'play'  => 'Reproducir video',  // opcional, texto accesible del botón
            'wide'  => true,                // opcional: video horizontal, usa miniatura en alta
        ])
--}}
@php
    // Horizontal: miniatura HD. Vertical (Shorts): miniatura nativa 9:16 (oar2), sin franjas negras.
    $__thumb = !empty($wide) ? 'maxresdefault' : 'oar2';
@endphp
<button type="button" class="yt-facade" data-yt-id="{{ $id }}" data-yt-title="{{ $title }}"
    aria-label="{{ ($play ?? 'Play video') . ': ' . $title }}">
    <img src="https://i.ytimg.com/vi/{{ $id }}/{{ $__thumb }}.jpg" alt="" loading="lazy" decoding="async"
        data-yt-fallback="https://i.ytimg.com/vi/{{ $id }}/hqdefault.jpg">
    <span class="yt-facade__play" aria-hidden="true">
        <svg viewBox="0 0 68 48" width="68" height="48" focusable="false">
            <path class="yt-facade__play-bg"
                d="M66.5 7.7a8.5 8.5 0 0 0-6-6C55.2.3 34 .3 34 .3s-21.2 0-26.5 1.4a8.5 8.5 0 0 0-6 6C.1 13 .1 24 .1 24s0 11 1.4 16.3a8.5 8.5 0 0 0 6 6C12.8 47.7 34 47.7 34 47.7s21.2 0 26.5-1.4a8.5 8.5 0 0 0 6-6C67.9 35 67.9 24 67.9 24s0-11-1.4-16.3z" />
            <path d="M45 24 27 14v20z" fill="#fff" />
        </svg>
    </span>
</button>

@once
    <style>
        .yt-facade {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            padding: 0;
            border: 0;
            background: #0f1524;
            cursor: pointer;
            overflow: hidden;
        }

        .yt-facade img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s cubic-bezier(.2, .8, .2, 1), filter .3s ease;
        }

        .yt-facade::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, .05) 40%, rgba(0, 0, 0, .35) 100%);
            transition: opacity .3s ease;
        }

        .yt-facade__play {
            position: absolute;
            top: 50%;
            left: 50%;
            z-index: 1;
            transform: translate(-50%, -50%);
            transition: transform .25s ease;
        }

        .yt-facade__play-bg {
            fill: #212121;
            fill-opacity: .82;
            transition: fill .2s ease, fill-opacity .2s ease;
        }

        .yt-facade:hover img,
        .yt-facade:focus-visible img {
            transform: scale(1.04);
        }

        .yt-facade:hover .yt-facade__play,
        .yt-facade:focus-visible .yt-facade__play {
            transform: translate(-50%, -50%) scale(1.08);
        }

        .yt-facade:hover .yt-facade__play-bg,
        .yt-facade:focus-visible .yt-facade__play-bg {
            fill: #f00;
            fill-opacity: 1;
        }

        .yt-facade:focus-visible {
            outline: 3px solid #1a6aba;
            outline-offset: -3px;
        }

        .yt-facade-iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        @media (prefers-reduced-motion: reduce) {
            .yt-facade img,
            .yt-facade__play {
                transition: none;
            }
        }
    </style>
    <script>
        (function () {
            // Si la miniatura preferida no existe, YouTube devuelve una imagen gris de 120 px (o un error):
            // en ese caso se usa hqdefault, que siempre existe.
            function ytFallback(e) {
                var img = e.target;
                if (img.tagName !== 'IMG' || !img.dataset.ytFallback) return;
                if (e.type === 'error' || img.naturalWidth <= 120) {
                    img.src = img.dataset.ytFallback;
                }
                img.removeAttribute('data-yt-fallback');
            }
            document.addEventListener('load', ytFallback, true);
            document.addEventListener('error', ytFallback, true);

            document.addEventListener('click', function (e) {
                var btn = e.target.closest('.yt-facade');
                if (!btn) return;

                var iframe = document.createElement('iframe');
                iframe.className = 'yt-facade-iframe';
                iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(btn.dataset.ytId) +
                    '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
                iframe.title = btn.dataset.ytTitle || 'YouTube video';
                iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
                iframe.referrerPolicy = 'strict-origin-when-cross-origin';
                iframe.allowFullscreen = true;

                btn.replaceWith(iframe);
                iframe.focus();
            });
        })();
    </script>
@endonce
