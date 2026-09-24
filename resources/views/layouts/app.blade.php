<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

   
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PROSMAN') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo1.png') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/inicio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/solicitud_empleo.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://unpkg.com/peerjs@1.5.2/dist/peerjs.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>

    <script src="{{ asset('js/ine-preview.js') }}"></script>
    <script src="{{ asset('js/firma.js') }}"></script>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>

    <!-- ========================================== -->
    <!-- WIDGET DEL MODO ESPEJO (CALL CENTER)       -->
    <!-- ========================================== -->
    @if(session('modo_espejo'))
        <div id="widget-espejo" class="card shadow-lg border-2 border-warning"
            style="position: fixed; bottom: 20px; left: 20px; z-index: 9999; width: 320px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-dark m-0"><i class="fa-solid fa-user-secret text-warning me-2"></i>Modo Espejo</h6>
                    <span class="badge bg-warning text-dark"><i class="fa-solid fa-eye me-1"></i>Lectura</span>
                </div>
                <p class="small text-muted mb-3" style="line-height: 1.2;">
                    Viendo pantalla de:<br>
                    <strong class="text-primary">{{ session('espejo_nombre') }}</strong>
                </p>

                <!-- Cuadro de Mensaje Personalizado -->
                <div class="mb-3 p-2 bg-light rounded border">
                    <label class="form-label text-muted fw-bold mb-1" style="font-size: 11px;">Enviar instrucción al usuario:</label>
                    <textarea id="texto-alerta" class="form-control form-control-sm mb-2" rows="2" placeholder="Ej. Por favor firma el recuadro inferior..."></textarea>
                    
                    <!-- Botón con ID para poder animarlo -->
                    <button id="btn-enviar-aviso" type="button" onclick="enviarMensajePersonalizado()" class="btn btn-sm btn-info w-100 fw-bold text-white shadow-sm">
                        <i class="fa-solid fa-paper-plane me-1"></i> Enviar aviso
                    </button>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('callcenter.sincronizar') }}" class="btn btn-sm btn-outline-dark w-50 fw-bold">
                        <i class="fa-solid fa-rotate-right me-1"></i> Actualizar
                    </a>
                    <a href="{{ route('callcenter.salir_espejo') }}" class="btn btn-sm btn-danger w-50 fw-bold">
                        <i class="fa-solid fa-power-off me-1"></i> Salir
                    </a>

                    
                </div>
            </div>
        </div>

        <script>
            // Función AJAX con animación de "Enviando..."
            function enviarMensajePersonalizado() {
                const mensajeInput = document.getElementById('texto-alerta');
                const btn = document.getElementById('btn-enviar-aviso');
                const mensaje = mensajeInput.value;
                const idColaborador = '{{ session("espejo_idColaborador", 0) }}';

                if (!mensaje.trim()) {
                    Swal.fire({ icon: 'error', title: 'Campo vacío', text: 'Escribe una instrucción para el colaborador.', timer: 1500, showConfirmButton: false });
                    return;
                }

                // 1. Cambiamos el botón a modo "Cargando"
                const textoOriginal = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Enviando...';
                btn.disabled = true;

                // 2. Mandamos el mensaje por URL (GET) de forma segura
                const urlSegura = '{{ url("callcenter/espejo/alerta") }}/' + idColaborador + '?mensaje=' + encodeURIComponent(mensaje);

                fetch(urlSegura)
                .then(response => response.json())
                .then(data => {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Aviso enviado!',
                        text: 'El colaborador lo verá en su pantalla en unos segundos.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    mensajeInput.value = ''; // Limpiamos el texto
                })
                .catch(error => console.error('Error:', error))
                .finally(() => {
                    // 3. Restauramos el botón a la normalidad
                    btn.innerHTML = textoOriginal;
                    btn.disabled = false;
                });
            }

            // INTERCEPTOR DE CLICS
            document.addEventListener('click', function (e) {
                if (e.target.closest('#widget-espejo')) return;
                if (e.target.closest('a[href*="logout"]') || e.target.closest('#logout-form')) return;
                if (e.target.closest('.swal2-container')) return;

                const isButton = e.target.closest('button');
                const isLink = e.target.closest('a');
                const isInput = e.target.closest('input, select, textarea');

                if (isInput || isButton || (isLink && !isLink.classList.contains('nav-link') && !isLink.classList.contains('navbar-brand'))) {
                    e.preventDefault();  
                    e.stopPropagation(); 
                    Swal.fire({
                        icon: 'warning',
                        title: 'Modo Espejo Activo',
                        text: 'No puedes hacer clic en botones de acción por el colaborador.',
                        confirmButtonColor: '#212529',
                        confirmButtonText: 'Entendido'
                    });
                }
            }, true);

            // BLOQUEO VISUAL
            document.addEventListener('DOMContentLoaded', function () {
                const inputs = document.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    if(!input.closest('#widget-espejo')){
                        input.style.pointerEvents = 'none';
                        input.setAttribute('readonly', true);
                    }
                });
            });

