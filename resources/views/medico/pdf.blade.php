<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Expediente Médico - {{ $nombreCompleto }}</title>
    <style>
        @page {
            margin: 1cm 1.5cm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #334155;
            background-color: #fff;
        }


        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .header-table h1 {
            color: #0f172a;
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
            text-align: right;
        }


        .info-colaborador {
            background-color: #f8fafc;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }


        .seccion-titulo {
            background-color: #1e293b;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            margin: 25px 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .seccion-alergias {
            background-color: #be123c;
        }


        .tarjeta {
            border-left: 3px solid #cbd5e1;
            margin-bottom: 8px;
            padding: 8px 15px;
            background-color: #ffffff;
            page-break-inside: avoid;
        }

        .tarjeta-pregunta {
            font-weight: bold;
            color: #1e293b;
            display: block;
            font-size: 12.5px;
        }

        .tarjeta-respuesta {
            color: #2563eb;
            font-weight: bold;
            font-size: 12px;
        }


        .tarjeta-detalle {
            margin-top: 5px;
            padding: 6px 10px;
            background-color: #f1f5f9;
            border-radius: 4px;
            font-size: 11px;
            color: #475569;
            border-left: 2px solid #94a3b8;
        }


        .footer-firma {
            margin-top: 50px;
            text-align: center;
            page-break-inside: avoid;
        }

        .linea-firma {
            width: 280px;
            margin: 0 auto;
            border-top: 1px solid #333;
            padding-top: 5px;
        }
    </style>
</head>

<body>

    <table class="header-table">
        <tr>
            <td width="20%" align="left" valign="middle">
                <img src="{{ public_path('img/logo1.png') }}" alt="Logo" style="height: 60px;">
            </td>
            <td width="80%" align="right" valign="middle">
                <h1>Expediente Médico y de Alergias</h1>
            </td>
        </tr>
    </table>

    <div class="info-colaborador">
        <table width="100%">
            <tr>
                <td><strong>Colaborador:</strong> {{ $nombreCompleto }}</td>
                <td align="right"><strong>ID:</strong> {{ $cuestionario->idColaborador }}</td>
            </tr>
            <tr>
                <td><strong>Fecha de Registro:</strong> {{ $cuestionario->created_at->format('d/m/Y H:i') }}</td>
                <td></td>
            </tr>
        </table>
    </div>

    @php
        $generales = [];
        $alergias = [];
        $clavePrincipalActual = null;

        foreach ($diccionarioPreguntas as $clave => $textoPregunta) {
            $respuesta = $cuestionario->respuestas[$clave] ?? null;
            $esDetalle =
                str_contains($clave, 'detalle') ||
                str_contains($clave, 'especifique') ||
                str_contains($clave, 'motivo') ||
                str_contains($clave, 'descripcion') ||
                str_contains($clave, 'cuales') ||
                str_contains($clave, 'cual');

            if (!$esDetalle) {
                $clavePrincipalActual = $clave;
                if (!empty($respuesta)) {
                    $item = [
                        'pregunta' => $textoPregunta,
                        'respuesta' => $respuesta,
                        'detalles' => [],
                    ];

                    if (str_contains(strtolower($textoPregunta), 'alergia')) {
                        $alergias[$clavePrincipalActual] = $item;
                    } else {
                        $generales[$clavePrincipalActual] = $item;
                    }
                }
            } else {
                if ($clavePrincipalActual && !empty($respuesta)) {
                    if (isset($alergias[$clavePrincipalActual])) {
                        $alergias[$clavePrincipalActual]['detalles'][] = [
                            'label' => $textoPregunta,
                            'texto' => $respuesta,
                        ];
                    } elseif (isset($generales[$clavePrincipalActual])) {
                        $generales[$clavePrincipalActual]['detalles'][] = [
                            'label' => $textoPregunta,
                            'texto' => $respuesta,
                        ];
                    }
                }
            }
        }
    @endphp

    <div class="seccion-titulo">Antecedentes Médicos Generales</div>
    @foreach ($generales as $item)
        <div class="tarjeta">
            <span class="tarjeta-pregunta">{{ $item['pregunta'] }}</span>
            <span class="tarjeta-respuesta">Respuesta: {{ $item['respuesta'] }}</span>
            @foreach ($item['detalles'] as $detalle)
                <div class="tarjeta-detalle">
                    <strong>{{ $detalle['label'] }}:</strong> {{ $detalle['texto'] }}
                </div>
            @endforeach
        </div>
    @endforeach

    @if (count($alergias) > 0)
        <div class="seccion-titulo seccion-alergias">Información de Alergias</div>
        @foreach ($alergias as $item)
            <div class="tarjeta" style="border-left-color: #be123c;">
                <span class="tarjeta-pregunta">{{ $item['pregunta'] }}</span>
                <span class="tarjeta-respuesta" style="color: #be123c;">Respuesta: {{ $item['respuesta'] }}</span>
                @foreach ($item['detalles'] as $detalle)
                    <div class="tarjeta-detalle" style="background-color: #fff1f2; border-left-color: #be123c;">
                        <strong>{{ $detalle['label'] }}:</strong> {{ $detalle['texto'] }}
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif

    <div class="footer-firma">
        @php
            $rutaFirma = public_path(
                'storage/Datos_Colaborador/' .
                    $idColaborador .
                    '/historial/firmas_colaborador/firma_' .
                    $idColaborador .
                    '.png',
            );
        @endphp

        <div style="height: 100px;">
            @if (file_exists($rutaFirma))
                <img src="{{ $rutaFirma }}" style="max-height: 100%; max-width: 250px;">
            @else
                <div style="padding-top: 60px; color: #cbd5e1;">(Firma no disponible)</div>
            @endif
        </div>

        <div class="linea-firma">
            <strong style="text-transform: uppercase;">{{ $nombreCompleto }}</strong><br>
            <span style="font-size: 10px; color: #64748b;">FIRMA DEL TRABAJADOR</span>
        </div>
    </div>

</body>

</html>
