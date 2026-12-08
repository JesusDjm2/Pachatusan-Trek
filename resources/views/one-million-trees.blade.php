@extends('layouts.admin')
@section('metas')
    <meta name="description"
        content="Pachatusantrek donates one tree planted in the Historic Sanctuary of Machu Picchu for every traveler who books with us, as part of SERNANP's «One Million Trees for Machu Picchu» project.">
@endsection
@section('contenido')
    <section class="banner-social banner-reforestacion">
        <div class="banner-content">
            <h1>One Million Trees for Machu Picchu</h1>
            <h5>One tree planted for every person who travels with us</h5>
            <a href="#empezar" class="scroll-down-btn" aria-label="Read more">
                <i class="fas fa-chevron-down"></i>
                <i class="fas fa-chevron-down additional-arrow"></i>
                <i class="fas fa-chevron-down third-arrow"></i>
            </a>
        </div>
    </section>

    <div class="reforest" id="empezar">
        {{-- Main pledge --}}
        <section class="reforest-section">
            <div class="container">
                <div class="reforest-pledge">
                    <div class="reforest-pledge__icon" aria-hidden="true"><i class="fa-solid fa-seedling"></i></div>
                    <div>
                        <p class="reforest-eyebrow">Our commitment</p>
                        <h2 class="reforest-pledge__title">1 traveler = 1 tree planted</h2>
                        <p>
                            As part of our vision of sustainable tourism, we take part in the reforestation project
                            <strong>«One Million Trees for Machu Picchu»</strong>, led by Peru's National Service of
                            Natural Protected Areas (SERNANP).
                        </p>
                        <p class="mb-0">
                            As part of this commitment, Pachatusantrek SAC will donate one tree planted in the Historic
                            Sanctuary of Machu Picchu for every person who books a trip with us. This way, every booking is
                            linked to a tangible contribution to reforestation.
                        </p>
                    </div>
                </div>
                <div class="reforest-logos">
                    <img src="{{ asset('img/reforestacion/logo-un-millon-de-arboles.jpg') }}"
                        alt="One Million Trees for Machu Picchu logo" width="275" height="183" loading="lazy">
                    <img src="{{ asset('img/reforestacion/logo-peru-por-naturaleza.jpg') }}"
                        alt="Perú por Naturaleza logo" width="337" height="139" loading="lazy">
                </div>
            </div>
        </section>

        {{-- Sanctuary --}}
        <section class="reforest-section reforest-section--alt">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <p class="reforest-eyebrow">Mixed World Heritage Site</p>
                        <h2>Historic Sanctuary of Machu Picchu</h2>
                        <p>
                            The Historic Sanctuary of Machu Picchu was created by the Peruvian State in 1981 to conserve
                            and protect the natural and cultural heritage surrounding the citadel of Machu Picchu. This
                            conservation area covers 37,302 hectares in the district of Machu Picchu, province of
                            Urubamba, Cusco region, and brings together Andean-Amazonian landscapes and cultural
                            expressions. Since before Inca times, this territory has been the setting for human activity
                            and cultural exchange among the different peoples who lived here.
                        </p>
                        <p>
                            On December 9, 1983, UNESCO declared this area a Mixed World Heritage Site, in recognition of
                            its natural and cultural value.
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <img src="{{ asset('img/reforestacion/sernanp-un-millon-de-arboles.jpg') }}"
                            alt="SERNANP park rangers at the One Million Trees for Machu Picchu campaign"
                            class="reforest-img" width="1200" height="800" loading="lazy">
                    </div>
                </div>

                <ul class="reforest-stats">
                    <li><strong>1981</strong><span>Sanctuary created</span></li>
                    <li><strong>37,302 ha</strong><span>Protected area</span></li>
                    <li><strong>1983</strong><span>UNESCO World Heritage</span></li>
                </ul>
            </div>
        </section>

        {{-- Threat: wildfires --}}
        <section class="reforest-section">
            <div class="container">
                <div class="row g-4 align-items-center flex-lg-row-reverse">
                    <div class="col-lg-6">
                        <p class="reforest-eyebrow">The challenge</p>
                        <h2>Wildfires</h2>
                        <p>
                            Wildfires are one of the most serious threats to the sanctuary. Grassland burning, when it gets
                            out of control, can affect large areas and put its natural and cultural heritage at risk. In
                            the face of this challenge, prevention and conservation require a shared responsibility among
                            institutions, local communities, tourism companies and the people who visit this territory.
                        </p>
                        <ul class="reforest-timeline">
                            <li>
                                <span class="reforest-timeline__year">2025</span>
                                A fire destroyed approximately 20 hectares in the Pacaymayo Bajo and Llamacancha sectors.
                            </li>
                            <li>
                                <span class="reforest-timeline__year">Aug 2026</span>
                                A fire on Poques hill affected approximately 2.5 hectares of primary forest.
                            </li>
                        </ul>
                        <p class="mb-0">
                            These examples show how important it is to strengthen prevention efforts and support the
                            recovery of the affected areas.
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <img src="{{ asset('img/reforestacion/guardaparque-plantando.jpg') }}"
                            alt="Park ranger planting a native tree" class="reforest-img reforest-img--tall"
                            width="874" height="1000" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        {{-- Our project --}}
        <section class="reforest-section reforest-section--alt">
            <div class="container">
                <div class="reforest-narrow">
                    <p class="reforest-eyebrow">Regenerative tourism</p>
                    <h2>Our project on the Inca Trail Network</h2>
                    <p>
                        The Peruvian State, through the National Service of Natural Protected Areas (SERNANP), agreed with
                        the tourism sector of the Cusco region to strengthen the formalization of tourism activities in the
                        Historic Sanctuary of Machu Picchu. This commitment includes preparing and presenting projects in
                        order to operate in the sanctuary, especially on the Inca Trail Network.
                    </p>
                    <p>
                        In 2017, Pachatusantrek SAC presented the project <strong>«Development of Sustainable Treks on the
                            Inca Trail Network of the Historic Sanctuary of Machu Picchu»</strong>. With this initiative,
                        we committed to integrating the principles of social, economic and environmental sustainability
                        into both our field operations and our office management.
                    </p>
                    <p>
                        One of the goals of our project is to work as a strategic partner of the Peruvian State, through
                        the institutions that regulate and supervise our activity, and to take part in regional
                        conservation initiatives.
                    </p>
                    <p>
                        This regenerative tourism project includes the reforestation of areas affected by fires, human
                        activity and natural processes such as avalanches and landslides.
                    </p>
                    <p class="mb-0">
                        We see sustainable tourism as a commitment shared with those who travel with us, local communities
                        and our team. We seek to protect the environment, respect cultural heritage and generate resources
                        that allow us to maintain and improve the quality of our service, contribute to the well-being of
                        everyone involved and continue our environmental projects in the sanctuary.
                    </p>
                </div>

                <div class="reforest-gallery">
                    <figure>
                        <img src="{{ asset('img/reforestacion/plantones-vivero.jpg') }}" alt="Native seedlings in the nursery"
                            width="760" height="507" loading="lazy">
                        <figcaption>Native seedlings</figcaption>
                    </figure>
                    <figure>
                        <img src="{{ asset('img/reforestacion/compostaje-sernanp.jpg') }}"
                            alt="Preparing compost for reforestation" width="1200" height="800" loading="lazy">
                        <figcaption>Preparing the soil</figcaption>
                    </figure>
                    <figure>
                        <img src="{{ asset('img/reforestacion/plantacion-voluntarios.jpg') }}"
                            alt="Planting native trees" width="640" height="480" loading="lazy">
                        <figcaption>Planting in the field</figcaption>
                    </figure>
                    <figure>
                        <img src="{{ asset('img/reforestacion/lanzamiento-campana.jpg') }}"
                            alt="Launch of the One Million Trees for Machu Picchu campaign" width="800" height="600"
                            loading="lazy">
                        <figcaption>Campaign launch</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        {{-- Donation certificates --}}
        <section class="reforest-section">
            <div class="container">
                <div class="reforest-narrow text-center">
                    <p class="reforest-eyebrow">Transparency</p>
                    <h2>Our donations</h2>
                    <p>Donation certificates issued by Perú por Naturaleza, SERNANP and Profonanpe.</p>
                </div>
                <div class="reforest-certs">
                    <a href="{{ asset('img/reforestacion/constancia-donacion-2026-10-23.jpg') }}" target="_blank"
                        rel="noopener">
                        <img src="{{ asset('img/reforestacion/constancia-donacion-2026-10-23.jpg') }}"
                            alt="Donation certificate, October 23, 2026" width="1200" height="848" loading="lazy">
                        <span>October 23, 2026</span>
                    </a>
                    <a href="{{ asset('img/reforestacion/constancia-donacion-2026-12-04.jpg') }}" target="_blank"
                        rel="noopener">
                        <img src="{{ asset('img/reforestacion/constancia-donacion-2026-12-04.jpg') }}"
                            alt="Donation certificate, December 4, 2026" width="1200" height="849" loading="lazy">
                        <span>December 4, 2026</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- Call to action --}}
        <section class="reforest-cta">
            <div class="container">
                <div class="reforest-narrow">
                    <h2>Your trip can be part of this effort</h2>
                    <p>
                        By booking with Pachatusantrek, you contribute to reforestation through our commitment to donate one
                        planted tree for every traveler. We also invite you to play an active role during your visit:
                        follow the conservation guidelines, respect the natural and cultural surroundings, and share the
                        purpose of this initiative. Every person counts in building more responsible tourism and leaving a
                        positive legacy for future generations.
                    </p>
                    <p>
                        Thank you to everyone who chooses to travel with purpose and join this conservation commitment.
                        With your help, we can make every visit an opportunity to care for and restore the Historic
                        Sanctuary of Machu Picchu.
                    </p>
                    <div class="reforest-cta__actions">
                        <a href="{{ route('subcategories.show', 'inca-trail-to-machu-picchu') }}" class="btn btn-light btn-lg">See Inca Trail tours</a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">Contact us</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
