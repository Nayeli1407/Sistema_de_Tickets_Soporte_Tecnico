<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }} ?V-2">
    <link rel="shortcut icon" sizes="32x32" href="{{ asset('assets/image/icono.png') }}" type="image/x-icon">
    <link rel="icon" sizes="32x32" href="{{ asset('assets/image/Logo ST.png') }}" type="image/x-icon">
</head>

<body>
    <header>
        <div class="header-top d-flex justify-content-between px-4">
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <div class="col-6 text-right d-flex justify-content-end">
                <!-- Iconos de acceso y registro -->
                <a href="{{ route('filament.dashboard.auth.login') }}" class="btn btn-light btn-circle me-3"
                    title="Acceso">
                    <i class="fas fa-sign-in-alt"></i>
                </a>
                <a href="/register" class="btn btn-light btn-circle" title="Registro">
                    <i class="fas fa-user-plus"></i>
                </a>
            </div>
        </div>
        {{-- section menu --}}
        @include('partials.menu')
    </header>

    @yield('contenido')

    <section id="contacto">
        <footer class="footer">

            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <h5>Acerca de Nosotros</h5>
                        <p>Nos especializamos en ofrecer soporte técnico integral para todo
                            tipo de dispositivos tecnológicos, incluyendo computadoras, laptops, tablets, celulares e
                            impresoras.</p>
                    </div>
                    <div class="col-md-3">
                        <h5>Datos de Contacto</h5>
                        <p><i class="fas fa-envelope"></i> st@empresa.com</p>
                        <p><i class="fas fa-phone"></i> +593 987579758</p>
                        <p><i class="fas fa-map-marker-alt"></i> Quito, Valle de lo Chillos</p>
                    </div>
                    <div class="col-md-3">
                        <h5>Políticas</h5>
                        <a href="#">Políticas de Uso</a><br>
                        <a href="#">Términos y Condiciones</a>
                    </div>
                    <div class="col-md-3">
                        <h5>Redes Sociales</h5>
                        <a href="#"><i class="fab fa-facebook"></i> Facebook</a><br>
                        <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
                    </div>
                </div>
            </div>
        </footer>
    </section>
    <!-- Sección de Copyright -->
    <section class="copyright bg-dark text-white text-center py-3">
        <p>&copy; 2025 Tu Empresa. Todos los derechos reservados. Desing by <a href=""
                class="text-white text-decoration-none">Neocenter</a></p>
    </section>
    <button class="back-to-top" onclick="window.scrollTo({ top: 0, behavior: 'smooth' });">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>

</html>
