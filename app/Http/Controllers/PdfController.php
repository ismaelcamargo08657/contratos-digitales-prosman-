<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PdfController extends Controller
{
    public function generar()
    {
        $idColaborador = auth()->user()->idColaborador;

        $data = DB::selectOne("
            SELECT 
                col.Nombre, col.Apellido_Paterno, col.Apellido_Materno, col.Email, col.Fecha_Nacimiento,
                col.Sexo, col.Direccion, col.Colonia, comp.Puesto, comp.RFC, comp.CURP,
                comp.Emergencia_Nombre, comp.Fecha_Ingreso, comp.fecha_ingreso_Inicial,
                comp.proyecto_Asignado, ce.Nombre AS Nombre_Cedis, ce.Direccion AS Direccion_Cedis,
                ce.Responsable AS Responsable_Cedis
            FROM nxgcommx_intranet_cya.colaborador col
            LEFT JOIN nxgcommx_intranet_cya.complementos comp ON comp.id_colaborador = col.idColaborador
            LEFT JOIN nxgcommx_intranet_cya.cedis ce ON comp.zona = ce.id
            WHERE col.idColaborador = ? LIMIT 1
        ", [$idColaborador]);

        if (!$data) abort(404, "No se encontró información del colaborador.");

        $contrato = DB::table('contratos')->where('idColaborador', $idColaborador)->first();
        if (!$contrato) abort(404, "No existe registro de contrato para este colaborador.");
        if ($contrato->pdf_status == 0) abort(403, "El contrato ya fue generado.");

        $evento = DB::connection('teamwork')
            ->table('evento')
            ->where('colaborador_id', $idColaborador)
            ->orderByDesc('created_at')
            ->first();

        if (!$evento) abort(404, "No se encontró el tipo de contrato.");

        $vistaContrato = match ((int)$evento->tipo_contrato) {
            1 => 'contrats.contrato_pdf',
            2 => 'contrats.contrato_preterminadoPDF',
            3 => 'contrats.cubres_pdf',
            default => abort(404, "Tipo de contrato no válido para generar PDF."),
        };

        if ((int)$evento->tipo_contrato === 3) {
            $vistaAnexo = 'pdfanexos.anexocubresPDF';
        } else {
            $vistaAnexo = match ((int)$data->proyecto_Asignado) {
                1 => 'pdfanexos.anexocyaPDF',
                2 => 'pdfanexos.anexostalisisPDF',
                3 => 'pdfanexos.anexosaforePDF',
                4 => 'pdfanexos.anexofarmacosPDF',
                5 => 'pdfanexos.anexounidPDF',
                6 => 'pdfanexos.anexodiregoPDF',
                default => null,
            };
        }

        $fechaIngreso = Carbon::parse($data->Fecha_Ingreso)->locale('es');

        $datosVista = [
            'nombreCompleto' => $data->Nombre . ' ' . $data->Apellido_Paterno . ' ' . $data->Apellido_Materno,
            'puesto' => $data->Puesto ?? "SIN PUESTO",
            'idColaborador' => $idColaborador,
            'estatus_contratoDigital' => $contrato->status_contratos ?? 1,
            'status_anexos' => $contrato->status_anexos ?? 1,
            'Fecha_Nacimiento' => $data->Fecha_Nacimiento,
            'Sexo' => $data->Sexo,
            'claveLector' => $contrato->clave_lector,
            'domicilio' => trim(($data->Direccion ?? '') . ($data->Colonia ? ', ' . $data->Colonia : '')),
            'rfc' => $data->RFC,
            'curp' => $data->CURP,
            'beneficiario' => $data->Emergencia_Nombre,
            'email' => $data->Email,
            'estado_civil' => $contrato->estado_civil ?? 'NO DEFINIDO',
            'fechaIngreso' => $fechaIngreso,
            'fechaIngresoInicial' => $data->fecha_ingreso_Inicial ? Carbon::parse($data->fecha_ingreso_Inicial)->locale('es') : null,
            'fechaFinContrato' => $fechaIngreso->copy()->addDays(30),
            'nombreCedis' => $data->Nombre_Cedis ?? "SIN CEDIS",
            'direccionCedis' => $data->Direccion_Cedis ?? "SIN DIRECCIÓN DE CEDIS",
            'responsableCedis' => $data->Responsable_Cedis ?? "SIN RESPONSABLE",
        ];

        $htmlContrato = view($vistaContrato, $datosVista)->render();

        if ($vistaAnexo) {
            $htmlAnexo = view($vistaAnexo, $datosVista)->render();
            $htmlContratoLimpio = str_ireplace(['</body>', '</html>'], '', $htmlContrato);
            $htmlAnexoLimpio = preg_replace('/^.*?<body[^>]*>/is', '', $htmlAnexo);
            $htmlCombinado = $htmlContratoLimpio . '<div style="page-break-before: always;"></div>' . $htmlAnexoLimpio;
        } else {
            $htmlCombinado = $htmlContrato;
        }

        $pdf = Pdf::loadHTML($htmlCombinado);
        $pdfContent = $pdf->output();

        // --- RUTA 1: En el historial del proyecto (Datos_Colaborador) ---
        $pathActual = storage_path("app/public/Datos_Colaborador/{$idColaborador}/historial/contrato_actual/");
        $pathPasados = storage_path("app/public/Datos_Colaborador/{$idColaborador}/historial/contratos_pasados/");

        File::ensureDirectoryExists($pathActual);
        File::ensureDirectoryExists($pathPasados);

        $currentFilePath = $pathActual . "contrato_{$idColaborador}.pdf";

        if (File::exists($currentFilePath)) {
            $timestamp = date('Y-m-d_H-i-s');
            File::move($currentFilePath, $pathPasados . "contrato_{$idColaborador}_{$timestamp}.pdf");
        }

        File::put($currentFilePath, $pdfContent);


        
        $rutaColaboradores = storage_path("app/public/Colaboradores/{$idColaborador}/Contratos/");

        if (!File::exists($rutaColaboradores)) {
            File::makeDirectory($rutaColaboradores, 0777, true, true);
        }

        File::put($rutaColaboradores . "contrato_{$idColaborador}.pdf", $pdfContent);


        // Actualizar estados en base de datos
        DB::table('contratos')
            ->where('idColaborador', $idColaborador)
            ->update(['pdf_status' => 0]);

        DB::table('documentos')
            ->where('id_usuario', $idColaborador)
            ->update(['Contrato_Digital' => '1']);

        return $pdf->download("contrato_{$idColaborador}.pdf");
    }
}