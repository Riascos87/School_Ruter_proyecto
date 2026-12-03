<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>School Route Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('components.loading-overlay')
    <main>
        <section id="inicio" class="sr-hero">
            <nav class="sr-hero-nav">
                <a class="sr-brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/school-route-tracker-logo.jpeg') }}" alt="Logo School Route Tracker">
                    <span>School Route<br><strong>Tracker</strong></span>
                </a>
                <div class="sr-hero-nav-links">
                    <a href="{{ route('home') }}">Inicio</a>
                    <a href="{{ route('register') }}">Registro</a>
                    <a href="{{ route('login') }}">Iniciar sesión</a>
                    <a href="{{ route('password.request') }}">Recuperar acceso</a>
                </div>
            </nav>

            <div class="sr-hero-content">
                <div class="sr-hero-message">
                    <p class="sr-eyebrow">TRANSPORTE ESCOLAR · CONTROL Y BIENESTAR</p>
                    <h1>Cada ruta,<br><span>un viaje seguro.</span></h1>
                    <p class="sr-hero-copy">Conectamos a estudiantes, acudientes, conductores y monitores con una gestión clara de cada recorrido.</p>
                    <div class="sr-hero-actions">
                        <a class="sr-primary" href="{{ route('register') }}">Crear una cuenta <span aria-hidden="true">→</span></a>
                        <a class="sr-quiet" href="{{ auth()->check() ? route('dashboard') : route('login') }}">Ingresar a mi panel</a>
                    </div>
                    <p class="sr-hero-note"><span aria-hidden="true"></span>Un espacio organizado para toda la comunidad escolar</p>
                </div>

                <aside class="sr-route-preview" aria-label="Vista previa de una ruta escolar">
                    <div class="sr-preview-top">
                        <span>RECORRIDO ESCOLAR</span>
                        <span class="sr-live">● Ruta activa</span>
                    </div>
                    <div class="sr-route-map" aria-hidden="true">
                        <span class="sr-map-park park-one"></span>
                        <span class="sr-map-park park-two"></span>
                        <svg class="sr-map-route" viewBox="0 0 500 300" preserveAspectRatio="none">
                            <path d="M66 197 L391 112 Q421 104 432 132 L447 216" />
                        </svg>
                        <span class="sr-stop a"><i></i></span>
                        <span class="sr-stop b"><i></i></span>
                        <span class="sr-stop c"><i></i></span>
                        <span class="sr-map-bus">🚌</span>
                    </div>
                    <div class="sr-route-legend">
                        <div><i class="legend-pickup"></i><span><b>Recogida</b><small>Hogar del estudiante</small></span></div>
                        <div><i class="legend-stops"></i><span><b>Paradas</b><small>Recorrido organizado</small></span></div>
                        <div><i class="legend-destination"></i><span><b>Destino</b><small>Institución educativa</small></span></div>
                    </div>
                    <div class="sr-preview-footer">
                        <span>Información al día</span>
                        <span>School Route Tracker</span>
                    </div>
                </aside>
            </div>
        </section>

        <section id="beneficios" class="sr-section">
            <div class="sr-section-inner">
                <div class="sr-section-title">
                    <p class="sr-eyebrow">UNA PLATAFORMA PARA TODOS</p>
                    <h2>La operación escolar, en una sola ruta</h2>
                    <p>Herramientas coordinadas para facilitar el transporte desde la inscripción hasta la llegada.</p>
                </div>
                <div class="sr-benefits">
                    <article class="sr-benefit">
                        <span class="sr-number">01</span>
                        <h3>Rutas organizadas</h3>
                        <p>Administra conductores, monitores, recorridos y asignaciones desde un panel unificado.</p>
                    </article>
                    <article class="sr-benefit">
                        <span class="sr-number">02</span>
                        <h3>Asistencia visible</h3>
                        <p>Registra presentes y ausentes por ruta para mantener el seguimiento de cada jornada.</p>
                    </article>
                    <article class="sr-benefit">
                        <span class="sr-number">03</span>
                        <h3>Comunicación directa</h3>
                        <p>Recibe solicitudes y novedades de la comunidad escolar en un solo lugar.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="como-funciona" class="sr-section sr-section-alt">
            <div class="sr-section-inner">
                <div class="sr-section-title">
                    <p class="sr-eyebrow">FÁCIL PARA EMPEZAR</p>
                    <h2>Tu comunidad, conectada en tres pasos</h2>
                </div>
                <div class="sr-steps">
                    <article class="sr-step">
                        <span class="sr-step-number">1</span>
                        <span><b>Registra tus datos</b><small>Elige tu perfil y completa la información necesaria.</small></span>
                    </article>
                    <article class="sr-step">
                        <span class="sr-step-number">2</span>
                        <span><b>Envía tu solicitud</b><small>Pide una ruta, un monitor o el servicio que necesitas.</small></span>
                    </article>
                    <article class="sr-step">
                        <span class="sr-step-number">3</span>
                        <span><b>Consulta tu panel</b><small>Revisa asignaciones, recorridos y novedades.</small></span>
                    </article>
                </div>
            </div>
        </section>

        <section class="sr-cta">
            <p class="sr-cta-eyebrow">SCHOOL ROUTE TRACKER</p>
            <h2>El próximo viaje comienza aquí.</h2>
            <p>Accede a una experiencia de transporte escolar más organizada.</p>
            <a class="sr-primary" href="{{ auth()->check() ? route('dashboard') : route('register') }}">Comenzar registro <span aria-hidden="true">→</span></a>
        </section>
        @include('layouts.footer')
    </main>
</body>
</html>
