@extends('layouts.admines')

@section('metas')
<meta name="description" content="{{ $meta_description ?? 'Equipo de campamento premium – Glamping en los Andes | Pachatusantrek' }}">
<meta name="keywords" content="{{ $meta_keywords ?? 'glamping, equipo campamento, carpas, Andes, trekking, lujo, comodidad' }}">
<title>{{ $meta_title ?? 'Equipo de Campamento Premium – Glamping en los Andes | Pachatusantrek' }}</title>
<style>
    /* ── Header fix: siempre visible en la página de glamping ── */
    /* Sin backdrop-filter: crea un nuevo containing block para los
       descendientes position:fixed (como #search-popup dentro del header),
       lo que rompe el popup de búsqueda a pantalla completa en esta página. */
    .header {
        background-color: rgba(15, 25, 50, 0.88) !important;
    }

    /* ─────────────── GLAMPING PAGE STYLES ─────────────── */

    /* Banner */
    .banner-glamping .banner-content h1 { font-size: clamp(2rem, 5vw, 3.4rem); }

    /* Secciones */
    .glamp-section       { padding: 4.5rem 0; }
    .glamp-section-alt   { background-color: #f4f6fa; }

    /* Títulos */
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

    /* Imágenes */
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
    .img-placeholder-tall { height: 320px; }

    /* Lista con check */
    .check-list { list-style: none; padding: 0; margin: 0; }
    .check-list li { padding: .3rem 0; color: #444; font-size: .95rem; }
    .check-list li::before { content: "✓ "; color: #1a6aba; font-weight: 700; }

    /* Badges de marcas */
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

    /* Tarjetas de íconos */
    .icon-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(0,0,0,.07);
        transition: transform .25s;
        height: 100%;
    }
    .icon-card:hover { transform: translateY(-4px); }
    .icon-card .icon-wrap {
        width: 54px; height: 54px;
        border-radius: 50%;
        background: #e8f0fc;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 1rem;
    }
    .icon-card .icon-wrap i { font-size: 1.4rem; color: #1a6aba; }

    /* Banner de cita */
    .glamp-quote {
        background: linear-gradient(135deg, #1c253b 60%, #1a6aba);
        color: #fff;
        padding: 3rem 2rem;
        text-align: center;
    }
    .glamp-quote p { font-size: 1.15rem; font-style: italic; max-width: 760px; margin: 0 auto; }

    /* Tarjetas de seguridad */
    .security-card {
        background: #fff;
        border-left: 4px solid #1a6aba;
        border-radius: 6px;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,.06);
        height: 100%;
    }
    .security-card h5 { color: #1c253b; font-weight: 700; margin-bottom: .5rem; }

    /* Tarjetas de personal */
    .staff-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(0,0,0,.08);
    }
    .staff-card .staff-img-wrap {
        height: 260px; overflow: hidden;
        background: #d8dde8;
        display: flex; align-items: center; justify-content: center;
    }
    .staff-card .staff-img-wrap img { width:100%; height:100%; object-fit: cover; }
    .staff-card .staff-img-wrap span { color:#6c757d; font-style:italic; font-size:.85rem; }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .glamp-section { padding: 2.5rem 0; }
        .img-glamping, .img-placeholder { height: 180px; }
        .img-glamping-full-wrap { min-height: 376px; }
        .img-glamping-tall, .img-placeholder-tall { height: 220px; }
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

        /* ── Tarjetas Calefacción / Bolsas / Decoración: media uniforme abajo ── */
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
        <h1>Servicio De Lujo</h1>
        <p>Lujo y comodidad en el corazón de los Andes</p>
        <a href="#intro" class="scroll-down-btn" aria-label="Bajar al contenido">
            <i class="fas fa-chevron-down"></i>
            <i class="fas fa-chevron-down additional-arrow"></i>
            <i class="fas fa-chevron-down third-arrow"></i>
        </a>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     1. INTRO — EQUIPO DE CAMPAMENTO
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section" id="intro">
    <div class="container">
        <div class="row align-items-center g-5">

            {{-- Texto --}}
            <div class="col-lg-5">
                <h2 class="glamp-main-title">Equipo de Campamento<br>Pachatusantrek</h2>
                <hr class="glamp-divider">
                <p class="glamp-text">
                    Pachatusantrek utiliza equipo de campamento de la mejor calidad, de las marcas especialistas en
                    actividades al aire libre, asegurando de este modo la comodidad de nuestros caminantes según las
                    exigencias del trekking en las montañas de los Andes.
                </p>
                <p class="glamp-text mt-3">
                    Nuestro equipo es renovado cada tres años, de esta forma protegemos la calidad de servicio y
                    la comodidad de nuestros caminantes.
                </p>
                <div class="mt-4">
                    <span class="brand-badge">EUREKA</span>
                    <span class="brand-badge">REI</span>
                    <span class="brand-badge">THERM-A-REST</span>
                    <span class="brand-badge">THE PETT</span>
                    <span class="brand-badge">THETFORD</span>
                    <span class="brand-badge">TRAVEL CHAIR</span>
                </div>
            </div>

            {{-- Imágenes --}}
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6 d-flex flex-column gap-3">
                        <img src="{{ asset('img/glamping/equipo-de-campamento-pachatusantrek.webp') }}"
                             alt="Equipo de Campamento Pachatusantrek" class="img-glamping">
                        @include('partials.picture', [
                            'src' => 'img/glamping/camping-equipment-02.jpg',
                            'alt' => 'Mesa de desayuno dentro de la carpa comedor en los Andes',
                            'class' => 'img-glamping',
                            'sizes' => '(min-width: 992px) 340px, 50vw',
                        ])
                    </div>
                    <div class="col-6 img-glamping-full-wrap">
                        @include('partials.picture', [
                            'src' => 'img/glamping/camping-equipment-01.jpg',
                            'alt' => 'Tabla de quesos y frutos secos servida en el campamento',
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
     2. CARPAS DORMITORIO
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section glamp-section-alt">
    <div class="container">
        <h2 class="glamp-main-title">Carpas Dormitorio</h2>
        <hr class="glamp-divider">

        {{-- REI Kingdom 6 --}}
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-7 order-2 order-lg-1">
                <div class="row g-3">
                    <div class="col-6">
                        @include('partials.picture', [
                            'src' => 'img/glamping/campamento-tienda.jpg',
                            'alt' => 'Carpas dormitorio REI Kingdom 6',
                            'class' => 'img-glamping',
                            'sizes' => '(min-width: 992px) 340px, 50vw',
                        ])
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/campamento-01.jpg') }}"
                             alt="Exterior carpa REI Kingdom 6" class="img-glamping">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/campamento-02.jpg') }}"
                             alt="Interior de la carpa" class="img-glamping">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/campamento-03.jpg') }}"
                             alt="Carpa con vista a la montaña" class="img-glamping">
                    </div>
                </div>
            </div>
            <div class="col-lg-5 order-1 order-lg-2">
                <p class="glamp-sub-title" style="color:#1c253b; font-size:1.05rem;">REI CO-OP — KINGDOM 6</p>
                <p class="glamp-text">
                    Esta carpa ofrece un espacio cómodo y cálido para el descanso ideal durante nuestra caminata.
                    Cuenta con amplias ventanas y techo de malla que ofrece una maravillosa vista del cielo y de
                    nuestro entorno en medio de las montañas de los Andes.
                </p>
                <p class="glamp-text mt-3">
                    Las ventanas y techo cuentan con paneles plegables de protección para el frío, y la carpa
                    incluye un cobertor para la lluvia.
                </p>
                <ul class="check-list mt-3">
                    <li>Amplias ventanas panorámicas y techo de malla</li>
                    <li>Paneles plegables de protección contra el frío</li>
                    <li>Cobertor completo para la lluvia</li>
                    <li>Interior espacioso y vertical</li>
                </ul>
            </div>
        </div>

        {{-- Video: REI Kingdom 6 --}}
        <div class="tent-video-feature mb-5">
            <div class="tent-video-frame">
                @include('partials.youtube', [
                    'id' => 'S0ltiIFhl2Y',
                    'title' => 'Carpa dormitorio REI Kingdom 6 en un campamento de Pachatusantrek',
                    'play' => 'Reproducir video',
                ])
            </div>
            <div class="tent-video-feature__body">
                <span class="tent-video-feature__eyebrow"><i class="fa-solid fa-circle-play"></i> Video</span>
                <h3>Conoce nuestra carpa dormitorio</h3>
                <p>Mira por dentro la REI Kingdom 6 en el campamento: tu espacio para descansar con total
                    comodidad después de cada día de caminata en los Andes.</p>
                <ul class="tent-video-feature__specs">
                    <li><i class="fa-solid fa-mountain-sun"></i> Ventanas panorámicas</li>
                    <li><i class="fa-solid fa-snowflake"></i> Paneles contra el frío</li>
                    <li><i class="fa-solid fa-cloud-rain"></i> Cobertor para la lluvia</li>
                </ul>
            </div>
        </div>

        {{-- Camas y Colchones --}}
        <h2 class="glamp-main-title mt-3">Camas y Colchones</h2>
        <hr class="glamp-divider">

        <div class="row align-items-start g-5">
            <div class="col-lg-5">
                <p class="glamp-sub-title">Cama Plegable — Matrimonial o Simple</p>
                <p class="glamp-text">
                    El diseño de esta cama nos ofrece un amplio espacio, cómodo y estable para compartir y
                    disfrutar de un merecido descanso luego de nuestro día de caminata. De estructura metálica
                    fuerte y liviana, nos permite asegurar la comodidad en medio de las montañas.
                </p>

                <p class="glamp-sub-title mt-4">Cama Plegable — Doble o Twin</p>
                <p class="glamp-text">
                    Esta cama te ofrece comodidad, calidez y estabilidad durante tu merecido descanso. Fabricadas
                    con el mismo material que las camas matrimoniales, ideal para personas que desean compartir
                    una carpa.
                </p>

                <p class="glamp-sub-title mt-4">Colchones</p>
                <p class="glamp-text">
                    Cuando hablamos de comodidad no podemos dejar de mencionar nuestros colchones, que
                    nos permiten ofrecer máxima comodidad durante el pernocte.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6">
                        @include('partials.picture', [
                            'src' => 'img/glamping/mattresses01.jpg',
                            'alt' => 'Cama con colchón en carpa dormitorio',
                            'class' => 'img-glamping',
                            'sizes' => '(min-width: 992px) 340px, 50vw',
                        ])
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/bed-02.jpg') }}"
                             alt="Cama simple plegable" class="img-glamping">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/bed-03.jpg') }}"
                             alt="Camas twin en carpa" class="img-glamping">
                    </div>
                    <div class="col-6">
                        @include('partials.picture', [
                            'src' => 'img/glamping/mattresses02.jpg',
                            'alt' => 'Colchones en carpa dormitorio',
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
     3. ACCESORIOS Y DETALLES
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section">
    <div class="container">
        <h2 class="glamp-main-title">Accesorios y Detalles</h2>
        <hr class="glamp-divider">

        <div class="row align-items-center g-5 mb-5">
            {{-- Accesorios de Cama --}}
            <div class="col-lg-5">
                <p class="glamp-sub-title">Accesorios de Cama</p>
                <p class="glamp-text">
                    En nuestro servicio, deseamos que se sientan en la comodidad de un hotel de 5 estrellas en
                    medio de las montañas. Cuidamos al mínimo los detalles que nos permiten ofrecer un servicio
                    de alta calidad, donde nuestros clientes sentirán calidez y comodidad encontrando su hogar
                    lejos del hogar.
                </p>
                <p class="glamp-text mt-2">
                    La ropa de cama que ofrecemos es de la mejor calidad, confeccionada en material
                    hipoalergénico, garantizando la seguridad y confort de nuestros clientes.
                </p>
                <ul class="check-list mt-3">
                    <li>Protector de colchón</li>
                    <li>Sábanas hoteleras</li>
                    <li>Cobertor polar de cama</li>
                    <li>Cobertor de plumas</li>
                    <li>Almohadas hoteleras y cojines decorativos</li>
                </ul>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-12">
                        @include('partials.picture', [
                            'src' => 'img/glamping/accessories.jpg',
                            'alt' => 'Cama con ropa de cama hotelera dentro de la carpa',
                            'class' => 'img-fluid rounded-3',
                            'sizes' => '(min-width: 992px) 700px, 100vw',
                        ])
                    </div>
                </div>
            </div>
        </div>

        {{-- Calefacción + Bolsas de agua + Decoración --}}
        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="card icon-card icon-card--media p-4">
                    <div class="icon-wrap"><i class="fas fa-fire"></i></div>
                    <p class="glamp-sub-title">Calefacción</p>
                    <p class="glamp-text small">
                        Para las noches frías en las montañas, contamos con calefacción catalítica a gas, la cual
                        es muy segura y efectiva, brindando la calidez necesaria para disfrutar de nuestro sueño
                        y descanso.
                    </p>
                    <div class="icon-card-media icon-card-media--video">
                        <div class="icon-card-video">
                            @include('partials.youtube', ['id' => '1tRMSRX11Rg', 'title' => 'Calefacción catalítica a gas dentro de una carpa de Pachatusantrek', 'play' => 'Reproducir video'])
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card icon-card icon-card--media p-4">
                    <div class="icon-wrap"><i class="fas fa-tint"></i></div>
                    <p class="glamp-sub-title">Bolsas con Agua Caliente</p>
                    <p class="glamp-text small">
                        Como una forma de engreír a nuestros caminantes, les brindamos este complemento de bolsas
                        con agua caliente para descansar mejor en una noche fría. Cuentan con tapas selladas y
                        protector de polar para evitar quemaduras.
                    </p>
                    <div class="icon-card-media">
                        @include('partials.picture', [
                            'src' => 'img/glamping/water-bags.jpg',
                            'alt' => 'Bolsas de agua caliente con fundas tejidas sobre la cama',
                            'sizes' => '(min-width: 1200px) 370px, (min-width: 768px) 33vw, 100vw',
                        ])
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card icon-card icon-card--media p-4">
                    <div class="icon-wrap"><i class="fas fa-home"></i></div>
                    <p class="glamp-sub-title">Decoración en Carpa Dormitorio</p>
                    <p class="glamp-text small">
                        Para mayor comodidad, cada carpa cuenta con inmobiliario básico como mesa de noche y
                        alfombra, brindando calidez en este espacio. Ofrecemos pantuflas nuevas para cada cliente
                        e iluminación con lámparas solares.
                    </p>
                    <div class="icon-card-media">
                        @include('partials.picture', [
                            'src' => 'img/glamping/tent-decoration.jpg',
                            'alt' => 'Espejo, velas y flores decorando la carpa dormitorio',
                            'sizes' => '(min-width: 1200px) 370px, (min-width: 768px) 33vw, 100vw',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     4. SERVICIO DE MASAJE
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section glamp-section-alt" id="masajes">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="glamp-main-title">Servicio de Masaje</h2>
                <hr class="glamp-divider">
                <p class="glamp-text">
                    Pachatusantrek te ofrece la mejor comodidad y servicio. Es por eso que nuestro
                    <strong>servicio de lujo</strong> incluye una sesión de masaje de <strong>30 minutos</strong>
                    después de haber disfrutado de una ducha caliente, todas las noches de campamento.
                </p>
                <p class="glamp-text mt-3">
                    Las manos expertas de nuestras masajistas aliviarán cualquier dolor muscular y te ayudarán
                    a seguir caminando con mucha más energía y vitalidad.
                </p>
                <ul class="check-list mt-3">
                    <li>Sesión de masaje profesional de 30 minutos cada noche</li>
                    <li>Después de la ducha caliente — completamente revitalizador</li>
                    <li>Alivia el dolor muscular del trekking</li>
                    <li>Aceites esenciales y aromaterapia andina</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="massage-shorts">
                    <figure class="massage-short">
                        <div class="massage-short__frame">
                            @include('partials.youtube', [
                                'id' => 'bqLd_t4Kf0Y',
                                'title' => 'Carpa de masajes de Pachatusantrek en el campamento',
                                'play' => 'Reproducir video',
                            ])
                        </div>
                    </figure>
                    <figure class="massage-short">
                        <div class="massage-short__frame">
                            @include('partials.youtube', [
                                'id' => '1eBWYLB1AhI',
                                'title' => 'Sesión de masaje después de un día de caminata',
                                'play' => 'Reproducir video',
                            ])
                        </div>
                    </figure>
                </div>
            </div>
        </div>

        {{-- Video destacado de masajes --}}
        <div class="tent-video-feature mt-5">
            <div class="tent-video-frame">
                @include('partials.youtube', [
                    'id' => 't2j5sKDEsxk',
                    'title' => 'Servicio de masajes de Pachatusantrek en los Andes',
                    'play' => 'Reproducir video',
                ])
            </div>
            <div class="tent-video-feature__body">
                <span class="tent-video-feature__eyebrow"><i class="fa-solid fa-circle-play"></i> Video</span>
                <h3>El cierre perfecto de cada día de caminata</h3>
                <p>Después de la ducha caliente, nuestra carpa de masajes te espera: un espacio cálido y tranquilo
                    donde manos expertas ayudan a recuperar tus músculos para empezar el día siguiente con energía.</p>
                <ul class="tent-video-feature__specs">
                    <li><i class="fa-regular fa-clock"></i> Sesión de 30 minutos</li>
                    <li><i class="fa-solid fa-shower"></i> Después de la ducha caliente</li>
                    <li><i class="fa-solid fa-moon"></i> Todas las noches de campamento</li>
                </ul>
            </div>
        </div>

        {{-- Galería de masajes: las fotos se leen de public/img/glamping/masajes/masaje-01.jpg … masaje-10.jpg --}}
        @php
            $massageLayout = ['big', '', 'tall', '', 'tall', '', 'tall', '', '', ''];
        @endphp
        <div class="massage-gallery-head">
            <h3>Momentos de relajación en el campamento</h3>
            <p>Nuestro servicio de masajes en la ruta</p>
        </div>
        <div class="massage-collage">
            @foreach ($massageLayout as $i => $size)
                @php $n = $i + 1; $file = sprintf('img/glamping/masajes/masaje-%02d.jpg', $n); @endphp
                <figure class="massage-collage__item {{ $size ? 'massage-collage__item--' . $size : '' }}">
                    @if (file_exists(public_path($file)))
                        @include('partials.picture', [
                            'src' => $file,
                            'alt' => "Servicio de masajes de Pachatusantrek, foto {$n}",
                            'sizes' => $size === 'big' ? '(min-width: 768px) 50vw, 100vw' : '(min-width: 768px) 25vw, 50vw',
                        ])
                    @else
                        <div class="massage-collage__placeholder">
                            <i class="fa-regular fa-image"></i>
                            <span>Foto {{ sprintf('%02d', $i + 1) }}</span>
                        </div>
                    @endif
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     SERVICIO DE SAUNA
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section sauna-section" id="sauna">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <h2 class="glamp-main-title">Servicio de Sauna</h2>
                <hr class="glamp-divider">
                <span class="sauna-note"><i class="fa-solid fa-route"></i> Solo en rutas alternas seleccionadas —
                    consultar</span>
                <p class="glamp-text mt-3">
                    Pachatusantrek te regala un momento de bienestar en plena montaña: solo en rutas alternas
                    seleccionadas (consultar), disfruta de nuestro exclusivo servicio de carpa sauna.
                </p>
                <p class="glamp-text mt-3">
                    Después de una larga jornada de caminata entre paisajes andinos, déjate consentir: una ducha
                    caliente que renueva tu energía, una sauna reconfortante rodeada de naturaleza y un masaje
                    relajante que libera cada músculo. Y para cerrar el día, saborea una comida gourmet, fresca y
                    preparada con cariño. ¡Vive la aventura y date un merecido descanso!
                </p>
                <ol class="sauna-ritual" aria-label="Tu tarde en el campamento">
                    <li><i class="fa-solid fa-shower"></i><span>Ducha caliente</span></li>
                    <li><i class="fa-solid fa-temperature-high"></i><span>Sauna</span></li>
                    <li><i class="fa-solid fa-spa"></i><span>Masaje</span></li>
                    <li><i class="fa-solid fa-utensils"></i><span>Comida gourmet</span></li>
                </ol>
            </div>
            <div class="col-lg-7">
                <div class="video-frame-wide">
                    @include('partials.youtube', [
                        'id' => 'pbeiDsnMkxo',
                        'title' => 'Carpa sauna de Pachatusantrek en los Andes',
                        'play' => 'Reproducir video',
                        'wide' => true,
                    ])
                </div>
            </div>
        </div>

        <div class="sauna-gallery">
            @foreach ([
                ['img/glamping/sauna-01.jpg', 'Carpa sauna en un campamento de Pachatusantrek'],
                ['img/glamping/sauna-02.jpg', 'Entrada de la carpa sauna en medio de la naturaleza'],
                ['img/glamping/sauna-03.jpg', 'Estufa con piedras calientes dentro de la carpa sauna'],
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
     5. CARPAS BAÑO
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section">
    <div class="container">
        <h2 class="glamp-main-title">Carpas Baño</h2>
        <hr class="glamp-divider">

        {{-- Carpa Baño --}}
        <div class="row align-items-start g-5 mb-5">
            <div class="col-lg-5">
                <p class="glamp-sub-title">Carpa Baño — The Pett · Cleanwaste · Thetford</p>
                <p class="glamp-text">
                    Desarrollando nuestra actividad bajo estándares internacionales de ecoturismo, Pachatusantrek
                    utiliza las ya famosas carpas baño <strong>"The Pett"</strong> (Carpa Baño Ambiental Portátil).
                </p>
                <p class="glamp-text mt-3">
                    Los sanitarios son de la marca <strong>Thetford</strong>, demostrando ser amigables con el
                    medio ambiente, ya que este sistema no utiliza químicos, solo un sistema de flujo de agua.
                    Esta carpa viene con una "silla de baño", que brinda comodidad e higiene al usuario.
                </p>
                <p class="glamp-text mt-3">
                    Nuestros inodoros portátiles son ecológicos y funcionan con agua corriente, dejando de lado
                    las incómodas bolsas biodegradables y los coagulantes que son dañinos para el medio ambiente.
                    Todos los baños cuentan con ambientadores de ricos aromas permanentemente.
                </p>
                <ul class="check-list mt-3">
                    <li>Sin químicos — solo sistema de flujo de agua</li>
                    <li>Personal capacitado maneja los residuos de forma higiénica</li>
                    <li>Residuos desechados al sistema de aguas servidas</li>
                    <li>Ambientador permanente</li>
                </ul>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/carpa-de-banio-1.webp') }}"
                             alt="Interior carpa baño" class="img-glamping">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/carpa-de-banio-2.webp') }}"
                             alt="Sanitario portátil ecológico" class="img-glamping">
                    </div>
                    <div class="col-12">
                        <img src="{{ asset('img/glamping/carpa-de-banio-3.webp') }}"
                             alt="Manejo de residuos carpa baño" class="img-glamping">
                    </div>
                </div>
            </div>
        </div>

        {{-- Cita de compromiso ambiental --}}
        <div class="glamp-quote rounded-4 mb-5">
            <p>"Como empresa certificada en Turismo Sostenible, nos comprometemos a desarrollar nuestras actividades
            de la forma más respetuosa con el medio ambiente, minimizando el impacto ambiental. La implantación y
            gestión de nuestros servicios higiénicos garantizan la responsabilidad con el medio ambiente, el confort
            e higiene del usuario, y la máxima seguridad en la gestión de residuos."</p>
        </div>

        {{-- Accesorios en el baño + Carpa Ducha --}}
        <div class="row align-items-center g-5">
            <div class="col-lg-12">
                <p class="glamp-sub-title">Accesorios en el Baño</p>
                <p class="glamp-text">
                    En la mesa auxiliar encontrarán un espejo y los productos de higiene personal que proveemos
                    a nuestros clientes, como papel higiénico y alcohol en gel desinfectante, son de la mejor
                    calidad; proveyendo higiene y comodidad en este servicio.
                </p>

                <p class="glamp-sub-title mt-4">Carpa Ducha</p>
                <p class="glamp-text">
                    No hay nada más reconfortante que una ducha caliente después de un día de caminata, luego
                    de ver paisajes y vivir momentos inolvidables. Nuestro servicio ofrece una
                    <strong>ducha caliente en base a energía solar</strong> en una carpa con piso, amplia y
                    cómoda.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     6. DUCHA SOLAR + KIT BIODEGRADABLE
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section glamp-section-alt">
    <div class="container">
        <h2 class="glamp-main-title">Accesorios y Detalles</h2>
        <hr class="glamp-divider">
        <div class="row align-items-start g-5">
            <div class="col-lg-6">
                <p class="glamp-sub-title">Ducha Solar a Presión</p>
                <p class="glamp-text">
                    <strong>Nemo Helio LX</strong> es una ducha portátil a pedal que, al accionarlo, proporciona
                    una considerable presión de agua; permitiendo una agradable y reconfortante ducha caliente.
                    Es ideal el poder tomar una ducha caliente al finalizar una jornada de caminata en las
                    montañas… como en casa.
                </p>
            </div>
            <div class="col-lg-6">
                <p class="glamp-sub-title">Kit Biodegradable de Aseo</p>
                <p class="glamp-text">
                    Ofrecemos un kit de aseo personal que contiene: jabón líquido, jabón en barra, champú, crema
                    de cuerpo, repelente de insectos, bálsamo labial, aceite esencial y toallitas individuales.
                </p>
                <p class="glamp-text mt-3">
                    Estos productos son <strong>biodegradables</strong> y elaborados con hierbas y plantas
                    aromáticas de los Andes. Toda una experiencia andina que llevarás a flor de piel. De esta
                    manera nuestros caminantes colaboran con el cuidado del medio ambiente, evitando productos
                    químicos que puedan dañar las montañas.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     7. CARPAS COMEDOR
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section">
    <div class="container">
        <h2 class="glamp-main-title">Carpas Comedor</h2>
        <hr class="glamp-divider">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <p class="glamp-sub-title">Carpas Comedor — Eureka · Cooper Canyon &amp; Titan</p>
                <p class="glamp-text">
                    Hemos escogido la marca <strong>Eureka</strong> en los modelos Cooper Canyon de capacidades
                    de 04, 06 y 12 personas; y en el modelo Titan para 08 personas.
                </p>
                <p class="glamp-text mt-3">
                    Espaciosas, de paredes casi verticales, grandes ventanas y puertas; estas carpas nos ofrecen
                    un ambiente fresco y una gran vista durante los desayunos y almuerzos. Calidez y confort
                    durante las noches compartiendo nuestra cena.
                </p>
                <ul class="check-list mt-3">
                    <li>Capacidad de 4 a 12 personas</li>
                    <li>Paredes verticales y grandes ventanas</li>
                    <li>Fresco de día, cálido de noche</li>
                    <li>Vistas panorámicas a la montaña</li>
                </ul>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/comedor-1.webp') }}"
                             alt="Exterior carpa comedor" class="img-glamping">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/comedor-2.webp') }}"
                             alt="Desayuno en las montañas" class="img-glamping">
                    </div>
                    <div class="col-12">
                        <img src="{{ asset('img/glamping/comedor-3.webp') }}"
                             alt="Mesa puesta en carpa comedor" class="img-glamping">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     8. MESAS Y SILLAS
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section glamp-section-alt">
    <div class="container">
        <h2 class="glamp-main-title">Mesas y Sillas</h2>
        <hr class="glamp-divider">
        <div class="row align-items-start g-5">
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/hot-water.jpg') }}" alt="Mesas Travel Chair" class="img-glamping">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/chairs-01.jpg') }}" alt="Silla REI Flex Lite Boss Chair" class="img-glamping">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/charis-02.jpg') }}" alt="Silla doble para lunas de miel" class="img-glamping">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/chairs-03.jpg') }}" alt="Silla doble para lunas de miel" class="img-glamping">
                    </div>
                    <div class="col-12">
                        <img src="{{ asset('img/glamping/chairs-04.jpg') }}" alt="Silla doble para lunas de miel" class="img-glamping">
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <p class="glamp-sub-title">Mesas — Travel Chair</p>
                <p class="glamp-text">
                    Nuestras mesas tienen una excelente estabilidad, lo que nos permite disfrutar de manera
                    segura nuestras comidas. Además, cuentan con patas telescópicas, adaptando la altura a la
                    comodidad de nuestros clientes. La marca <strong>Travel Chair</strong> nos provee de mesas
                    durables y de gran estabilidad en medio de las montañas.
                </p>

                <p class="glamp-sub-title mt-4">Sillas</p>
                <p class="glamp-text">
                    Utilizamos sillas de las marcas <strong>Travel Chair</strong> y <strong>REI Co-Op</strong>,
                    que nos ofrecen mucha comodidad y estabilidad. Los modelos <em>Big Kahuna</em> de 4 patas,
                    posa brazo y respaldar son amplias y muy cómodas para disfrutar de mejor manera los alimentos.
                </p>
                <p class="glamp-text mt-2">
                    En el Camino Inca, utilizamos el modelo <em>REI Flex Lite Boss Chair</em>, una silla ligera
                    de 4 patas que brinda comodidad y estabilidad.
                </p>

                <p class="glamp-sub-title mt-4">Sillas Dobles — Para Lunas de Miel</p>
                <p class="glamp-text">
                    Para los eternos enamorados de la vida y de las actividades al aire libre, ofrecemos esta
                    acogedora silla doble, marca REI, ideal para disfrutar de una tarde llena de recuerdos con
                    esa persona tan especial.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     9. CARPAS COCINA Y ALMACÉN
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h2 class="glamp-main-title">Carpas Cocina</h2>
                <hr class="glamp-divider">
                <p class="glamp-text">
                    Nuestro personal de cocina trabaja en un ambiente cómodo, amplio y seguro, para poder
                    garantizar la preparación de los alimentos de forma higiénica, ordenada y sobre todo segura.
                </p>
                <p class="glamp-text mt-3">
                    Contamos con una carpa cocina donde solo ingresa nuestro personal de cocina (cocineros,
                    asistentes y mozos), debidamente limpios y cumpliendo con todos los estándares de seguridad
                    e inocuidad.
                </p>
                <div class="row g-3 mt-4">
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/cocina-02.jpg') }}" alt="Chef en carpa cocina" class="img-fluid">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/Cocina-03.jpg') }}" alt="Personal de cocina preparando alimentos" class="img-fluid">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="glamp-main-title">Carpas Almacén</h2>
                <hr class="glamp-divider">
                <p class="glamp-text">
                    Dentro de nuestro personal, siempre contamos con un almacenero y con una carpa almacén.
                    El encargado de almacén ordena los productos e ingredientes de las comidas, para facilitar
                    el trabajo del equipo de cocina. De esta forma evitamos la contaminación cruzada de alimentos.
                </p>
                <p class="glamp-text mt-3">
                    Todos los contenedores que utilizamos son <strong>reutilizables y ecológicos</strong>, con
                    bolsas de tela para el transporte de abarrotes y contenedores de plástico para otros insumos,
                    evitando en todo momento el uso de bolsas de plástico de un solo uso.
                </p>
                <div class="row g-3 mt-4">
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/almacen-01.jpg') }}" alt="Carpa almacén con ingredientes" class="img-fluid">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/almacen-02.jpg') }}" alt="Bolsas de tela reutilizables" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     10. VAJILLA — CUBIERTOS — PRESENTACIÓN EN MESA
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section glamp-section-alt">
    <div class="container">
        <h2 class="glamp-main-title">Vajilla — Cubiertos — Presentación en Mesa</h2>
        <hr class="glamp-divider">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <p class="glamp-text">
                    Nuestra vajilla es hotelera, de la marca estadounidense <strong>Corelle</strong>, de la línea
                    <em>"Corelle® Square™ Pure White"</em>, una vajilla de cerámica resistente a caídas y con una
                    presentación muy agradable.
                </p>
                <p class="glamp-text mt-3">
                    Complementamos nuestras vajillas con <strong>decoración en madera y bamboo</strong>, la misma
                    que le da una presentación agradable y familiar a nuestra mesa.
                </p>
                <p class="glamp-text mt-3">
                    Utilizamos <strong>servilletas de tela</strong>, para evitar generar desechos y para
                    garantizar una mejor presentación. Contamos con un menú para el desayuno presentado en
                    una linda carta hecha de madera.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/gatering-01.jpg') }}" alt="Mesa servida en carpa comedor"
                             class="img-fluid">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/gatering-02.jpg') }}" alt="Detalle vajilla Corelle"
                             class="img-fluid">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/gatering-03.jpg') }}" alt="Plato principal gourmet"
                             class="img-fluid">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/gatering-04.jpg') }}" alt="Postre andino"
                             class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     11. SNACKS + PURIFICACIÓN DE AGUA
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="glamp-main-title">Snacks</h2>
                <hr class="glamp-divider">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/snack-01.jpg') }}" alt="Deliciosos snacks para la caminata"
                             class="img-fluid">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/snack-02.jpg') }}" alt="Deliciosos snacks para la caminata"
                             class="img-fluid">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="glamp-main-title">Purificación de Agua</h2>
                <hr class="glamp-divider">
                <p class="glamp-text">
                    Este delicado proceso se lo confiamos a la prestigiosa marca de filtros de agua para
                    actividades al aire libre, <strong>Katadyn</strong>. Estos filtros por gravedad son rápidos
                    y eliminan toda posible contaminación del líquido elemento. Nuestra hidratación está asegurada.
                </p>
                {{--  <div class="row g-3 mt-3">
                    <div class="col-6">
                        <div class="img-placeholder img-placeholder-tall">[ Filtro por gravedad Katadyn ]</div>
                    </div>
                    <div class="col-6">
                        <div class="img-placeholder img-placeholder-tall">[ Filtración de agua en campo ]</div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     12. SERVICIOS DE SEGURIDAD PARA PASAJEROS
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section glamp-section-alt">
    <div class="container">
        <h2 class="glamp-main-title">Servicios de Seguridad para Pasajeros</h2>
        <hr class="glamp-divider">
        <p class="glamp-text mb-5" style="max-width:700px;">
            La seguridad de nuestros caminantes es un objetivo de permanente atención para nuestra organización.
            El cumplimiento de este objetivo demanda prestar los siguientes servicios:
        </p>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="security-card">
                    <h5><i class="fas fa-user-shield me-2 text-primary"></i> Guías Altamente Calificados</h5>
                    <p class="glamp-text small">
                        Guías turísticos profesionales especializados en caminatas, con la capacitación idónea para
                        el desarrollo de esta actividad. Nuestros guías son calificados en
                        <strong>Primeros Auxilios en zonas remotas</strong>.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="security-card">
                    <h5><i class="fas fa-first-aid me-2 text-primary"></i> Botiquín de Primeros Auxilios</h5>
                    <p class="glamp-text small">
                        Nuestro botiquín de Primeros Auxilios está diseñado y equipado bajo la asesoría de la
                        <strong>Clínica O2</strong>, para enfrentar cualquier incidente en zonas remotas.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="security-card">
                    <h5><i class="fas fa-wind me-2 text-primary"></i> Balón de Oxígeno</h5>
                    <p class="glamp-text small">
                        El guía siempre es responsable del traslado y uso de un balón de oxígeno medicinal para
                        ser suministrado profesionalmente a quien lo necesite en caso de problemas respiratorios.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="security-card">
                    <h5><i class="fas fa-map-marker-alt me-2 text-primary"></i> GPS — Geoposicionamiento Satelital</h5>
                    <p class="glamp-text small">
                        Equipo <strong>Garmin</strong> que determina la ubicación exacta del usuario para
                        transmitirla al equipo de rescate en caso de necesitarse la evacuación de un accidentado.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6">
                <div class="security-card">
                    <h5><i class="fas fa-hospital me-2 text-primary"></i> Convenio Pachatusantrek SAC — Clínica O2</h5>
                    <p class="glamp-text small">
                        Tenemos un convenio de asistencia médica y rescate terrestre y aéreo con la Clínica O2,
                        con sedes en Aguas Calientes (Machu Picchu), Yanahuara (Valle Sagrado) y la ciudad de
                        Cusco. El convenio también considera la asignación de un médico de cabecera a cargo de
                        cualquier consulta médica necesaria durante nuestras caminatas.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6">
                <div class="security-card">
                    <h5><i class="fas fa-satellite-dish me-2 text-primary"></i> Teléfono Satelital</h5>
                    <p class="glamp-text small">
                        Pachatusantrek SAC utiliza última tecnología en comunicación satelital. Nuestros teléfonos
                        <strong>Iridium Xtreme</strong> garantizan la comunicación desde zonas remotas en caso de
                        algún suceso de emergencia durante la caminata — importante línea con nuestro médico de
                        cabecera y nuestra oficina de operaciones.
                    </p>
                </div>
            </div>
        </div>

        {{-- Imágenes de seguridad --}}
        {{-- <div class="row g-3 mt-5">
            <div class="col-md-4">
                <div class="img-placeholder">[ Guía con el grupo en Machu Picchu ]</div>
            </div>
            <div class="col-md-4">
                <div class="img-placeholder">[ Clínica O2 — Unidad de cuidados intensivos ]</div>
            </div>
            <div class="col-md-4">
                <div class="img-placeholder">[ Teléfono satelital Iridium Xtreme ]</div>
            </div>
        </div> --}}
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     13. PORTEADORES — CAMINO INCA
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section">
    <div class="container">
        <h2 class="glamp-main-title">Porteadores — Camino Inca</h2>
        <hr class="glamp-divider">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <p class="glamp-sub-title">Antecedentes</p>
                <p class="glamp-text">
                    El estado peruano protege el Santuario Histórico de Machu Picchu desde la perspectiva
                    cultural, por medio del Ministerio de Cultura; ambiental a través del Ministerio del Ambiente
                    y social bajo el control del Ministerio de Trabajo. Estas instituciones son las que regulan
                    la actividad turística dentro del <strong>Santuario Histórico Machu Picchu (SHMP)</strong>.
                </p>

                <p class="glamp-sub-title mt-4">Nuestras Actividades en el Santuario Histórico de Machu Picchu</p>
                <p class="glamp-text">
                    Para Pachatusantrek S.A.C., es de suprema importancia el respeto a la persona-trabajador,
                    a las leyes que rigen en nuestro país y a la calidad del servicio que prestamos. El
                    reglamento del SHMP establece la prohibición del uso de acémilas en el Camino Inca.
                    <strong>Solo está permitido el trabajo de los porteadores.</strong>
                </p>
            </div>
            <div class="col-lg-6">
                <p class="glamp-sub-title">Ley del Porteador — Límites de Peso</p>
                <p class="glamp-text">
                    La Ley del Porteador establece limitaciones en el peso y carga para el desarrollo de esta
                    actividad:
                </p>
                <ul class="check-list mt-2">
                    <li>Peso máximo por porteador: <strong>20 kg / 44 lb</strong></li>
                    <li>Peso permitido por caminante: <strong>5 kg / 11 lb</strong> (incluye bolsa de dormir)</li>
                    <li>El exceso de peso puede ser llevado por el caminante en su day pack</li>
                </ul>
                <p class="glamp-text mt-3">
                    Siguiendo la Ley del Porteador, Pachatusantrek provee a los porteadores todo el equipo
                    necesario para realizar su trabajo de la mejor manera.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     14. EQUIPO DE CAMINATA PARA PERSONAL DE CAMPO
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section glamp-section-alt">
    <div class="container">
        <h2 class="glamp-main-title">Equipo de Caminata para Personal de Campo</h2>
        <hr class="glamp-divider">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <p class="glamp-text">
                    Siguiendo la Ley del Porteador, Pachatusantrek SAC provee a los porteadores el equipo
                    necesario para que puedan desarrollar su trabajo de la mejor manera. Este equipo exigido por
                    la ley consta de:
                </p>
                <div class="row mt-4 g-3">
                    <div class="col-6">
                        <ul class="check-list">
                            <li>Carpas</li>
                            <li>Zapatos de trekking</li>
                            <li>Mochilas reforzadas</li>
                            <li>Casaca de polar</li>
                            <li>Faja lumbar</li>
                            <li>Colchoneta de espuma</li>
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="check-list">
                            <li>Bolsa de dormir</li>
                            <li>Linterna</li>
                            <li>Cantimplora para agua</li>
                            <li>Uniforme de trabajo</li>
                            <li>Casaca de lluvia y poncho</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/campamento-glamping.webp') }}"
                             alt="Campamento Pachatusantrek" class="img-glamping">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('img/glamping/foto01.webp') }}"
                             alt="Personal de campo en el Camino Inca" class="img-glamping">
                    </div>
                    <div class="col-12">
                        <img src="{{ asset('img/glamping/campamento-01.png') }}"
                             alt="Equipo completo en campamento" class="img-glamping">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     15. NUESTROS COLABORADORES EN CAMPO
═══════════════════════════════════════════════════════════ --}}
<section class="glamp-section">
    <div class="container">
        <h2 class="glamp-main-title">Nuestros Colaboradores en Campo</h2>
        <hr class="glamp-divider">
        <div class="row g-4 justify-content-center">
            <div class="col-sm-6 col-lg-4">
                <div class="staff-card">
                    <div class="staff-img-wrap">
                        <img src="{{ asset('img/glamping/Cocina-03.jpg') }}" class="img-fluid">
                    </div>
                    <div class="p-3 text-center">
                        <p class="glamp-sub-title mb-0">Chef</p>
                        <p class="small text-muted">Cocina gourmet en las montañas</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="staff-card">
                    <div class="staff-img-wrap">
                        <img src="{{ asset('img/glamping/equipo-de-campamento-pachatusantrek.webp') }}" class="img-fluid">
                    </div>
                    <div class="p-3 text-center">
                        <p class="glamp-sub-title mb-0">Mozo</p>
                        <p class="small text-muted">Servicio profesional en campo</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="staff-card">
                    <div class="staff-img-wrap">
                        <img src="{{ asset('img/staff/about-us-pachatusan.jpg') }}" class="img-fluid">
                    </div>
                    <div class="p-3 text-center">
                        <p class="glamp-sub-title mb-0">Porteadores &amp; Asistentes en Campo</p>
                        <p class="small text-muted">El pilar de cada expedición</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cita de cierre --}}
        <div class="glamp-quote rounded-4 mt-5">
            <p>"Con la protección de la Pachamama y el permiso de los Apus"</p>
        </div>
    </div>
</section>

@endsection
