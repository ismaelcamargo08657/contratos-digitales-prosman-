<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PROSMAN') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo1.png') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/inicio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/solicitud_empleo.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://unpkg.com/peerjs@1.5.2/dist/peerjs.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>

    <script src="{{ asset('js/ine-preview.js') }}"></script>
    <script src="{{ asset('js/firma.js') }}"></script>



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark bg-transparent shadow-sm shadow">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'PROSMAN') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links si esta autenticado-->
                        @guest
                            {{-- @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif --}}
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle text-light" href="#"
                                    role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                    v-pre>
                                    {{ Auth::user()->correo }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> {{ __('Cerrar Sesión') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>

                            </li>
                        @endguest

                        <div class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050;">
                            <button type="button"
                                class="btn btn-primary btn-lg rounded-circle shadow-lg d-flex justify-content-center align-items-center"
                                style="width: 65px; height: 65px;" data-bs-toggle="modal"
                                data-bs-target="#soporteModal">
                                <i class="fa-solid fa-headset fs-3"></i>
                            </button>
                        </div>

                        <div class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050;">
                            <button type="button"
                                class="btn btn-primary btn-lg rounded-circle shadow-lg d-flex justify-content-center align-items-center"
                                style="width: 65px; height: 65px;" data-bs-toggle="modal"
                                data-bs-target="#soporteModal">
                                <i class="fa-solid fa-headset fs-3"></i>
                            </button>
                        </div>

                        <div class="modal fade" id="soporteModal" tabindex="-1" aria-labelledby="soporteModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4">
                                    <div class="modal-header bg-primary text-white rounded-top-4">
                                        <h5 class="modal-title fw-bold" id="soporteModalLabel">
                                            <i class="fa-solid fa-headphones me-2"></i>Soporte en Vivo
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center p-4">
                                        <p class="mb-4">Para que nuestro asesor de contac center pueda ayudarte a
                                            generar su contrato digital, necesitamos que
                                            compartas tu pantalla. Haz clic en el botón de abajo y selecciona "Permitir"
                                            en la ventana emergente.</p>

                                        <button id="btn-compartir-pantalla"
                                            class="btn btn-primary btn-lg fw-bold px-4 rounded-pill shadow-sm">
                                            <i class="fa-solid fa-desktop me-2"></i> Compartir mi pantalla
                                        </button>

                                        <div id="status-compartir" class="mt-4 d-none">
                                            <div class="alert alert-primary d-flex align-items-center" role="alert">
                                                <div class="spinner-grow spinner-grow-sm text-danger me-2"
                                                    role="status"></div>
                                                <div>
                                                    <strong>¡Transmisión activa!</strong> El asesor de contac center
                                                    ahora puede ver tu
                                                    pantalla.
                                                </div>
                                            </div>
                                            <video id="mi-pantalla-preview"
                                                class="w-100 rounded border shadow-sm mt-2" autoplay playsinline
                                                muted></video>

                                            <button id="btn-detener-pantalla"
                                                class="btn btn-outline-danger btn-sm mt-3">
                                                <i class="fa-solid fa-stop me-1"></i> Detener transmisión
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <script>
                             const idColaborador = "{{ auth()->id() }}"; 
                            let localStream = null;
                            let peer = null;

                            document.getElementById('btn-compartir-pantalla').addEventListener('click', async function() {
                                const btnIniciar = this;
                                const statusDiv = document.getElementById('status-compartir');
                                const videoPreview = document.getElementById('mi-pantalla-preview');

                                try {

                                    localStream = await navigator.mediaDevices.getDisplayMedia({
                                        video: {
                                            cursor: "always"
                                        },
                                        audio: false
                                    });
                                    videoPreview.srcObject = localStream;

                                    btnIniciar.classList.add('d-none');
                                    statusDiv.classList.remove('d-none');


                                    peer = new Peer('colaborador-' + idColaborador);

                                    peer.on('open', function(id) {
                                        console.log('Esperando conexión en el canal: ' + id);
                                    });


                                    peer.on('call', function(call) {
                                        console.log("¡El Contac Center está pidiendo ver la pantalla!");

                                        call.answer(localStream);
                                    });

                                    localStream.getVideoTracks()[0].onended = function() {
                                        detenerCompartir(btnIniciar, statusDiv, videoPreview);
                                    };

                                } catch (error) {
                                    console.error("Error al compartir: ", error);
                                    alert("No se pudo acceder a tu pantalla.");
                                }
                            });
                        </script>





                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/modal.js') }}"></script>
    <script src="{{ asset('js/btn-close.js') }}"></script>
    <script src="{{ asset('js/validaciones.js') }}" defer></script>
    <script src="{{ asset('js/getLocalStorageData.js') }}"></script>
    <script src="{{ asset('js/getDataCookies.js') }}"></script>
    <script src="{{ asset('js/flujoValidarIne.js') }}"></script>
    <script src="{{ asset('js/complementoValidacion.js') }}" defer></script>
    <script src="{{ asset('js/firmaDigital.js') }}"></script>
    <script src="{{ asset('js/firmLocalStorage.js') }}"></script>
    <script src="{{ asset('js/validacionSolicitudEmpleo.js') }}"></script>
    <script src="{{ asset('js/validacionesCuestionarioMedico.js') }}"></script>
    <script src="{{ asset('js/deshabilitarBotonesMain.js') }}"></script>
    <script src="{{ asset('js/cuestionario.js') }}"></script>

</body>

</html>
