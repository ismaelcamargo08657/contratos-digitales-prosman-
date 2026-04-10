<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soporte en Vivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <script src="https://unpkg.com/peerjs@1.5.2/dist/peerjs.min.js"></script>
</head>
<body class="bg-light">

    <div class="container py-4">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-primary text-white rounded-top-4 text-center py-3">
                <h5 class="card-title fw-bold mb-0">
                    <i class="fa-solid fa-headphones me-2"></i>Soporte en Vivo
                </h5>
            </div>
            
            <div class="card-body text-center p-4">
                <p class="mb-4">Para que nuestro asesor de contact center pueda ayudarte a generar tu contrato digital, necesitamos que compartas tu pantalla. Haz clic en el botón de abajo y selecciona "Permitir" en la ventana emergente.</p>

                <button id="btn-compartir-pantalla" class="btn btn-primary btn-lg fw-bold px-4 rounded-pill shadow-sm">
                    <i class="fa-solid fa-desktop me-2"></i> Compartir mi pantalla
                </button>

                <div id="status-compartir" class="mt-4 d-none">
                    <div class="alert alert-primary d-flex align-items-center" role="alert">
                        <div class="spinner-grow spinner-grow-sm text-danger me-2" role="status"></div>
                        <div>
                            <strong>¡Transmisión activa!</strong> El asesor de contac center ahora puede ver tu pantalla.
                        </div>
                    </div>
                    <video id="mi-pantalla-preview" class="w-100 rounded border shadow-sm mt-2" autoplay playsinline muted></video>
                </div>
            </div>
        </div>
    </div>
<script>
 
    const idColaborador = "{{ $idColaborador }}";
    
    let localStream = null;
    let peer = null;
    let llamadaActiva = null;

    document.getElementById('btn-compartir-pantalla').addEventListener('click', async function() {
        const btnIniciar = this;
        const statusDiv = document.getElementById('status-compartir');
        const videoPreview = document.getElementById('mi-pantalla-preview');

        try {
            localStream = await navigator.mediaDevices.getDisplayMedia({
                video: { cursor: "always" },
                audio: false
            });
            
            videoPreview.srcObject = localStream;
            btnIniciar.classList.add('d-none');
            statusDiv.classList.remove('d-none');

            peer = new Peer();

          
            peer.on('error', function(err) {
                if (err.type === 'peer-unavailable') {
                    const aQuienLlame = 'asesor-' + idColaborador;
                    alert("Falló la conexión. no se encuentra el ID: [" + aQuienLlame + "] pero no está disponible.");
                    
             
                    if(localStream) localStream.getTracks().forEach(track => track.stop());
                    btnIniciar.classList.remove('d-none');
                    statusDiv.classList.add('d-none');
                    videoPreview.srcObject = null;
                }
            });

            peer.on('open', function(id) {
                const idAsesor = 'asesor-' + idColaborador;
                
                
                console.log("====================================");
                console.log("SOY PAOLA Y ESTOY LLAMANDO A: " + idAsesor);
                console.log("====================================");
                
                llamadaActiva = peer.call(idAsesor, localStream);
            });

            localStream.getVideoTracks()[0].onended = function() {
                btnIniciar.classList.remove('d-none');
                statusDiv.classList.add('d-none');
                videoPreview.srcObject = null;
                if(llamadaActiva) llamadaActiva.close();
                if(peer) peer.destroy(); 
            };

        } catch (error) {
            console.error("Error al compartir: ", error);
        }
    });
</script>
</body>
</html>


