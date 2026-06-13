@extends('layouts.app')

@section('content')
    <main class="container my-4">

        <div class="card shadow-lg border-0 rounded-4 p-4">


            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold mb-0">
                    <i class="fa-solid fa-id-card me-2"></i>
                    Instrucciones para subir tu INE y firma digital
                </h2>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-danger btn-sm rounded-pill shadow-sm" onclick="location.reload();">
                        <i class="fa-solid fa-rotate me-1"></i> Recargar
                    </button>

                    <a href="{{ route('contrats.main') }}" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i> Atrás
                    </a>
                </div>
            </div>



            <div class="row g-4">

                <div class="col-md-6">
                    <div class="instruction-box p-4 border rounded shadow-sm bg-white h-100">

                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-card-image me-2"></i>
                            1.- Subir el anverso del INE
                        </h5>

                        <ul class="small mb-3">
                            <li>1 - Presiona "Seleccionar archivo".</li>
                            <li>2 - Captura o elige una foto clara del anverso de tu INE.</li>
                            <li>3 - Asegúrate de que la imagen sea legible antes de continuar.</li>
                        </ul>

                        <img src="{{ asset('img/ine2.png') }}" alt="Anverso del INE" class="img-fluid rounded shadow-sm"
                            style="max-width: 225px; display: block; margin: 0 auto;">

                    </div>
                </div>


                <div class="col-md-6">
                    <div class="instruction-box p-4 border rounded shadow-sm bg-white h-100">

                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-card-text text-success me-2"></i>
                            2.- Subir el reverso del INE
                        </h5>

                        <ul class="small mb-3">
                            <li>1 - Presiona "Seleccionar archivo".</li>
                            <li>2 - Captura o elige una foto clara del reverso de tu INE (la parte posterior con el código
                                QR y datos adicionales).</li>
                            <li>3 - Verifica que la imagen sea visible y no borrosa.</li>
                        </ul>


                        <img src="{{ asset('img/ine1.png') }}" alt="Reverso del INE" class="img-fluid rounded shadow-sm"
                            style="max-width: 225px; display: block; margin: 0 auto;">

                    </div>
                </div>


                <div class="col-md-6">
                    <div class="instruction-box p-4 border rounded shadow-sm bg-white h-100">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-pencil-square text-warning me-2"></i>
                            3.- Realizar tu firma digital
                        </h5>

                        <ul class="small mb-3">
                            <li>1 - Usa el recuadro gris para dibujar tu firma con el dedo o con un mouse de computadora.
                            </li>
                            <li>2 - Intenta que tu firma sea lo más similar posible a la de tu identificación oficial.</li>
                        </ul>


                        <img src="{{ asset('img/firmaimagen.png') }}" alt="Ejemplo de firma digital"
                            class="img-fluid rounded shadow-sm" style="max-width: 225px; display: block; margin: 0 auto;">

                    </div>
                </div>


                <div class="col-md-6">
                    <div class="instruction-box p-4 border rounded shadow-sm bg-white h-100">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-check-circle-fill text-primary me-2"></i>
                            4.- Finalizar
                        </h5>

                        <ul class="small mb-0">
                            <li>1 - Revisa que ambas imágenes sean correctas antes de subirlas y que tu firma esté bien
                                hecha.</li>
                            <li>2 - Cuando todo esté en orden, presiona el botón "Guardar firma" para continuar el proceso.
                            </li>
                        </ul>


                        <img src="{{ asset('img/firma4.png') }}" alt="Instrucción para finalizar"
                            class="img-fluid rounded shadow-sm mt-3"
                            style="max-width: 225px; display: block; margin: 0 auto;">

                    </div>
                </div>

            </div>

            @if ($status_ine == 0 && $status_firma == 0)
                <div class="alert alert-primary text-center mt-4">
                    <strong>¡Proceso completado!</strong><br>
                    Has subido correctamente tus fotos del INE y tu firma digital.
                </div>
            @endif

            @if ($status_ine == 2)
                <div class="alert alert-primary text-center mt-4 shadow-sm">
                    <div class="d-flex flex-column align-items-center">
                        <div class="spinner-border text-primary mb-3" role="status">
                            <span class="visually-hidden">Validando...</span>
                        </div>

                        <h5 class="fw-bold mb-3">Estamos validando tu INE</h5>

                        <div class="bg-white border border-primary rounded p-3 mb-3 shadow-sm w-100"
                            style="max-width: 600px;">
                            <p class="text-muted small mb-3 fw-bold">Documentos enviados:</p>

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <p class="mb-1 small fw-semibold text-secondary">Parte frontal</p>
                                    <img src="{{ asset('storage/Datos_Colaborador/' . auth()->user()->idColaborador . '/ine_anverso_' . auth()->user()->idColaborador . '.jpg') }}"
                                        alt="INE Anverso" class="img-fluid rounded border border-2 border-light shadow-sm"
                                        style="max-height: 140px; object-fit: contain;">
                                </div>

                                <div class="col-12 col-md-6">
                                    <p class="mb-1 small fw-semibold text-secondary">Parte trasera</p>
                                    <img src="{{ asset('storage/Datos_Colaborador/' . auth()->user()->idColaborador . '/ine_reverso_' . auth()->user()->idColaborador . '.jpg') }}"
                                        alt="INE Reverso" class="img-fluid rounded border border-2 border-light shadow-sm"
                                        style="max-height: 140px; object-fit: contain;">
                                </div>
                            </div>
                        </div>
                        <p class="mb-0 small">
                            Tus documentos fueron recibidos correctamente.<br>
                            Este proceso puede tardar unos minutos.<br>
                        </p>
                    </div>
                </div>
            @endif

            @if ($status_ine == 3)
                <div class="alert alert-danger text-center mt-4">
                    <div class="d-flex flex-column align-items-center">
                        <i class="fa-solid fa-circle-xmark fa-3x text-danger mb-3"></i>

                        <h5 class="fw-bold mb-1">Tu INE fue rechazada</h5>

                        <p class="mb-3 small">
                            La validación de tu identificación no fue exitosa. <br>
                            Por favor, asegúrate de que la INE se vea correctamente y este vigente.
                        </p>

                        <form action="{{ route('ine.resetear') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-arrow-clockwise me-1"></i> Volver a intentar
                            </button>
                        </form>
                    </div>
                </div>
            @endif


            <hr class="my-4">


            @if ($status_ine == 1)
                <form id="formIne" method="POST" action="{{ route('guardar.ine') }}" enctype="multipart/form-data"
                    class="card p-4 shadow-sm">
                    @csrf
                    <input type="hidden" name="idColaborador" value="{{ auth()->user()->idColaborador }}">

                    <div class="row text-center">
                        <div class="col-md-6 mb-4">
                            <label class="form-label d-block fw-bold">Parte Frontal (Anverso)</label>
                            <div class="upload-placeholder border rounded p-3 bg-light"
                                onclick="document.getElementById('ine_anverso').click();"
                                style="cursor: pointer; border-style: dashed !important;">
                                <img id="preview_anverso" src="#" class="img-fluid rounded d-none mb-2"
                                    style="max-height: 150px;">
                                <div id="icon_anverso">
                                    <i class="bi bi-camera-fill fs-1 text-secondary btn-lg"></i>
                                    <p class="small text-muted mb-0">Toca para tomar foto o subir</p>
                                </div>
                            </div>
                            <input type="file" class="d-none" name="ine_anverso" id="ine_anverso" accept="image/*"
                                capture="environment" required
                                onchange="previewImage(this, 'preview_anverso', 'icon_anverso')">
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label d-block fw-bold">Parte Trasera (Reverso)</label>
                            <div class="upload-placeholder border rounded p-3 bg-light"
                                onclick="document.getElementById('ine_reverso').click();"
                                style="cursor: pointer; border-style: dashed !important;">
                                <img id="preview_reverso" src="#" class="img-fluid rounded d-none mb-2"
                                    style="max-height: 150px;">
                                <div id="icon_reverso">
                                    <i class="bi bi-camera-fill fs-1 text-secondary btn-lg "></i>
                                    <p class="small text-muted mb-0">Toca para tomar foto</p>
                                </div>
                            </div>
                            <input type="file" class="d-none" name="ine_reverso" id="ine_reverso" accept="image/*"
                                capture="environment" required
                                onchange="previewImage(this, 'preview_reverso', 'icon_reverso')">
                        </div>
                    </div>

                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm" id="btn_subir">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i>Enviar fotos de Identificación
                        </button>
                    </div>
                </form>
            @endif











            <hr class="my-4">



            @if ($status_ine == 0 && $status_firma == 1)
                <section id="firmadiv" class="p-4 bg-light rounded shadow-sm my-4">
                    <h3 class="fw-bold mb-4 text-center">Firme su documento en 3 pasos:</h3>

                    <div class="mb-4">
                        <h4 class=" fw-bold">1. Dibuje su firma aquí abajo </h4>
                        <canvas id="signature-pad"
                            class="border border-3 border-dark rounded bg-secondary w-100 shadow-sm"
                            style="height: 250px; cursor: crosshair;"></canvas>
                    </div>

                    <div class="mb-4">
                        <h4 class="text-danger fw-bold">2. ¿Se equivocó? (Opcional)</h4>
                        <button type="button" id="clear" class="btn btn-outline-danger btn-lg w-100">
                            Haga clic aquí para borrar y empezar de nuevo
                        </button>
                    </div>

                    <form id="firmForm" method="POST" action="{{ route('guardar.firma') }}">
                        @csrf
                        <input type="hidden" name="idColaborador" value="{{ auth()->user()->idColaborador }}">
                        <input type="hidden" name="firma" id="firma">

                        <h4 class="text-primary fw-bold">3. ¿Terminó?</h4>
                        <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fs-4 fw-bold shadow">
                            GUARDAR MI FIRMA
                        </button>
                    </form>
                </section>
            @endif

            @if ($status_ine == 0 && $status_firma == 2)
                <div class="alert alert-warning text-center mt-4 shadow-sm">
                    <div class="d-flex flex-column align-items-center">
                        <div class="spinner-border text-warning mb-3" role="status">
                            <span class="visually-hidden">Validando...</span>
                        </div>
                        <h5 class="fw-bold mb-3">Estamos validando tu firma digital</h5>

                        <div class="bg-white border border-warning rounded p-3 mb-3 shadow-sm w-100"
                            style="max-width: 400px;">
                            <p class="text-muted small mb-2 fw-bold">Firma enviada:</p>


                            <img src="{{ asset('storage/Datos_Colaborador/' . auth()->user()->idColaborador . '/historial/firmas_colaborador/firma_' . auth()->user()->idColaborador . '.png') }}"
                                alt="Previsualización de tu firma"
                                class="img-fluid border-bottom border-2 border-dark pb-1" style="max-height: 120px;">
                        </div>

                        <p class="mb-0 small">
                            Tu firma fue recibida y está en proceso de revisión.<br>
                            Por favor, sé paciente.
                        </p>
                    </div>
                </div>
            @endif

            @if ($status_ine == 0 && $status_firma == 3)
                <div class="alert alert-danger text-center mt-4">
                    <div class="d-flex flex-column align-items-center">
                        <i class="fa-solid fa-file-signature fa-3x text-danger mb-3"></i>
                        <h5 class="fw-bold mb-1">Tu firma fue rechazada</h5>
                        <p class="mb-3 small">
                            La firma que realizaste no cumple con los requisitos (puede ser muy diferente a la de tu INE o
                            poco legible).
                        </p>

                        <form action="{{ route('firma.resetear') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-eraser-fill me-1"></i> Volver a firmar
                            </button>
                        </form>
                    </div>
                </div>
            @endif




        </div>
    </main>




    <script>
        async function previewImage(input, previewId, iconId) {
            if (!input.files || input.files.length === 0) return;

            let originalFile = input.files[0];
            let preview = document.getElementById(previewId);
            let icon = document.getElementById(iconId);


            const options = {
                maxSizeMB: 0.2,
                maxWidthOrHeight: 1200,
                useWebWorker: true
            };

            try {

                icon.innerHTML = `
                <div class="spinner-border text-primary mb-2" role="status"></div>
                <p class="small text-muted mb-0">Mostrando foto espere por favor...</p>
            `;


                const compressedFile = await imageCompression(originalFile, options);


                let dataTransfer = new DataTransfer();
                dataTransfer.items.add(new File([compressedFile], compressedFile.name, {
                    type: compressedFile.type,
                    lastModified: Date.now()
                }));
                input.files = dataTransfer.files;


                let reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    icon.classList.add('d-none');
                };
                reader.readAsDataURL(compressedFile);

            } catch (error) {
                console.error('Error al comprimir la imagen:', error);
                alert("Hubo un error al optimizar la imagen. Intenta de nuevo.");
                icon.innerHTML = `
                <i class="bi bi-camera-fill fs-1 text-danger btn-lg"></i>
                <p class="small text-danger mb-0">Error. Toca de nuevo.</p>
            `;
            }
        }
    </script>
@endsection
