@extends('layouts.template')
@section('titulo', 'Soporte Tecnico')
@section('contenido')

    <!-- Sección de sliders -->
    <section class="">
        <!-- Carrusel -->
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <ol class="carousel-indicators">
                <li data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></li>
                <li data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></li>
                <li data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="carousel-caption d-none d-md-block">
                        <h1>¡Anúnciate ahora!</h1>
                        <p style="font-size: 30px;">Brindamos la oportunidad de darte un soporte tecnico excelente!</p>
                    </div>
                    <img class="d-block w-100" src="{{ asset('assets/image/slider-1.jpg') }}" alt="Imagen 1">
                </div>
                <div class="carousel-item">
                    <div class="carousel-caption d-none d-md-block">
                        <h1>Tecnología / Soporte Técnico</h1>
                        <p style="font-size: 30px;">Soluciones rápidas, resultados confiables.</p>
                    </div>
                    <img class="d-block w-100" src="{{ asset('assets/image/tecnologia-2.jpg') }}" alt="Imagen 2">
                </div>
                <div class="carousel-item">
                    <div class="carousel-caption d-none d-md-block">
                        <h1>Redes / Internet</h1>
                        <p style="font-size: 30px;">Mejoramos tu WiFi, mejoramos tu día.</p>
                    </div>
                    <img class="d-block w-100" src="{{ asset('assets/image/redes-internet.jpg') }}" alt="Imagen 3">
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </section>

    <!-- Sección categorias destacados -->
    <section id="categoria" class="py-5 text-center bg-light">
        <h2>Categorias</h2>
        <div class="container">
            <div class="row">
                <!-- Categoria 1 -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="{{ asset('assets/image/Categoria1.jpg') }}" class="card-img-top" alt="Categoria 1">
                        <div class="card-body">
                            <h5 class="card-title">COMPUTADORAS</h5>
                            <p class="card-text">El soporte técnico de computadoras se encarga de mantener, reparar y
                                optimizar equipos de escritorio. Incluye instalación y configuración de software,
                                diagnóstico y solución de problemas, mantenimiento preventivo, asistencia al usuario y
                                medidas de seguridad, garantizando que las computadoras funcionen de manera eficiente,
                                confiable y sin interrupciones.</p>
                        </div>
                    </div>
                </div>
                <!-- Categoria 2 -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="{{ asset('assets/image/Categoria2.jpg') }}"
                            class="card-img-top" alt="Categoria 2">
                        <div class="card-body">
                            <h5 class="card-title">LAPTOS</h5>
                            <p class="card-text">El soporte técnico de laptops se centra en mantener, reparar y optimizar
                                estos equipos portátiles. Incluye instalación y actualización de software, diagnóstico y
                                solución de problemas, mantenimiento preventivo, asistencia al usuario y medidas de
                                seguridad, asegurando que las laptops funcionen de forma eficiente, confiable y segura en
                                cualquier entorno.</p>
                        </div>
                    </div>
                </div>
                <!-- Categoria 3 -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="{{ asset('assets/image/Categoria3.jpeg') }}" class="card-img-top" alt="Categoria 3">
                        <div class="card-body">
                            <h5 class="card-title">CELULARES</h5>
                            <p class="card-text">El soporte técnico de celulares se ocupa de mantener, reparar y optimizar
                                dispositivos móviles. Incluye instalación y actualización de aplicaciones, diagnóstico y
                                solución de problemas de software y hardware, mantenimiento preventivo, asistencia al
                                usuario y protección de la información, garantizando que los celulares funcionen de manera
                                confiable, eficiente y segura.</p>
                        </div>
                    </div>
                </div>
                <!-- Categoria 4 -->
                <div class="row d-flex justify-content-center">
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="{{ asset('assets/image/Categoria4.jpg') }}" class="card-img-top" alt="Categoria 4">
                            <div class="card-body">
                                <h5 class="card-title">TABLETS</h5>
                                <p class="card-text">El soporte técnico de tablets se dedica a mantener, reparar y optimizar
                                    estos dispositivos portátiles. Incluye instalación y actualización de software,
                                    diagnóstico y solución de problemas, mantenimiento preventivo, asistencia al usuario y
                                    medidas de seguridad, asegurando un funcionamiento confiable, eficiente y seguro en todo
                                    momento.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Categoria 5 -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="{{ asset('assets/image/Categoria5.jpeg') }}" class="card-img-top"
                                alt="Categoria 5">
                            <div class="card-body">
                                <h5 class="card-title">IMPRESORAS</h5>
                                <p class="card-text">El soporte técnico de impresoras se encarga de mantener, reparar y
                                    optimizar estos equipos. Incluye instalación y configuración de drivers, diagnóstico y
                                    solución de problemas mecánicos y de impresión, mantenimiento preventivo, asistencia al
                                    usuario y medidas de seguridad, garantizando impresiones confiables, de calidad y un
                                    funcionamiento eficiente.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Sección de testimonios -->
    {{-- <section class="testimonials text-center bg-light py-5">
        <h2>Testimonios</h2>

        <!-- Contenedor del carrusel -->
        <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <!-- Primer Slide (Primeras tres columnas de testimonios) -->
                <div class="carousel-item active">
                    <div class="row">
                        <!-- Testimonio 1 -->
                        <div class="col-md-4">
                            <div class="testimonial">
                                <img src="{{ asset('assets/image/hombre1.jpg') }}" class="rounded-circle img-fluid"
                                    alt="Persona 1">
                                <p class="testimonial-text"> "Excelente servicio. Mi computadora quedó como nueva y el
                                    proceso fue rápido y seguro."</p>
                                <h5>Juan Pérez</h5>
                                <small>Cliente Satisfecho</small>
                            </div>
                        </div>
                        <!-- Testimonio 2 -->
                        <div class="col-md-4">
                            <div class="testimonial">
                                <img src="{{ asset('assets/image/mujer1.jpg') }}" class="rounded-circle img-fluid"
                                    alt="Persona 2">
                                <p class="testimonial-text">"Me ayudaron a instalar todo el software que necesitaba y
                                    optimizaron mi laptop. 100% recomendado."</p>
                                <h5>Carolina Rivas</h5>
                                <small>Servicio de Software</small>
                            </div>
                        </div>
                        <!-- Testimonio 3 -->
                        <div class="col-md-4">
                            <div class="testimonial">
                                <img src="{{ asset('assets/image/hombre2.jpg') }}" class="rounded-circle img-fluid"
                                    alt="Persona 3">
                                <p class="testimonial-text">"Excelente atención. Solucionaron mi problema de red en minutos
                                    y ahora todo funciona perfecto."</p>
                                <h5>Carlos Rodríguez</h5>
                                <small>Cliente Empresa</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Segundo Slide (Próximas tres columnas de testimonios) -->
                <div class="carousel-item">
                    <div class="row">
                        <!-- Testimonio 4 -->
                        <div class="col-md-4">
                            <div class="testimonial">
                                <img src="{{ asset('assets/image/mujer2.jpg') }}" class="rounded-circle img-fluid"
                                    alt="Persona 4">
                                <p class="testimonial-text">"Muy profesionales. Detectaron el fallo en mi PC rápidamente y
                                    el costo fue justo. Excelente servicio."
                                </p>
                                <h5>Ana López</h5>
                                <small>Cliente Satisfecho</small>
                            </div>
                        </div>
                        <!-- Testimonio 5 -->
                        <div class="col-md-4">
                            <div class="testimonial">
                                <img src="{{ asset('assets/image/hombre3.jpg') }}" class="rounded-circle img-fluid"
                                    alt="Persona 5">
                                <p class="testimonial-text">"Gracias al servicio de mantenimiento, mi computadora ahora es
                                    mucho más rápida. ¡Muy recomendado!"</p>
                                <h5>Pedro Martínez</h5>
                                <small>Servicio de Mantenimiento</small>
                            </div>
                        </div>
                        <!-- Testimonio 6 -->
                        <div class="col-md-4">
                            <div class="testimonial">
                                <img src="{{ asset('assets/image/mujer3.jp') }}g" class="rounded-circle img-fluid"
                                    alt="Persona 6">
                                <p class="testimonial-text">"El equipo fue amable y eficiente. La instalación del software
                                    fue perfecta y sin complicaciones."</p>
                                <h5>Laura Gómez</h5>
                                <small>Instalación de Software</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Controles del Carrusel -->
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section> --}}
@endsection
@section('scripts')

@endsection
