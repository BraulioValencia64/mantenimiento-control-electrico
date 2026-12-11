<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#000000">

        <title>Mantenimiento y Control Eléctrico S.A.C.</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Styles -->
        <style>
            /*! tailwindcss v4.0.14 | MIT License | https://tailwindcss.com */
        </style>

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/home.css', 'resources/js/home.js'])
        @endif
    </head>
    <body>
        <div class="header-container" id="banner-container"
             data-banner-url="{{ Vite::asset('resources/images/banner.png') }}">
        </div>

    <main class="info-sections">
    <section class="info-block technical-files">
        <div class="info-block-icon" aria-hidden="true">🛅</div>
        <h3>Elaboración y actualización de expedientes técnicos</h3>
        <ul>
            <li>Elaboración de plan de contingencia y/o seguridad</li>
            <li>Cálculo de aforo</li>
            <li>Certificados de equipos de seguridad local</li>
            <li>Planos de electricidad, de evacuación y señalética</li>
            <li>Certificado y protocolos de puesta a tierra</li>
        </ul>
    </section>

    <section class="info-block renewal-benefits">
        <div class="info-block-icon" aria-hidden="true">💥</div>
        <h3>Beneficios de renovar a tiempo</h3>
        <ul>
            <li>Cumplimiento de regulaciones.</li>
            <li>Protección ante posibles contingencias.</li>
            <li>Confianza y tranquilidad para tu equipo y clientes.</li>
        </ul>
    </section>

    <section class="info-block info-block--wide info-block--alert civil-defense">
        <div class="info-block-icon" aria-hidden="true">🛡️</div>
        <h3>¿No pasaste tu inspección de Defensa Civil?</h3>
        <p class="section-title">Te ayudamos a levantar todas las observaciones. Solucionamos de inmediato:</p>
        <ul class="info-block-list--cols">
            <li>Tableros eléctricos</li>
            <li>Sistemas contra incendio</li>
            <li>Planos y señalización</li>
        </ul>
    </section>

<!-- <div class="afiche">
    <div class="content">
        <h2 style="grid-column: span 2; text-align: center; margin: 0; font-size: 1em; font-weight: 600;">SOLUCIONAMOS DE INMEDIATO:</h2>
        <div class="service-item">
            <img src="https://via.placeholder.com/50/2b70b3/fff?text=⚡" alt="Tableros eléctricos">
            <span>TABLEROS<br>ELÉCTRICOS</span>
        </div>
        <div class="service-item">
            <img src="https://via.placeholder.com/50/2b70b3/fff?text=🧯" alt="Extintor">
            <span>SISTEMAS<br>CONTRA<br>INCENDIO</span>
        </div>
        <div class="service-item">
            <img src="https://via.placeholder.com/50/2b70b3/fff?text=🏃‍♂️" alt="Señal de salida">
            <span>PLANOS Y<br>SEÑALIZACIÓN</span>
        </div>
    </div> -->
