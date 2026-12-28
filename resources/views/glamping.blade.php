@extends('layouts.admin')

@section('metas')
    <meta name="description"
        content="{{ $meta_description ?? 'Premium Camping Equipment – Glamping in the Andes | Pachatusantrek' }}">
    <meta name="keywords" content="{{ $meta_keywords ?? 'glamping, camping equipment, Andes, trekking, luxury' }}">
    <title>{{ $meta_title ?? 'Premium Camping Equipment – Glamping in the Andes | Pachatusantrek' }}</title>
    <style>
        /* ── Header fix: always visible on glamping page ── */
        /* No backdrop-filter here: it creates a new containing block for
               position:fixed descendants (like #search-popup in the header),
               breaking the full-screen search popup on this page. */
        .header {
            background-color: rgba(15, 25, 50, 0.88) !important;
        }

        /* ─────────────── GLAMPING PAGE STYLES ─────────────── */

        /* Banner */
        .banner-glamping .banner-content h1 {
            font-size: clamp(2rem, 5vw, 3.4rem);
        }

        /* Section wrappers */
        .glamp-section {
            padding: 4.5rem 0;
        }

        .glamp-section-alt {
            background-color: #f4f6fa;
        }

        /* Titles */
        .glamp-main-title {
            font-size: clamp(1.5rem, 3vw, 2.1rem);
            font-weight: 800;
            color: #1c253b;
            padding-left: 1rem;
            border-left: 5px solid #1a6aba;
            line-height: 1.25;
            margin-bottom: 0.5rem;
        }

        .glamp-divider {
            height: 3px;
            width: 80px;
            background: linear-gradient(to right, #1a6aba, #5fa8e0);
            border: none;
            margin: 0.5rem 0 2rem 1rem;
        }

        .glamp-sub-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1a6aba;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: .5rem;
        }

        .glamp-text {
            color: #444;
            font-size: .97rem;
            line-height: 1.75;
            text-align: justify;
        }

        /* Image grid helpers */
        .img-glamping {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 8px;
        }

        .img-glamping-full-wrap {
        position: relative;
        min-height: 456px;
    }
    .img-glamping.img-glamping-full {
        position: absolute;
        inset: 0;
        height: 100%;
    }

        .img-glamping-tall {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 8px;
        }

        .img-placeholder {
            background: #d8dde8;
            border-radius: 8px;
            width: 100%;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-size: .85rem;
            font-style: italic;
        }

        .img-placeholder-tall {
            height: 320px;
        }

        /* Feature check list */
        .check-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .check-list li {
            padding: .3rem 0;
            color: #444;
            font-size: .95rem;
        }

        .check-list li::before {
            content: "✓ ";
            color: #1a6aba;
            font-weight: 700;
        }

        /* Brand badges */
        .brand-badge {
            display: inline-block;
            background: #1c253b;
            color: #fff;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .05em;
            padding: .3rem .75rem;
            border-radius: 20px;
            margin: .2rem;
        }

        /* Icon cards */
        .icon-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .07);
            transition: transform .25s;
            height: 100%;
        }

        .icon-card:hover {
            transform: translateY(-4px);
        }

        .icon-card .icon-wrap {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #e8f0fc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .icon-card .icon-wrap i {
            font-size: 1.4rem;
            color: #1a6aba;
        }

        /* Full-width quote banner */
        .glamp-quote {
            background: linear-gradient(135deg, #1c253b 60%, #1a6aba);
            color: #fff;
            padding: 3rem 2rem;
            text-align: center;
        }

        .glamp-quote p {
            font-size: 1.15rem;
            font-style: italic;
            max-width: 760px;
            margin: 0 auto;
        }

        /* Security grid */
        .security-card {
            background: #fff;
            border-left: 4px solid #1a6aba;
            border-radius: 6px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
            height: 100%;
        }

        .security-card h5 {
            color: #1c253b;
            font-weight: 700;
            margin-bottom: .5rem;
        }

        /* Staff cards */
        .staff-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .08);
        }

        .staff-card .staff-img-wrap {
            height: 260px;
            overflow: hidden;
            background: #d8dde8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .staff-card .staff-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .staff-card .staff-img-wrap span {
            color: #6c757d;
            font-style: italic;
            font-size: .85rem;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .glamp-section {
                padding: 2.5rem 0;
            }

            .img-glamping,
            .img-placeholder {
                height: 180px;
            }

            .img-glamping-full-wrap {
                min-height: 376px;
            }

            .img-glamping-tall,
            .img-placeholder-tall {
                height: 220px;
            }
        }
        /* ── Video destacado: carpa REI Kingdom 6 (YouTube Short, 9:16) ── */
        .tent-video-feature {
            display: grid;
            grid-template-columns: minmax(0, 300px) minmax(0, 1fr);
            align-items: center;
            gap: clamp(1.75rem, 4vw, 3.5rem);
            padding: clamp(1.25rem, 3vw, 2.25rem);
            border-radius: 20px;
            background: linear-gradient(135deg, #1c253b 0%, #1c253b 55%, #1a6aba 140%);
            box-shadow: 0 24px 48px -28px rgba(28, 37, 59, .55);
            overflow: hidden;
            position: relative;
        }

        .tent-video-feature::after {
            content: "";
            position: absolute;
            right: -120px;
            top: -120px;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, .08), transparent 70%);
            pointer-events: none;
        }

        .tent-video-frame {
            position: relative;
            width: 100%;
            aspect-ratio: 9 / 16;
            border-radius: 16px;
            overflow: hidden;
            background: #0f1524;
            box-shadow: 0 0 0 6px rgba(255, 255, 255, .06), 0 18px 40px -16px rgba(0, 0, 0, .6);
        }

        .tent-video-frame iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .tent-video-feature__body {
            position: relative;
            z-index: 1;
            color: rgba(255, 255, 255, .82);
        }

        .tent-video-feature__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1rem;
            padding: .35rem .85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, .1);
            color: #fff;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .tent-video-feature__eyebrow i {
            color: #ff4d4d;
            font-size: .95rem;
        }

        .tent-video-feature__body h3 {
            margin: 0 0 .85rem;
            color: #fff;
            font-size: clamp(1.4rem, 2.4vw, 2rem);
            font-weight: 800;
            line-height: 1.2;
        }

        .tent-video-feature__body p {
            max-width: 46ch;
            margin: 0 0 1.5rem;
            font-size: 1rem;
            line-height: 1.75;
        }

        .tent-video-feature__specs {
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .tent-video-feature__specs li {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .45rem .9rem;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 999px;
            color: #fff;
            font-size: .85rem;
        }

        .tent-video-feature__specs i {
            color: #7fb5ea;
        }

        @media (max-width: 767.98px) {
            .tent-video-feature {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .tent-video-frame {
                max-width: 280px;
                margin: 0 auto;
            }

            .tent-video-feature__body p {
                margin-left: auto;
                margin-right: auto;
            }

            .tent-video-feature__specs {
                justify-content: center;
            }
        }

        /* â”€â”€ Tarjetas CalefacciÃ³n / Bolsas / DecoraciÃ³n: media uniforme abajo â”€â”€ */
        .icon-card.icon-card--media {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .icon-card-media {
            position: relative;
            margin-top: auto;
            aspect-ratio: 4 / 5;
            border-radius: 14px;
            overflow: hidden;
            background: #0f1524;
        }

        .icon-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s cubic-bezier(.2, .8, .2, 1);
        }

        .icon-card--media:hover .icon-card-media img {
            transform: scale(1.04);
        }

        .icon-card-media--video {
            display: flex;
            justify-content: center;
            background: radial-gradient(circle at 50% 30%, #2a3757 0%, #1c253b 60%, #121a2c 100%);
        }

        .icon-card-video {
            position: relative;
            height: 100%;
            aspect-ratio: 9 / 16;
        }

        .icon-card-video iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
        /* ── Servicio de masaje: shorts, video destacado y collage ── */
        .massage-shorts {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.25rem;
            max-width: 560px;
            margin-left: auto;
            padding-bottom: 2.25rem;
        }

        #massage .check-list,
        #masajes .check-list {
            text-align: left;
        }

        .massage-short {
            margin: 0;
        }

        .massage-short:nth-child(2) {
            transform: translateY(2.25rem);
        }

        .massage-short__frame {
            position: relative;
            aspect-ratio: 9 / 16;
            border-radius: 18px;
            overflow: hidden;
            background: #0f1524;
            box-shadow: 0 0 0 1px rgba(28, 37, 59, .06), 0 24px 44px -24px rgba(28, 37, 59, .55);
        }

        .massage-short__frame iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .massage-gallery-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 1rem;
            margin: 3.5rem 0 1.25rem;
        }

        .massage-gallery-head h3 {
            margin: 0;
            color: #1c253b;
            font-size: clamp(1.25rem, 2.2vw, 1.6rem);
            font-weight: 800;
        }

        .massage-gallery-head p {
            margin: 0;
            color: #6b7785;
            font-size: .92rem;
        }

        .massage-collage {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            grid-auto-rows: 220px;
            grid-auto-flow: dense;
            gap: 14px;
        }

        .massage-collage__item {
            position: relative;
            margin: 0;
            border-radius: 14px;
            overflow: hidden;
            background: #e9edf3;
        }

        .massage-collage__item--big {
            grid-column: span 2;
            grid-row: span 2;
        }

        .massage-collage__item--tall {
            grid-row: span 2;
        }

        .massage-collage__item--wide {
            grid-column: span 2;
        }

        .massage-collage__item img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 25%;
            transition: transform .7s cubic-bezier(.2, .8, .2, 1);
        }

        .massage-collage__item:hover img {
            transform: scale(1.05);
        }

        .massage-collage__placeholder {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            border: 2px dashed #c6d0dd;
            border-radius: inherit;
            background:
                linear-gradient(135deg, rgba(26, 106, 186, .06), rgba(28, 37, 59, .02)),
                #eef2f7;
            color: #8a97a8;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .massage-collage__placeholder i {
            font-size: 1.6rem;
            color: #a9b6c6;
        }

        @media (max-width: 991.98px) {
            .massage-shorts {
                margin: 0 auto;
            }

            .massage-collage {
                grid-auto-rows: 175px;
            }
        }

        @media (max-width: 767.98px) {
            .massage-short:nth-child(2) {
                transform: none;
            }

            .massage-gallery-head {
                flex-direction: column;
                align-items: start;
            }

            .massage-collage {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                grid-auto-rows: 185px;
                gap: 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .massage-collage__item img {
                transition: none;
            }
        }

        /* <picture> no altera el layout: la <img> sigue siendo hija directa del contenedor */
        .glamp-section picture {
            display: contents;
        }

        /* ── Servicio de sauna ── */
        .sauna-section {
            background: linear-gradient(180deg, #fbf7f2 0%, #ffffff 100%);
        }

        .sauna-note {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            margin-top: .5rem;
            padding: .45rem .9rem;
            border-radius: 999px;
            background: rgba(214, 120, 52, .1);
            color: #a4521a;
            font-size: .82rem;
            font-weight: 700;
        }

        .sauna-ritual {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .5rem 0;
            margin: 1.5rem 0 0;
            padding: 0;
            list-style: none;
        }

        .sauna-ritual li {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .5rem .85rem;
            border: 1px solid #e7dfd6;
            border-radius: 999px;
            background: #fff;
            color: #1c253b;
            font-size: .85rem;
            font-weight: 600;
        }

        .sauna-ritual li i {
            color: #d67834;
        }

        .sauna-ritual {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .6rem;
            counter-reset: ritual;
        }

        .sauna-ritual li {
            counter-increment: ritual;
        }

        .sauna-ritual li::before {
            content: counter(ritual);
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 1.4rem;
            height: 1.4rem;
            border-radius: 50%;
            background: #1c253b;
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
        }

        .video-frame-wide {
            position: relative;
            aspect-ratio: 16 / 9;
            border-radius: 18px;
            overflow: hidden;
            background: #0f1524;
            box-shadow: 0 0 0 1px rgba(28, 37, 59, .06), 0 28px 50px -28px rgba(28, 37, 59, .6);
        }

        .video-frame-wide iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .sauna-gallery {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 3rem;
        }

        .sauna-gallery__item {
            margin: 0;
            aspect-ratio: 4 / 5;
            border-radius: 16px;
            overflow: hidden;
            background: #efe8e0;
        }

        .sauna-gallery__item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .7s cubic-bezier(.2, .8, .2, 1);
        }

        .sauna-gallery__item:hover img {
            transform: scale(1.04);
        }

        /* En celular: carrusel horizontal con snap en vez de 3 columnas diminutas */
        @media (max-width: 767.98px) {
            .sauna-gallery {
                grid-template-columns: none;
                grid-auto-flow: column;
                grid-auto-columns: 78%;
                gap: 12px;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding-bottom: .5rem;
                scrollbar-width: none;
            }

            .sauna-gallery::-webkit-scrollbar {
                display: none;
            }

            .sauna-gallery__item {
                scroll-snap-align: start;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sauna-gallery__item img {
                transition: none;
            }
        }

    </style>
@endsection

@section('contenido')
    {{-- ═══════════════════════════════════════════════════════════
     BANNER
═══════════════════════════════════════════════════════════ --}}
    <section class="banner-glamping">
        <div class="banner-content container">
            <h1>Glamping Service</h1>
            <p>Luxury in the heart of the Andes</p>
            <a href="#intro" class="scroll-down-btn" aria-label="Scroll down">
                <i class="fas fa-chevron-down"></i>
                <i class="fas fa-chevron-down additional-arrow"></i>
                <i class="fas fa-chevron-down third-arrow"></i>
            </a>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     1. INTRO — CAMPING EQUIPMENT
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section" id="intro">
        <div class="container">
            <div class="row align-items-center g-5">

                {{-- Text --}}
                <div class="col-lg-5">
                    <h2 class="glamp-main-title">Camping Equipment<br>Pachatusantrek</h2>
                    <hr class="glamp-divider">
                    <p class="glamp-text">
                        Pachatusantrek uses camping equipment of the highest quality, with outdoor specialist brands
                        ensuring the comfort of our trekkers after the physical efforts of trekking in the Andes mountains.
                    </p>
                    <p class="glamp-text mt-3">
                        Our equipment is renewed every three years, protecting the quality of service and the comfort of
                        our hikers.
                    </p>
                    <div class="mt-4">
                        <span class="brand-badge">EUREKA</span>
                        <span class="brand-badge">REI</span>
                        <span class="brand-badge">THERM-A-REST</span>
                        <span class="brand-badge">THE PETT</span>
                        <span class="brand-badge">TRAVEL CHAIR</span>
                    </div>
                </div>

                {{-- Images --}}
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-6 d-flex flex-column gap-3">
                            <img src="{{ asset('img/glamping/equipo-de-campamento-pachatusantrek.webp') }}"
                                alt="Camping Equipment Pachatusantrek" class="img-glamping">
                            @include('partials.picture', [
                                'src' => 'img/glamping/camping-equipment-02.jpg',
                                'alt' => 'Breakfast table inside the dining tent in the Andes',
                                'class' => 'img-glamping',
                                'sizes' => '(min-width: 992px) 340px, 50vw',
                            ])
                        </div>
                        <div class="col-6 img-glamping-full-wrap">
                            @include('partials.picture', [
                                'src' => 'img/glamping/camping-equipment-01.jpg',
                                'alt' => 'Cheese board and dried fruit served at camp',
                                'class' => 'img-glamping img-glamping-full',
                                'sizes' => '(min-width: 992px) 340px, 50vw',
                            ])
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     2. SLEEPING TENTS
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section glamp-section-alt">
        <div class="container">
            <h2 class="glamp-main-title">Sleeping Tents</h2>
            <hr class="glamp-divider">

            {{-- REI Kingdom 6 --}}
            <div class="row align-items-center g-5 mb-5">
                <div class="col-lg-7 order-2 order-lg-1">
                    <div class="row g-3">
                        <div class="col-6">
                            @include('partials.picture', [
                                'src' => 'img/glamping/campamento-tienda.jpg',
                                'alt' => 'REI Kingdom 6 sleeping tent with two beds',
                                'class' => 'img-glamping',
                                'sizes' => '(min-width: 992px) 340px, 50vw',
                            ])
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/campamento-01.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-glamping">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/campamento-02.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-glamping">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/campamento-03.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-glamping">
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 order-1 order-lg-2">
                    <p class="glamp-sub-title">REI CO-OP — KINGDOM 6</p>
                    <p class="glamp-text">
                        This tent offers a comfortable and warm space for the ideal rest during our trek. It has large
                        windows and a mesh roof that offers a wonderful view of the sky and our surroundings in the
                        middle of the Andes mountains.
                    </p>
                    <p class="glamp-text mt-3">
                        The windows and roof have folding panels to protect against the cold, and the tent includes a
                        full rain cover for complete protection.
                    </p>
                    <ul class="check-list mt-3">
                        <li>Large panoramic windows &amp; mesh roof</li>
                        <li>Folding cold-protection panels</li>
                        <li>Full rain cover included</li>
                        <li>Spacious vertical interior</li>
                    </ul>
                </div>
            </div>

            {{-- Video: REI Kingdom 6 --}}
            <div class="tent-video-feature mb-5">
                <div class="tent-video-frame">
                    @include('partials.youtube', [
                        'id' => 'S0ltiIFhl2Y',
                        'title' => 'REI Kingdom 6 sleeping tent at a Pachatusantrek campsite',
                        'play' => 'Play video',
                    ])
                </div>
                <div class="tent-video-feature__body">
                    <span class="tent-video-feature__eyebrow"><i class="fa-solid fa-circle-play"></i> Video</span>
                    <h3>Step inside our sleeping tent</h3>
                    <p>Take a quick look inside the REI Kingdom 6 at camp: your space to rest in comfort after each
                        day of trekking in the Andes.</p>
                    <ul class="tent-video-feature__specs">
                        <li><i class="fa-solid fa-mountain-sun"></i> Panoramic windows</li>
                        <li><i class="fa-solid fa-snowflake"></i> Cold-protection panels</li>
                        <li><i class="fa-solid fa-cloud-rain"></i> Full rain cover</li>
                    </ul>
                </div>
            </div>

            {{-- Beds & Mattresses --}}
            <h2 class="glamp-main-title mt-3">Beds &amp; Mattresses</h2>
            <hr class="glamp-divider">

            <div class="row align-items-start g-5">
                <div class="col-lg-5">
                    <p class="glamp-sub-title">Folding Bed — Double or Single</p>
                    <p class="glamp-text">
                        The design of this bed offers a wide, comfortable and stable space to share and enjoy a
                        well-deserved rest after a day of walking. With a strong and light metal structure, it
                        ensures comfort in the middle of the mountains.
                    </p>

                    <p class="glamp-sub-title mt-4">Folding Bed — Twin</p>
                    <p class="glamp-text">
                        This bed offers comfort, warmth and stability during your well-deserved rest. Made with
                        the same material as the double beds, ideal for people who want to share a tent.
                    </p>

                    <p class="glamp-sub-title mt-4">Mattresses</p>
                    <p class="glamp-text">
                        When we talk about comfort we cannot fail to mention our mattresses, which allow
                        us to offer maximum comfort during the night.
                    </p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-6">
                            @include('partials.picture', [
                                'src' => 'img/glamping/mattresses01.jpg',
                                'alt' => 'Bed with mattress in a sleeping tent',
                                'class' => 'img-glamping',
                                'sizes' => '(min-width: 992px) 340px, 50vw',
                            ])
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/bed-02.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-glamping">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/bed-03.jpg') }}" alt="Twin beds in tent" class="img-glamping">
                        </div>
                        <div class="col-6">
                            @include('partials.picture', [
                                'src' => 'img/glamping/mattresses02.jpg',
                                'alt' => 'Mattresses in a sleeping tent',
                                'class' => 'img-glamping',
                                'sizes' => '(min-width: 992px) 340px, 50vw',
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     3. ACCESSORIES & DETAILS
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section">
        <div class="container">
            <h2 class="glamp-main-title">Accessories &amp; Details</h2>
            <hr class="glamp-divider">

            <div class="row align-items-center g-5 mb-5">
                {{-- Bedding Accessories --}}
                <div class="col-lg-5">
                    <p class="glamp-sub-title">Bedding Accessories</p>
                    <p class="glamp-text">
                        In our service, we want you to feel the comfort of a 5-star hotel but in the middle of
                        the mountains. We take care of the minimum details that allow us to offer a high quality
                        service, where our clients will feel warmth and comfort — finding their home away from home.
                    </p>
                    <p class="glamp-text mt-2">
                        The bed linen we offer is of the highest quality, made of hypoallergenic material,
                        guaranteeing the safety and comfort of our customers.
                    </p>
                    <ul class="check-list mt-3">
                        <li>Mattress protector</li>
                        <li>Hotel-quality sheets</li>
                        <li>Fleece bed cover</li>
                        <li>Down blanket</li>
                        <li>Hotel pillows &amp; decorative cushions</li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-12">
                            @include('partials.picture', [
                                'src' => 'img/glamping/accessories.jpg',
                                'alt' => 'Bed with hotel-quality bedding inside the tent',
                                'class' => 'img-fluid rounded-3',
                                'sizes' => '(min-width: 992px) 700px, 100vw',
                            ])
                        </div>
                    </div>
                </div>
            </div>

            {{-- Heating + Hot Water Bags + Decoration --}}
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="card icon-card icon-card--media p-4">
                        <div class="icon-wrap"><i class="fas fa-fire"></i></div>
                        <p class="glamp-sub-title">Heating</p>
                        <p class="glamp-text small">
                            For cold nights in the mountains, we have catalytic gas heating, which is very safe and
                            effective, providing the necessary warmth to enjoy our sleep and rest.
                        </p>
                        <div class="icon-card-media icon-card-media--video">
                            <div class="icon-card-video">
                            @include('partials.youtube', ['id' => '1tRMSRX11Rg', 'title' => 'Catalytic gas heating inside a Pachatusantrek tent', 'play' => 'Play video'])
                        </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card icon-card icon-card--media p-4">
                        <div class="icon-wrap"><i class="fas fa-tint"></i></div>
                        <p class="glamp-sub-title">Hot Water Bags</p>
                        <p class="glamp-text small">
                            As a way to pamper our hikers, we offer hot water bags to rest better on a cold night.
                            They have sealed lids and a fleece protector to prevent burns — a very safe and
                            welcome service.
                        </p>
                        <div class="icon-card-media">
                            @include('partials.picture', [
                                'src' => 'img/glamping/water-bags.jpg',
                                'alt' => 'Hot water bags with knitted covers on the bed',
                                'sizes' => '(min-width: 1200px) 370px, (min-width: 768px) 33vw, 100vw',
                            ])
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card icon-card icon-card--media p-4">
                        <div class="icon-wrap"><i class="fas fa-home"></i></div>
                        <p class="glamp-sub-title">Tent Decoration</p>
                        <p class="glamp-text small">
                            Each tent features a bedside table and a rug, providing warmth and comfort. We also
                            offer new slippers for each client and solar lamps for lighting.
                        </p>
                        <div class="icon-card-media">
                            @include('partials.picture', [
                                'src' => 'img/glamping/tent-decoration.jpg',
                                'alt' => 'Mirror, candles and flowers decorating the sleeping tent',
                                'sizes' => '(min-width: 1200px) 370px, (min-width: 768px) 33vw, 100vw',
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     4. MASSAGE SERVICE
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section glamp-section-alt" id="massage">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h2 class="glamp-main-title">Massage Service</h2>
                    <hr class="glamp-divider">
                    <p class="glamp-text">
                        Pachatusantrek offers you the best comfort and service. That is why we include in our
                        <strong>Deluxe service</strong> a 30-minute massage session after having enjoyed a hot shower —
                        available during all nights of camping.
                    </p>
                    <p class="glamp-text mt-3">
                        The expert hands of our masseurs will relieve any muscular pain and help you to continue
                        walking with much more energy and vitality.
                    </p>
                    <ul class="check-list mt-3">
                        <li>30-minute professional massage every night</li>
                        <li>After hot shower — fully revitalizing</li>
                        <li>Relieves muscle pain from trekking</li>
                        <li>Essential oils &amp; Andean aromatherapy</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="massage-shorts">
                        <figure class="massage-short">
                            <div class="massage-short__frame">
                                @include('partials.youtube', [
                                    'id' => 'bqLd_t4Kf0Y',
                                    'title' => 'Pachatusantrek massage tent at camp',
                                    'play' => 'Play video',
                                ])
                            </div>
                        </figure>
                        <figure class="massage-short">
                            <div class="massage-short__frame">
                                @include('partials.youtube', [
                                    'id' => '1eBWYLB1AhI',
                                    'title' => 'Massage session after a trekking day',
                                    'play' => 'Play video',
                                ])
                            </div>
                        </figure>
                    </div>
                </div>
            </div>

            {{-- Featured massage video --}}
            <div class="tent-video-feature mt-5">
                <div class="tent-video-frame">
                    @include('partials.youtube', [
                        'id' => 't2j5sKDEsxk',
                        'title' => 'Pachatusantrek massage service in the Andes',
                        'play' => 'Play video',
                    ])
                </div>
                <div class="tent-video-feature__body">
                    <span class="tent-video-feature__eyebrow"><i class="fa-solid fa-circle-play"></i> Video</span>
                    <h3>The perfect end to every trekking day</h3>
                    <p>After a hot shower, our massage tent is ready for you: a warm, quiet space where expert hands
                        help your muscles recover so you can start the next day full of energy.</p>
                    <ul class="tent-video-feature__specs">
                        <li><i class="fa-regular fa-clock"></i> 30-minute session</li>
                        <li><i class="fa-solid fa-shower"></i> After a hot shower</li>
                        <li><i class="fa-solid fa-moon"></i> Every night of camping</li>
                    </ul>
                </div>
            </div>

            {{-- Massage gallery: photos are read from public/img/glamping/masajes/masaje-01.jpg … masaje-10.jpg --}}
            @php
                $massageLayout = ['big', '', 'tall', '', 'tall', '', 'tall', '', '', ''];
            @endphp
            <div class="massage-gallery-head">
                <h3>Moments of relaxation at camp</h3>
                <p>Our massage service on the trail</p>
            </div>
            <div class="massage-collage">
                @foreach ($massageLayout as $i => $size)
                    @php $n = $i + 1; $file = sprintf('img/glamping/masajes/masaje-%02d.jpg', $n); @endphp
                    <figure class="massage-collage__item {{ $size ? 'massage-collage__item--' . $size : '' }}">
                        @if (file_exists(public_path($file)))
                            @include('partials.picture', [
                                'src' => $file,
                                'alt' => "Pachatusantrek massage service, photo {$n}",
                                'sizes' => $size === 'big' ? '(min-width: 768px) 50vw, 100vw' : '(min-width: 768px) 25vw, 50vw',
                            ])
                        @else
                            <div class="massage-collage__placeholder">
                                <i class="fa-regular fa-image"></i>
                                <span>Photo {{ sprintf('%02d', $i + 1) }}</span>
                            </div>
                        @endif
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     SAUNA SERVICE
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section sauna-section" id="sauna">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <h2 class="glamp-main-title">Sauna Service</h2>
                    <hr class="glamp-divider">
                    <span class="sauna-note"><i class="fa-solid fa-route"></i> Only on selected alternate routes — please
                        ask</span>
                    <p class="glamp-text mt-3">
                        Pachatusantrek offers you a moment of well-being in the heart of the mountains: only on selected
                        alternate routes (please ask), enjoy our exclusive sauna tent service.
                    </p>
                    <p class="glamp-text mt-3">
                        After a long day of hiking through Andean landscapes, treat yourself: a hot shower that renews
                        your energy, a soothing sauna surrounded by nature, and a relaxing massage that melts away every
                        bit of tension. To end the day, savor a fresh gourmet meal prepared with care. Live the
                        adventure and enjoy the rest you deserve!
                    </p>
                    <ol class="sauna-ritual" aria-label="Your evening at camp">
                        <li><i class="fa-solid fa-shower"></i><span>Hot shower</span></li>
                        <li><i class="fa-solid fa-temperature-high"></i><span>Sauna</span></li>
                        <li><i class="fa-solid fa-spa"></i><span>Massage</span></li>
                        <li><i class="fa-solid fa-utensils"></i><span>Gourmet meal</span></li>
                    </ol>
                </div>
                <div class="col-lg-7">
                    <div class="video-frame-wide">
                        @include('partials.youtube', [
                            'id' => 'pbeiDsnMkxo',
                            'title' => 'Pachatusantrek sauna tent in the Andes',
                            'play' => 'Play video',
                            'wide' => true,
                        ])
                    </div>
                </div>
            </div>

            <div class="sauna-gallery">
                @foreach ([
                    ['img/glamping/sauna-01.jpg', 'Sauna tent at a Pachatusantrek campsite'],
                    ['img/glamping/sauna-02.jpg', 'Sauna tent entrance surrounded by nature'],
                    ['img/glamping/sauna-03.jpg', 'Stove with hot stones inside the sauna tent'],
                ] as [$saunaSrc, $saunaAlt])
                    <figure class="sauna-gallery__item">
                        @include('partials.picture', [
                            'src' => $saunaSrc,
                            'alt' => $saunaAlt,
                            'sizes' => '(min-width: 1200px) 420px, (min-width: 768px) 33vw, 78vw',
                        ])
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     5. BATHROOM TENTS
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section">
        <div class="container">
            <h2 class="glamp-main-title">Bathroom Tents</h2>
            <hr class="glamp-divider">

            {{-- Toilet Tent --}}
            <div class="row align-items-start g-5 mb-5">
                <div class="col-lg-5">
                    <p class="glamp-sub-title">Toilet Tent — The Pett · Cleanwaste · Thetford</p>
                    <p class="glamp-text">
                        Developing our activity under international ecotourism standards, Pachatusantrek uses the
                        famous bathroom tents <strong>"The Pett"</strong> (Portable Environmental Toilet Tent).
                    </p>
                    <p class="glamp-text mt-3">
                        The toilets are from the <strong>Thetford</strong> brand, proving to be environmentally
                        friendly. This system does not use chemicals — only a water flow system. The tent comes with
                        a "toilet chair" providing comfort and hygiene.
                    </p>
                    <p class="glamp-text mt-3">
                        Our portable toilets are ecological and work with running water, leaving aside uncomfortable
                        biodegradable bags and coagulants harmful to the environment. All bathrooms have permanent
                        air freshener aromas.
                    </p>
                    <ul class="check-list mt-3">
                        <li>No chemicals — water flow system only</li>
                        <li>Trained personnel handles waste hygienically</li>
                        <li>Residues discarded into sewage systems</li>
                        <li>Permanent air freshener</li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/carpa-de-banio-1.webp') }}" alt="Bathroom tent setup"
                                class="img-glamping">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/carpa-de-banio-2.webp') }}" alt="Portable ecological toilet"
                                class="img-glamping">
                        </div>
                        <div class="col-12">
                            <img src="{{ asset('img/glamping/carpa-de-banio-3.webp') }}" alt="Bathroom tent interior"
                                class="img-glamping">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Eco commitment quote --}}
            <div class="glamp-quote rounded-4 mb-5">
                <p>"As a company certified in Sustainable Tourism, we are committed to developing our activities in the
                    most environmentally friendly way, minimizing the environmental impact of our activities. Our hygienic
                    services guarantee responsibility towards the environment, comfort and hygiene for the user, and maximum
                    safety in the management of waste."</p>
            </div>

            {{-- Bathroom Accessories + Shower --}}
            <div class="row align-items-center g-5">
                <div class="col-lg-12">
                    <p class="glamp-sub-title">Accessories in the Bathroom Tent</p>
                    <p class="glamp-text">
                        In the auxiliary table you will find a mirror and personal hygiene products of the best
                        quality, such as toilet paper and alcohol in disinfectant gel — providing hygiene and
                        comfort in this service.
                    </p>

                    <p class="glamp-sub-title mt-4">Shower Tent</p>
                    <p class="glamp-text">
                        There is nothing more comforting than a hot shower after a day of hiking, after seeing
                        landscapes and living unforgettable moments. Our service offers a <strong>hot shower based
                            on solar energy</strong> in a spacious and comfortable tent with a floor.
                    </p>
                </div>
                {{-- <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="img-placeholder">[ Bathroom accessories ]</div>
                        </div>
                        <div class="col-6">
                            <div class="img-placeholder">[ Mirror &amp; hygiene kit ]</div>
                        </div>
                        <div class="col-12">
                            <div class="img-placeholder">[ Shower tent exterior ]</div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     6. SOLAR SHOWER + BIODEGRADABLE KIT
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section glamp-section-alt">
        <div class="container">
            <h2 class="glamp-main-title">Accessories &amp; Details</h2>
            <hr class="glamp-divider">
            <div class="row align-items-start g-5">
                <div class="col-lg-6">
                    <p class="glamp-sub-title">Biodegradable Toilet Kit</p>
                    <p class="glamp-text">
                        We offer a personal hygiene kit that contains: liquid soap, bar soap, shampoo, body cream,
                        insect repellent, lip balm, essential oil and individual wipes.
                    </p>
                    <p class="glamp-text mt-3">
                        These products are <strong>biodegradable</strong> and made with herbs and aromatic plants
                        from the Andes — an entire Andean experience you will take to the surface of your skin.
                        In this way our hikers collaborate with the care of the environment, avoiding chemical
                        products that can damage the mountains.
                    </p>
                    {{-- <div class="row g-3 mt-3">
                        <div class="col-6">
                            <div class="img-placeholder">[ Biodegradable kit ]</div>
                        </div>
                        <div class="col-6">
                            <div class="img-placeholder">[ Andean herbs &amp; products ]</div>
                        </div>
                    </div> --}}
                </div>
                <div class="col-lg-6">
                    <p class="glamp-sub-title">Solar Pressure Shower</p>
                    <p class="glamp-text">
                        The <strong>Nemo Helio LX</strong> is a portable pedal-operated shower that, when activated,
                        provides considerable water pressure — allowing a nice and comforting hot shower. It is ideal
                        to take a hot shower at the end of a day's walk in the mountains… like at home.
                    </p>
                    {{-- <div class="row g-3 mt-3">
                        <div class="col-6">
                            <div class="img-placeholder">[ Nemo Helio LX shower ]</div>
                        </div>
                        <div class="col-6">
                            <div class="img-placeholder">[ Shower head detail ]</div>
                        </div>
                    </div> --}}
                </div>

            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     7. DINING TENTS
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section">
        <div class="container">
            <h2 class="glamp-main-title">Dining Tents</h2>
            <hr class="glamp-divider">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <p class="glamp-sub-title">Eureka — Cooper Canyon &amp; Titan</p>
                    <p class="glamp-text">
                        We have chosen the <strong>Eureka</strong> brand in the Cooper Canyon models with capacities
                        of 4, 6 and 12 people; and in the Titan model for 8 people.
                    </p>
                    <p class="glamp-text mt-3">
                        Spacious, with almost vertical walls, large windows and doors — these tents offer a cool
                        environment and a great view during breakfast and lunch. Warmth and comfort during the nights
                        while sharing our dinner.
                    </p>
                    <ul class="check-list mt-3">
                        <li>Capacity from 4 to 12 people</li>
                        <li>Vertical walls &amp; large windows</li>
                        <li>Cool in the day, warm at night</li>
                        <li>Panoramic mountain views</li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/comedor-1.webp') }}" alt="Dining tent exterior"
                                class="img-glamping">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/comedor-2.webp') }}" alt="Breakfast in the mountains"
                                class="img-glamping">
                        </div>
                        <div class="col-12">
                            <img src="{{ asset('img/glamping/comedor-3.webp') }}" alt="Dining setup with tableware"
                                class="img-glamping">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     8. CHAIRS & TABLES
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section glamp-section-alt">
        <div class="container">
            <h2 class="glamp-main-title">Chairs &amp; Tables</h2>
            <hr class="glamp-divider">
            <div class="row align-items-start g-5">
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/hot-water.jpg') }}" alt="Chairs in tent"
                                class="img-glamping">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/chairs-01.jpg') }}" alt="REI Flex Lite Boss Chair"
                                class="img-glamping">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/charis-02.jpg') }}" alt="Couple chair for honeymoon"
                                class="img-glamping">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/chairs-03.jpg') }}" alt="Couple chair for honeymoon"
                                class="img-glamping">
                        </div>
                        <div class="col-12">
                            <img src="{{ asset('img/glamping/chairs-04.jpg') }}" alt="Couple chair for honeymoon"
                                class="img-glamping">

                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <p class="glamp-sub-title">Tables — Travel Chair</p>
                    <p class="glamp-text">
                        Our tables are very stable, allowing us to enjoy our meals safely. They have telescopic legs
                        that make it possible to adjust them to any terrain. The <strong>Travel Chair</strong> brand
                        provides durable tables and great stability in the middle of the mountains.
                    </p>

                    <p class="glamp-sub-title mt-4">Chairs</p>
                    <p class="glamp-text">
                        We use chairs from the <strong>Travel Chair</strong> and <strong>REI Co-Op</strong> brands.
                        The <em>Big Kahuna</em> models — with 4 legs, armrests and backrests — are spacious and very
                        comfortable, allowing you to better enjoy your meals.
                    </p>
                    <p class="glamp-text mt-2">
                        On the Inca Trail, we use the <em>REI Flex Lite Boss Chair</em> — a light 4-legged chair
                        providing comfort and stability.
                    </p>

                    <p class="glamp-sub-title mt-4">Couple Chairs — For Honeymoons</p>
                    <p class="glamp-text">
                        For eternal lovers of outdoor life, we offer this cozy double chair (REI brand), ideal to
                        enjoy an afternoon of relaxation and memories with that special person.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     9. KITCHEN & STORAGE TENTS
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2 class="glamp-main-title">Kitchen Tents</h2>
                    <hr class="glamp-divider">
                    <p class="glamp-text">
                        Our kitchen staff works in a comfortable, spacious and safe environment, guaranteeing the
                        preparation of food in a hygienic, orderly and above all safe way.
                    </p>
                    <p class="glamp-text mt-3">
                        We have a kitchen tent where only our kitchen staff (cooks, assistants and waiters) enter,
                        properly clean and complying with all safety and innocuousness standards.
                    </p>
                    <div class="row g-3 mt-4">
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/cocina-02.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-fluid">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/Cocina-03.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-fluid">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="glamp-main-title">Storage Tents</h2>
                    <hr class="glamp-divider">
                    <p class="glamp-text">
                        Within our staff, we always have a storekeeper and a storage tent. The warehouse manager
                        orders the products and ingredients of the meals, facilitating the work of the kitchen team.
                        In this way we avoid cross-contamination of food and keep it in good condition.
                    </p>
                    <p class="glamp-text mt-3">
                        All containers we use are <strong>reusable and ecological</strong> — with cloth bags for
                        transporting groceries and plastic containers for other supplies, avoiding the use of
                        single-use plastic bags at all times.
                    </p>
                    <div class="row g-3 mt-4">
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/almacen-01.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-fluid">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/almacen-02.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     10. TABLEWARE — CUTLERY — TABLE PRESENTATION
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section glamp-section-alt">
        <div class="container">
            <h2 class="glamp-main-title">Tableware — Cutlery — Table Presentation</h2>
            <hr class="glamp-divider">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <p class="glamp-text">
                        Our tableware is hotel-quality, from the American brand <strong>Corelle</strong>, from the
                        <em>"Corelle® Square™ Pure White"</em> line — ceramic resistant to falls and with a very
                        nice presentation.
                    </p>
                    <p class="glamp-text mt-3">
                        We complement our tableware with <strong>wood and bamboo decoration</strong>, giving a
                        pleasant and familiar presentation to our table.
                    </p>
                    <p class="glamp-text mt-3">
                        We use <strong>cloth napkins</strong> to avoid generating waste and to guarantee a better
                        presentation. Every breakfast is presented with a beautiful menu card made of wood.
                    </p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/gatering-01.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-fluid">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/gatering-02.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-fluid">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/gatering-03.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-fluid">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/gatering-04.jpg') }}" alt="REI Kingdom 6 tent in the Andes"
                                class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     11. SNACKS + WATER PURIFICATION
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="glamp-main-title">Snacks</h2>
                    <hr class="glamp-divider">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/snack-01.jpg') }}" alt="Delicious trail snacks"
                                class="img-fluid">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/snack-02.jpg') }}" alt="Delicious trail snacks"
                                class="img-fluid">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="glamp-main-title">Water Purification</h2>
                    <hr class="glamp-divider">
                    <p class="glamp-text">
                        We entrust this delicate process to the prestigious brand of water filters for outdoor
                        activities, <strong>Katadyn</strong>. These gravity filters are fast and eliminate all
                        possible contamination of the liquid element. Our hydration is assured.
                    </p>
                    {{--  <div class="row g-3 mt-3">
                        <div class="col-6">
                            <div class="img-placeholder img-placeholder-tall">[ Katadyn gravity filter ]</div>
                        </div>
                        <div class="col-6">
                            <div class="img-placeholder img-placeholder-tall">[ Water filtration in the field ]</div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     12. SECURITY SERVICES FOR PASSENGERS
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section glamp-section-alt">
        <div class="container">
            <h2 class="glamp-main-title">Security Services for Passengers</h2>
            <hr class="glamp-divider">
            <p class="glamp-text mb-5" style="max-width:700px;">
                The safety of our hikers is an objective of permanent attention for our organization. The fulfillment
                of this objective requires the provision of the following services:
            </p>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="security-card">
                        <h5><i class="fas fa-user-shield me-2 text-primary"></i> Highly Qualified Guides</h5>
                        <p class="glamp-text small">
                            Professional tour guides specialized in hiking, with the appropriate training for adventure
                            tourism. Our guides are qualified in <strong>First Aid in remote areas</strong>.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="security-card">
                        <h5><i class="fas fa-first-aid me-2 text-primary"></i> First Aid Kit</h5>
                        <p class="glamp-text small">
                            Our First Aid kit is designed and equipped under the advice of the <strong>O2 Clinic</strong>,
                            to deal with any incident in remote areas.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="security-card">
                        <h5><i class="fas fa-wind me-2 text-primary"></i> Oxygen Bottle</h5>
                        <p class="glamp-text small">
                            The guide always carries a medical oxygen balloon to be professionally supplied to whoever
                            needs it in case of respiratory problems at altitude.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="security-card">
                        <h5><i class="fas fa-map-marker-alt me-2 text-primary"></i> GPS Positioning</h5>
                        <p class="glamp-text small">
                            <strong>Garmin</strong> equipment determines the exact location of the user to transmit it
                            to the rescue team in case evacuation of an accident is needed.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="security-card">
                        <h5><i class="fas fa-hospital me-2 text-primary"></i> Pachatusantrek SAC — O2 Clinic Agreement</h5>
                        <p class="glamp-text small">
                            We have an agreement for medical assistance and land and air rescue with the O2 Clinic, with
                            offices in Aguas Calientes (Machu Picchu), Yanahuara (Sacred Valley) and Cusco. The agreement
                            also includes assignment of a family doctor for any necessary medical consultation during our
                            walks.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="security-card">
                        <h5><i class="fas fa-satellite-dish me-2 text-primary"></i> Satellite Phone</h5>
                        <p class="glamp-text small">
                            Pachatusantrek SAC uses the latest technology in satellite communication.
                            Our <strong>Iridium Xtreme</strong> phones guarantee communication from remote areas in
                            case of an emergency event during the walk — an important line of communication with our GP
                            as well as our operations office.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Security images --}}
            {{-- <div class="row g-3 mt-5">
                <div class="col-md-4">
                    <div class="img-placeholder">[ Guide with group at Machu Picchu ]</div>
                </div>
                <div class="col-md-4">
                    <div class="img-placeholder">[ O2 Clinic — ICU unit ]</div>
                </div>
                <div class="col-md-4">
                    <div class="img-placeholder">[ Iridium Xtreme satellite phone ]</div>
                </div>
            </div> --}}
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     13. PORTERS — INCA TRAIL
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section">
        <div class="container">
            <h2 class="glamp-main-title">Porters — Inca Trail</h2>
            <hr class="glamp-divider">
            <div class="row g-5 align-items-start">
                <div class="col-lg-6">
                    <p class="glamp-sub-title">Background</p>
                    <p class="glamp-text">
                        The Peruvian government protects the Historical Sanctuary of Machu Picchu through the Ministry
                        of Culture, Ministry of Environment and Ministry of Labour. These state institutions regulate
                        tourism within the <strong>Historical Sanctuary of Machu Picchu (SHMP)</strong>.
                    </p>

                    <p class="glamp-sub-title mt-4">Our Activities Inside the SHMP</p>
                    <p class="glamp-text">
                        For Pachatusantrek S.A.C., being respectful towards our staff, the laws of our country and
                        the quality of service we provide are of supreme importance. Our camping equipment has been
                        carefully chosen to fulfill these three basic requirements.
                    </p>
                    <p class="glamp-text mt-3">
                        Rules of the SHMP prohibit the use of horses or mules on the Inca Trail as their hooves
                        damage the stone path. <strong>Only porters are allowed.</strong>
                    </p>
                </div>
                <div class="col-lg-6">
                    <p class="glamp-sub-title">Porter Law — Weight Limits</p>
                    <p class="glamp-text">
                        The Porters Law states the weight limits each Porter is allowed to carry:
                    </p>
                    <ul class="check-list mt-2">
                        <li>Maximum weight per Porter: <strong>20 kg / 44 lb</strong></li>
                        <li>Weight permitted per trekker: <strong>5 kg / 11 lb</strong> (including sleeping bag)</li>
                        <li>Any excess weight can be carried by trekkers in their day packs</li>
                    </ul>
                    <p class="glamp-text mt-3">
                        Following the Porters Law, Pachatusantrek provides porters with all necessary equipment to
                        do their job in the best way.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     14. CAMPING EQUIPMENT FOR OUTDOOR STAFF
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section glamp-section-alt">
        <div class="container">
            <h2 class="glamp-main-title">Camping Equipment for Outdoor Staff</h2>
            <hr class="glamp-divider">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <p class="glamp-text">
                        Following the Porter Law, Pachatusantrek provides the porters with the necessary equipment
                        so they can carry out their work in the best way. The equipment required by law is:
                    </p>
                    <div class="row mt-4 g-3">
                        <div class="col-6">
                            <ul class="check-list">
                                <li>Tents</li>
                                <li>Trekking shoes</li>
                                <li>Backpacks with waist straps</li>
                                <li>Fleece jacket</li>
                                <li>Lumbar support</li>
                                <li>Foam mattress</li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul class="check-list">
                                <li>Sleeping bag</li>
                                <li>Torch</li>
                                <li>Water bottle</li>
                                <li>Work uniform</li>
                                <li>Raincoat &amp; poncho</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/campamento-glamping.webp') }}" alt="Pachatusantrek campsite"
                                class="img-glamping">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/glamping/foto01.webp') }}" alt="Field staff on the Inca Trail"
                                class="img-glamping">
                        </div>
                        <div class="col-12">
                            <img src="{{ asset('img/glamping/campamento-01.png') }}" alt="Full team at camp"
                                class="img-glamping">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
     15. OUR FIELD STAFF
═══════════════════════════════════════════════════════════ --}}
    <section class="glamp-section">
        <div class="container">
            <h2 class="glamp-main-title">Our Field Staff</h2>
            <hr class="glamp-divider">
            <div class="row g-4 justify-content-center">
                <div class="col-sm-6 col-lg-4">
                    <div class="staff-card">
                        <div class="staff-img-wrap">
                            <img src="{{ asset('img/glamping/Cocina-03.jpg') }}" class="img-fluid">
                        </div>
                        <div class="p-3 text-center">
                            <p class="glamp-sub-title mb-0">Chef</p>
                            <p class="small text-muted">Gourmet cooking in the mountains</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="staff-card">
                        <div class="staff-img-wrap">
                            <img src="{{ asset('img/glamping/equipo-de-campamento-pachatusantrek.webp') }}" class="img-fluid">
                        </div>
                        <div class="p-3 text-center">
                            <p class="glamp-sub-title mb-0">Waiter</p>
                            <p class="small text-muted">Professional service at camp</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="staff-card">
                        <div class="staff-img-wrap">
                            <img src="{{ asset('img/staff/about-us-pachatusan.jpg') }}" class="img-fluid">
                        </div>
                        <div class="p-3 text-center">
                            <p class="glamp-sub-title mb-0">Porters &amp; Field Assistants</p>
                            <p class="small text-muted">The backbone of every expedition</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Closing quote --}}
            <div class="glamp-quote rounded-4 mt-5">
                <p><em>"Con la protección de la Pachamama y el permiso de los Apus"</em><br>
                    <small style="opacity:.75;">— With the protection of Pachamama and the permission of the Apus</small>
                </p>
            </div>
        </div>
    </section>
@endsection
