@extends('layouts.admines')
@section('metas')
    <meta name="description"
        content="Pachatusantrek dona un árbol plantado en el Santuario Histórico de Machu Picchu por cada viajero que reserva con nosotros. Participamos en «Un millón de árboles para Machu Picchu» del SERNANP.">
@endsection
@section('contenido')
    <section class="banner-social banner-reforestacion">
        <div class="banner-content">
            <h1>Un Millón de Árboles para Machu Picchu</h1>
            <h5>Un árbol plantado por cada persona que viaja con nosotros</h5>
            <a href="#empezar" class="scroll-down-btn" aria-label="Ver más">
                <i class="fas fa-chevron-down"></i>
                <i class="fas fa-chevron-down additional-arrow"></i>
                <i class="fas fa-chevron-down third-arrow"></i>
            </a>
        </div>
    </section>

    <div class="reforest" id="empezar">
        {{-- Compromiso principal --}}
        <section class="reforest-section">
            <div class="container">
                <div class="reforest-pledge">
                    <div class="reforest-pledge__icon" aria-hidden="true"><i class="fa-solid fa-seedling"></i></div>
                    <div>
                        <p class="reforest-eyebrow">Nuestro compromiso</p>
                        <h2 class="reforest-pledge__title">1 viajero = 1 árbol plantado</h2>
                        <p>
                            En el marco de nuestra visión de turismo sostenible, participamos en el proyecto de
                            reforestación <strong>«Un millón de árboles para Machu Picchu»</strong>, liderado por el
                            Servicio Nacional de Áreas Naturales Protegidas (SERNANP).
                        </p>
                        <p class="mb-0">
                            Como parte de este compromiso, Pachatusantrek SAC donará un árbol plantado en el Santuario
                            Histórico de Machu Picchu por cada persona que reserve un viaje con nosotros. Así, cada reserva
                            se vincula con una contribución concreta a la reforestación.
                        </p>
                    </div>
                </div>
                <div class="reforest-logos">
                    <img src="{{ asset('img/reforestacion/logo-un-millon-de-arboles.jpg') }}"
                        alt="Logo Un millón de árboles para Machu Picchu" width="275" height="183" loading="lazy">
                    <img src="{{ asset('img/reforestacion/logo-peru-por-naturaleza.jpg') }}"
                        alt="Logo Perú por Naturaleza" width="337" height="139" loading="lazy">
                </div>
            </div>
        </section>

        {{-- Santuario --}}
        <section class="reforest-section reforest-section--alt">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <p class="reforest-eyebrow">Patrimonio Mundial Mixto</p>
                        <h2>Santuario Histórico de Machu Picchu</h2>
                        <p>
                            El Santuario Histórico de Machu Picchu fue creado por el Estado peruano en 1981 para conservar
                            y proteger el patrimonio natural y cultural que rodea la ciudadela de Machu Picchu. Esta área
                            de conservación abarca 37,302 hectáreas en el distrito de Machu Picchu, provincia de Urubamba,
                            región Cusco, y reúne paisajes y expresiones culturales andino-amazónicas. Desde antes de la
                            época inca, este territorio fue escenario de actividades humanas e intercambios culturales
                            entre los diversos pueblos que lo habitaban.
                        </p>
                        <p>
                            El 9 de diciembre de 1983, la UNESCO declaró esta área Patrimonio Mundial Mixto, en
                            reconocimiento de su valor natural y cultural.
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <img src="{{ asset('img/reforestacion/sernanp-un-millon-de-arboles.jpg') }}"
                            alt="Guardaparques del SERNANP en la campaña Un millón de árboles para Machu Picchu"
                            class="reforest-img" width="1200" height="800" loading="lazy">
                    </div>
                </div>

                <ul class="reforest-stats">
                    <li><strong>1981</strong><span>Creación del santuario</span></li>
                    <li><strong>37,302 ha</strong><span>Área protegida</span></li>
                    <li><strong>1983</strong><span>Patrimonio Mundial UNESCO</span></li>
                </ul>
            </div>
        </section>

        {{-- Amenaza: incendios --}}
        <section class="reforest-section">
            <div class="container">
                <div class="row g-4 align-items-center flex-lg-row-reverse">
                    <div class="col-lg-6">
                        <p class="reforest-eyebrow">El desafío</p>
                        <h2>Los incendios forestales</h2>
                        <p>
                            Los incendios forestales constituyen una de las amenazas más graves para el santuario. Las
                            quemas de pastizales, cuando se salen de control, pueden afectar extensas áreas y poner en
                            riesgo su patrimonio natural y cultural. Frente a este desafío, la prevención y la conservación
                            requieren una responsabilidad compartida entre las instituciones, las comunidades locales, las
                            empresas turísticas y las personas que visitan este territorio.
                        </p>
                        <ul class="reforest-timeline">
                            <li>
                                <span class="reforest-timeline__year">2025</span>
                                Un incendio destruyó aproximadamente 20 hectáreas en los sectores de Pacaymayo Bajo y
                                Llamacancha.
                            </li>
                            <li>
                                <span class="reforest-timeline__year">Ago 2026</span>
                                Un incendio en el cerro Poques afectó aproximadamente 2.5 hectáreas de bosque primario.
                            </li>
                        </ul>
                        <p class="mb-0">
                            Estos ejemplos muestran la importancia de fortalecer las acciones de prevención y apoyar la
                            recuperación de las áreas afectadas.
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <img src="{{ asset('img/reforestacion/guardaparque-plantando.jpg') }}"
                            alt="Guardaparque plantando un árbol nativo" class="reforest-img reforest-img--tall"
                            width="874" height="1000" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        {{-- Nuestro proyecto --}}
        <section class="reforest-section reforest-section--alt">
            <div class="container">
                <div class="reforest-narrow">
                    <p class="reforest-eyebrow">Turismo regenerativo</p>
                    <h2>Nuestro proyecto en la Red de Caminos Inca</h2>
                    <p>
                        El Estado peruano, a través del Servicio Nacional de Áreas Naturales Protegidas (SERNANP), acordó
                        con el sector turístico de la región Cusco fortalecer la formalización de las actividades
                        turísticas en el Santuario Histórico de Machu Picchu. Este compromiso contempla la elaboración y
                        sustentación de proyectos para operar en el santuario, especialmente en la Red de Caminos Inca.
                    </p>
                    <p>
                        En 2017, Pachatusantrek SAC presentó el proyecto <strong>«Desarrollo de Caminatas Sostenibles en
                            la Red de Caminos Inca del Santuario Histórico de Machu Picchu»</strong>. Con esta iniciativa,
                        asumimos el compromiso de integrar los principios de sostenibilidad social, económica y ambiental
                        tanto en nuestras operaciones en campo como en nuestra gestión de oficina.
                    </p>
                    <p>
                        Uno de los objetivos de nuestro proyecto es colaborar como socio estratégico del Estado peruano, a
                        través de las instituciones que regulan y supervisan nuestra actividad, y participar en
                        iniciativas regionales de conservación.
                    </p>
                    <p>
                        Este proyecto de turismo regenerativo contempla la reforestación de áreas afectadas por incendios,
                        actividades humanas y procesos naturales, como avalanchas y deslizamientos de laderas.
                    </p>
                    <p class="mb-0">
                        Entendemos el turismo sostenible como un compromiso compartido con quienes viajan con nosotros,
                        las comunidades locales y nuestro equipo. Buscamos proteger el entorno, respetar el patrimonio
                        cultural y generar recursos que permitan mantener y mejorar la calidad del servicio, contribuir al
                        bienestar de las personas involucradas y dar continuidad a nuestros proyectos ambientales en el
                        santuario.
                    </p>
                </div>

                <div class="reforest-gallery">
                    <figure>
                        <img src="{{ asset('img/reforestacion/plantones-vivero.jpg') }}" alt="Plantones nativos en el vivero"
                            width="760" height="507" loading="lazy">
                        <figcaption>Plantones nativos</figcaption>
                    </figure>
                    <figure>
                        <img src="{{ asset('img/reforestacion/compostaje-sernanp.jpg') }}"
                            alt="Preparación de compost para la reforestación" width="1200" height="800" loading="lazy">
                        <figcaption>Preparación del sustrato</figcaption>
                    </figure>
                    <figure>
                        <img src="{{ asset('img/reforestacion/plantacion-voluntarios.jpg') }}"
                            alt="Plantación de árboles nativos" width="640" height="480" loading="lazy">
                        <figcaption>Plantación en campo</figcaption>
                    </figure>
                    <figure>
                        <img src="{{ asset('img/reforestacion/lanzamiento-campana.jpg') }}"
                            alt="Lanzamiento de la campaña Un millón de árboles para Machu Picchu" width="800"
                            height="600" loading="lazy">
                        <figcaption>Lanzamiento de la campaña</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        {{-- Constancias --}}
        <section class="reforest-section">
            <div class="container">
                <div class="reforest-narrow text-center">
                    <p class="reforest-eyebrow">Transparencia</p>
                    <h2>Nuestras donaciones</h2>
                    <p>Constancias de donación emitidas por Perú por Naturaleza, SERNANP y Profonanpe.</p>
                </div>
                <div class="reforest-certs">
                    <a href="{{ asset('img/reforestacion/constancia-donacion-2026-10-23.jpg') }}" target="_blank"
                        rel="noopener">
                        <img src="{{ asset('img/reforestacion/constancia-donacion-2026-10-23.jpg') }}"
                            alt="Constancia de donación del 23 de octubre de 2026" width="1200" height="848"
                            loading="lazy">
                        <span>23 de octubre de 2026</span>
                    </a>
                    <a href="{{ asset('img/reforestacion/constancia-donacion-2026-12-04.jpg') }}" target="_blank"
                        rel="noopener">
                        <img src="{{ asset('img/reforestacion/constancia-donacion-2026-12-04.jpg') }}"
                            alt="Constancia de donación del 4 de diciembre de 2026" width="1200" height="849"
                            loading="lazy">
                        <span>4 de diciembre de 2026</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- Llamado a la acción --}}
        <section class="reforest-cta">
            <div class="container">
                <div class="reforest-narrow">
                    <h2>Tu viaje puede formar parte de este esfuerzo</h2>
                    <p>
                        Al reservar con Pachatusantrek, contribuyes a la reforestación mediante nuestro compromiso de donar
                        un árbol plantado por cada persona viajera. Te invitamos, además, a asumir un papel activo durante
                        tu visita: seguir las indicaciones de conservación, respetar el entorno natural y cultural, y
                        compartir el propósito de esta iniciativa. Cada persona cuenta para construir un turismo más
                        responsable y dejar un legado positivo a las futuras generaciones.
                    </p>
                    <p>
                        Gracias a quienes eligen viajar con propósito y sumarse a este compromiso de conservación. Con tu
                        colaboración, podemos hacer de cada visita una oportunidad para cuidar y recuperar el Santuario
                        Histórico de Machu Picchu.
                    </p>
                    <div class="reforest-cta__actions">
                        <a href="{{ route('subcategorias.show', 'camino-inca-a-machu-picchu') }}" class="btn btn-light btn-lg">Ver Camino Inca</a>
                        <a href="{{ route('contacto') }}" class="btn btn-outline-light btn-lg">Contáctanos</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