<!--     <div class="qualities">
        <div class="quality-item">
            <span class="checkmark">✔</span> CUMPLIMIENTO 100% NORMATIVO
        </div>
        <div class="quality-item">
            <span class="checkmark">✔</span> CERTIFICADO PARA APROBACIÓN<br>DE DEFENSA CIVIL
        </div>
    </div> -->

    <section class="info-block info-block--wide services">
        <div class="info-block-icon" aria-hidden="true">⚡</div>
        <h3>Servicios profesionales</h3>
        <ul class="info-block-list--cols">
            <li>Instalaciones y mantenimiento de tableros eléctricos</li>
            <li>Pozos a tierra certificados</li>
            <li>Sistemas eléctricos</li>
            <li>Equipos de medición calibrados</li>
            <li>Servicio técnico con respaldo</li>
            <li>Atención en toda Arequipa</li>
            <li>Proyectos eléctricos comerciales, industriales y residenciales</li>
            <li>Certificados y pruebas eléctricas</li>
            <li>Instalación de alarmas contra incendio y pozos a tierra</li>
        </ul>
    </section>

    <section class="info-block info-block--wide electrical-systems-grounding">
        <div class="info-block-icon" aria-hidden="true">🛠️</div>
        <h3>Elaboración de pozos a tierra</h3>
        <ul class="info-block-list--cols">
            <li>Construcción - Instalación</li>
            <li>Mantenimiento y Reactivación</li>
            <li>Certificación - Protocolos de Medición</li>
            <li>Firmado por un Ing. Eléctrico colegiado y habilitado</li>
            <li>Consulte sin compromiso</li>
        </ul>
    </section>
    </main>

    <footer class="contact-footer">
        <h3>CONTÁCTANOS HOY:</h3>
        <div class="contact-columns">
            <div class="contact-col">
                <p><a href="https://wa.me/51932040622" target="_blank" rel="noopener noreferrer" class="whatsapp-link">📞 932 040 622</a></p>
                <p><a href="https://wa.me/51918283608" target="_blank" rel="noopener noreferrer" class="whatsapp-link">📞 918 283 608</a></p>
                <p><a href="https://wa.me/51925870800" target="_blank" rel="noopener noreferrer" class="whatsapp-link">📞 925 870 800</a></p>
            </div>
            <div class="contact-col">
                <p class="contact-email"><a href="mailto:info@mantenimientoycontrolelectrico.com">✉️ info@mantenimientoycontrolelectrico.com</a></p>
            </div>
        </div>
        <p class="contact-copyright">&copy; {{ date('Y') }} Mantenimiento y Control Eléctrico S.A.C. Todos los derechos reservados.</p>
    </footer>
    @if (Route::has('login'))
        <div class="h-14.5 hidden lg:block"></div>
    @endif

    @php
        $whatsappNumbers = ['932 040 622', '918 283 608', '925 870 800'];
        $whatsappIconPath = 'M16.004 3C8.832 3 3 8.83 3 16c0 2.293.6 4.533 1.74 6.51L3 29l6.65-1.71A12.94 12.94 0 0 0 16.004 29C23.172 29 29 23.17 29 16S23.172 3 16.004 3zm0 23.6c-2.03 0-4.02-.55-5.75-1.58l-.41-.25-3.95 1.02 1.05-3.85-.27-.42A10.55 10.55 0 0 1 5.4 16c0-5.85 4.76-10.6 10.6-10.6 5.85 0 10.6 4.75 10.6 10.6 0 5.85-4.75 10.6-10.6 10.6zm5.81-7.94c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.18.21-.37.24-.69.08-.32-.16-1.34-.49-2.55-1.57-.94-.84-1.58-1.88-1.76-2.2-.18-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.71-1.71-.97-2.34-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65s1.14 3.07 1.3 3.28c.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.45.21 2 .13.61-.09 1.88-.77 2.14-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37z';
    @endphp
    <div class="whatsapp-float" id="whatsapp-float">
        <div class="whatsapp-float-list" id="whatsapp-float-list">
            @foreach ($whatsappNumbers as $number)
                <a href="https://wa.me/51{{ str_replace(' ', '', $number) }}" target="_blank" rel="noopener noreferrer" class="whatsapp-bubble" aria-label="WhatsApp {{ $number }}">
                    <span class="whatsapp-bubble-icon">
                        <svg viewBox="0 0 32 32" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="{{ $whatsappIconPath }}"/></svg>
                    </span>
                    <span class="whatsapp-bubble-number">{{ $number }}</span>
                </a>
            @endforeach
        </div>
        <button type="button" class="whatsapp-toggle" id="whatsapp-toggle" aria-expanded="false" aria-controls="whatsapp-float-list" aria-label="Contáctanos por WhatsApp">
            <svg class="whatsapp-toggle-open" viewBox="0 0 32 32" width="30" height="30" fill="currentColor" aria-hidden="true"><path d="{{ $whatsappIconPath }}"/></svg>
            <span class="whatsapp-toggle-close" aria-hidden="true">&times;</span>
        </button>
    </div>
    </body>
</html>