// MOTOR 1: El Call Center jala los datos cada 2 segundos y llena los inputs
          // MOTOR 1: El Call Center jala los datos y DIBUJA las fotos
            const targetId = '{{ session("espejo_idColaborador", 0) }}';
            if (targetId > 0) {
                setInterval(function() {
                    fetch('{{ url("callcenter/espejo/get-form") }}/' + targetId)
                    .then(res => res.json())
                    .then(data => {
                        for (const [name, value] of Object.entries(data)) {
                            
                            // A) ES UNA FOTO (INE o Foto de Firma)
                            if (name.startsWith('img_preview_')) {
                                const imgId = name.replace('img_', '');
                                const imgEl = document.getElementById(imgId);
                                // Si la imagen es nueva, la pintamos
                                if (imgEl && imgEl.src !== value) {
                                    imgEl.src = value;
                                    imgEl.classList.remove('d-none');
                                    
                                    // Ocultamos el ícono de la camarita
                                    const iconId = imgId.replace('preview_', 'icon_');
                                    const iconEl = document.getElementById(iconId);
                                    if(iconEl) iconEl.classList.add('d-none');
                                }
                            } 
                            // B) ES UN DIBUJO (Canvas de Firma)
                            else if (name === 'canvas_firma') {
                                const canvasEl = document.getElementById('signature-pad');
                                if (canvasEl && value) {
                                    const ctx = canvasEl.getContext('2d');
                                    const img = new Image();
                                    img.onload = function() {
                                        ctx.clearRect(0, 0, canvasEl.width, canvasEl.height);
                                        ctx.drawImage(img, 0, 0, canvasEl.width, canvasEl.height);
                                    };
                                    img.src = value;
                                }
                            } 
                            // C) SON TEXTOS O BOTONES NORMALES
                            else {
                                const inputs = document.querySelectorAll(`[name="${name}"]`);
                                inputs.forEach(input => {
                                    if (input.type === 'checkbox' || input.type === 'radio') {
                                        if (input.value == value && !input.checked) {
                                            input.checked = true;
                                            input.dispatchEvent(new Event('change', { bubbles: true }));
                                        }
                                    } else {
                                        if (input.value !== value) {
                                            input.value = value;
                                            input.dispatchEvent(new Event('input', { bubbles: true }));
                                            input.dispatchEvent(new Event('change', { bubbles: true }));
                                        }
                                    }
                                });
                            }
                        }
                    }).catch(e => console.log('Sincronizando pantalla...'));
                }, 2000);
            }


            // MOTOR 2: El colaborador envía sus textos y FOTOS
            @if(!session('modo_espejo'))
            let lastSentData = {}; // Memoria para no gastar internet enviando lo mismo 2 veces

            setInterval(function() {
                let formData = {};
                
                // 1. Atrapamos textos y radios normales
                document.querySelectorAll('input:not([name="_token"]):not([type="password"]):not([type="file"]), select, textarea').forEach(el => {
                    if (el.name) {
                        let val = (el.type === 'checkbox' || el.type === 'radio') ? (el.checked ? el.value : null) : el.value;
                        if (val !== null && lastSentData[el.name] !== val) {
                            formData[el.name] = val;
                            lastSentData[el.name] = val;
                        }
                    }
                });

                // 2. Atrapamos FOTOS (Anverso, Reverso, Foto Firma)
                ['preview_anverso', 'preview_reverso', 'preview_firma_foto'].forEach(id => {
                    const img = document.getElementById(id);
                    // Si ya cargaron una foto (la cadena base64 es larga) y es diferente a la última
                    if (img && img.src && img.src.length > 100) {
                        if (lastSentData[id] !== img.src) {
                            formData['img_' + id] = img.src;
                            lastSentData[id] = img.src; // Guardamos registro para no reenviarla a los 2 segundos
                        }
                    }
                });

                // 3. Atrapamos el DIBUJO DE LA FIRMA (Canvas)
                const canvas = document.getElementById('signature-pad');
                if (canvas) {
                    const canvasData = canvas.toDataURL();
                    // Enviamos solo si ya hay trazos reales (un canvas vacío pesa unos ~2500 caracteres)
                    if (canvasData.length > 3000 && lastSentData['canvas_firma'] !== canvasData) {
                        formData['canvas_firma'] = canvasData;
                        lastSentData['canvas_firma'] = canvasData;
                    }
                }

                // 4. Si hubo algún cambio (texto o foto), disparamos la petición
                if(Object.keys(formData).length > 0) {
                    fetch('{{ route("callcenter.sync_form") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(formData)
                    }).catch(e => console.log('Transfiriendo archivos...'));
                }
            }, 2000);
            @endif



        </script>
    @endif
    <!-- ========================================== -->

    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark bg-transparent shadow-sm shadow">
            <div class="container">
                <a class="navbar-brand text-dark" href="{{ url('/') }}">
                    {{ config('app.name', 'PROSMAN') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto"></ul>
                    <ul class="navbar-nav ms-auto">
                        @guest
                        @else
                            @if(Auth::user()->idColaborador == 262)
                                <li class="nav-item d-flex align-items-center me-3">
                                    <a class="btn btn-primary btn-sm rounded-pill fw-bold shadow-sm" href="{{ route('callcenter.dashboard') }}">
                                        <i class="fa-solid fa-headset me-1"></i> Panel Call Center
                                    </a>
                                </li>
                            @endif

                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle text-dark" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->correo }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item text-dark" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> {{ __('Cerrar Sesión') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <!-- Scripts Generales -->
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

    <script>
        function abrirSoporte() {
            const width = 500;
            const height = 700;
            const left = (screen.width - width) / 2;
            const top = (screen.height - height) / 2;

            window.open(
                "{{ route('soporte.vivo') }}",
                "SoporteEnVivo",
                `width=${width},height=${height},top=${top},left=${left},menubar=no,toolbar=no,location=no,status=no`
            );
        }
    </script>

    <!-- ========================================== -->
    <!-- ANTENA RECEPTORA (SOLO COLABORADORES)      -->
    <!-- ========================================== -->
    @if(!session('modo_espejo') && Auth::check())
        <script>
            setInterval(function() {
                fetch('{{ route("callcenter.check_alerta") }}', {
                    headers: {
                        'Cache-Control': 'no-cache', 
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data && data.alerta) {
                        Swal.fire({
                            icon: 'warning',
                            title: '¡Mensaje de tu Asesora!',
                            text: data.alerta,
                            confirmButtonColor: '#0d6efd',
                            confirmButtonText: 'Entendido'
                        });
                    }
                })
                .catch(error => console.log('Sondeo inactivo...'));
            }, 5000); 


            // MOTOR 2: El colaborador envía todo lo que teclea cada 2 segundos
            setInterval(function() {
                let formData = {};
                // Agarramos todos los inputs de la pantalla (excepto los ocultos y contraseñas por seguridad)
                document.querySelectorAll('input:not([type="hidden"]):not([type="password"]), select, textarea').forEach(el => {
                    if (el.name) {
                        if (el.type === 'checkbox' || el.type === 'radio') {
                            if (el.checked) formData[el.name] = el.value;
                        } else {
                            formData[el.name] = el.value;
                        }
                    }
                });

                // Si hay datos en la pantalla, los mandamos al servidor
                if(Object.keys(formData).length > 0) {
                    fetch('{{ route("callcenter.sync_form") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(formData)
                    }).catch(e => console.log('Transfiriendo teclas...'));
                }
            }, 2000);
        </script>
    @endif
    <!-- ========================================== -->
</body>
</html>