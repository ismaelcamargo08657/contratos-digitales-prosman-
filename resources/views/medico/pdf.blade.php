<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expediente Médico</title>
    <style>
        @page { margin: 1.5cm 2cm; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 13px;
            line-height: 1.4;
            color: #2c3e50;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #0056b3;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #0056b3;
            margin: 0;
            text-transform: uppercase;
            font-size: 20px;
        }
        .info-colaborador {
            background-color: #f8f9fa;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
        }
        
        /* --- ESTILOS DE LA TARJETA CERRADA --- */
        .tarjeta {
            border: 1px solid #b8c2cc;
            border-radius: 6px;
            margin-bottom: 15px;
            padding: 12px;
            background-color: #ffffff;
            /* Evita que el PDF parta la tarjeta a la mitad en el salto de página */
            page-break-inside: avoid; 
        }
        .tarjeta-pregunta {
            font-weight: bold;
            font-size: 14px;
            color: #222;
            margin-bottom: 8px;
            display: block;
        }
        .tarjeta-respuesta {
            display: inline-block;
            background-color: #0056b3;
            color: #ffffff;
            font-weight: bold;
            padding: 3px 10px;
            border-radius: 4px;
            text-transform: uppercase;
            font-size: 12px;
        }
        .tarjeta-detalle {
            margin-top: 10px;
            padding: 10px;
            background-color: #f1f5f9;
            border-left: 4px solid #f59e0b; /* Una línea naranja para resaltar el comentario */
            border-radius: 0 4px 4px 0;
            color: #333;
            font-size: 12.5px;
        }
        .detalle-label {
            font-weight: bold;
            color: #555;
            display: block;
            margin-bottom: 3px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Expediente Médico y de Alergias</h1>
    </div>

    <div class="info-colaborador">
        <strong>ID Colaborador:</strong> {{ $cuestionario->idColaborador }} <br>
        <strong>Fecha de Registro:</strong> {{ $cuestionario->created_at->format('d/m/Y H:i') }}
    </div>

    @php
        $preguntasAgrupadas = [];
        $clavePrincipalActual = null;

        // Recorremos el diccionario para mantener el orden oficial
        foreach($diccionarioPreguntas as $clave => $textoPregunta) {
            $respuesta = $cuestionario->respuestas[$clave] ?? null;
            $esDetalle = (str_contains($clave, 'detalle') || str_contains($clave, 'especifique') || str_contains($clave, 'motivo') || str_contains($clave, 'descripcion') || str_contains($clave, 'cuales') || str_contains($clave, 'cual'));

            if (!$esDetalle) {
                $clavePrincipalActual = $clave;
                if (!empty($respuesta)) {
                    $preguntasAgrupadas[$clavePrincipalActual] = [
                        'pregunta' => $textoPregunta,
                        'respuesta' => $respuesta,
                        'detalles' => []
                    ];
                }
            } else {
                // Si es un detalle, lo metemos dentro de la pregunta principal anterior
                if ($clavePrincipalActual && isset($preguntasAgrupadas[$clavePrincipalActual]) && !empty($respuesta)) {
                    $preguntasAgrupadas[$clavePrincipalActual]['detalles'][] = [
                        'label' => $textoPregunta,
                        'texto' => $respuesta
                    ];
                }
            }
        }
    @endphp

    @foreach($preguntasAgrupadas as $item)
        <div class="tarjeta">
            <span class="tarjeta-pregunta">{{ $item['pregunta'] }}</span>
            
            <span class="tarjeta-respuesta">Respuesta: {{ $item['respuesta'] }}</span>

            @if(count($item['detalles']) > 0)
                @foreach($item['detalles'] as $detalle)
                    <div class="tarjeta-detalle">
                        <span class="detalle-label">{{ $detalle['label'] }}</span>
                        {{ $detalle['texto'] }}
                    </div>
                @endforeach
            @endif
        </div>
    @endforeach

    <div style="margin-top: 40px; text-align: center; width: 100%; page-break-inside: avoid;">
        <div style="width: 300px; margin: 0 auto;">
            
            <div style="height: 120px; margin-bottom: 10px;">
                @php
                    $rutaFirma = public_path('storage/Datos_Colaborador/' . $idColaborador . '/historial/firmas_colaborador/firma_' . $idColaborador . '.png');
                @endphp

                @if(file_exists($rutaFirma))
                    <img src="{{ $rutaFirma }}" style="max-height: 100%; max-width: 100%;">
                @else
                    <div style="margin-top: 80px; color: red;">(Firma no encontrada)</div>
                @endif
            </div>

            <div style="border-top: 1px solid #333; padding-top: 5px;">
                <span style="font-weight: bold; text-transform: uppercase; font-size: 14px; display: block;">
                    {{ $nombreCompleto }}
                </span>
                <span style="color: #666; font-size: 11px;">TRABAJADOR</span>
            </div>
            
        </div>
    </div>

</body>
</html>