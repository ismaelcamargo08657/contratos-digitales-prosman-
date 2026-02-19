<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PdfController extends Controller
{
    public function generar()
    {

        $idColaborador = auth()->user()->idColaborador;


        $data = DB::selectOne("
            SELECT 
                col.Nombre,
                col.Apellido_Paterno,
                col.Apellido_Materno,
                col.Email,
                col.Edad,
                col.Sexo,
                col.Direccion,
                col.Colonia,
                comp.Puesto,
                comp.RFC,
                comp.CURP,
                comp.Emergencia_Nombre,
                comp.Fecha_Ingreso,
                comp.fecha_ingreso_Inicial
            FROM nxgcommx_intranet_cya.colaborador col
            LEFT JOIN nxgcommx_intranet_cya.complementos comp
                ON comp.id_colaborador = col.idColaborador
            WHERE col.idColaborador = ?
            LIMIT 1
        ", [$idColaborador]);

        if (!$data) {
            abort(404, "No se encontró información del colaborador.");
        }

        $contrato = DB::table('contratos')
            ->where('idColaborador', $idColaborador)
            ->first();

        if (!$contrato) {
            abort(404, "No existe registro de contrato para este colaborador.");
        }

        if ($contrato->pdf_status == 0) {
            abort(403, "El contrato ya fue generado.");
        }

        $evento = DB::connection('teamwork')
            ->table('evento')
            ->where('colaborador_id', $idColaborador)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$evento) {
            abort(404, "No se encontró el tipo de contrato.");
        }




        if ($evento->tipo_contrato == 1) {
            $vistaContrato = 'contrats.contrato_pdf';
        } elseif ($evento->tipo_contrato == 2) {
            $vistaContrato = 'contrats.contrato_preterminadoPDF';
        } elseif ($evento->tipo_contrato == 3) {
            $vistaContrato = 'contrats.cubres_pdf';
        } else {
            abort(404, "Tipo de contrato no válido para generar PDF.");
        }

        $fechaIngreso = Carbon::parse($data->Fecha_Ingreso)->locale('es');



        $fechaIngreso = Carbon::parse($data->Fecha_Ingreso)->locale('es');
        $fechaIngresoInicial = $data->fecha_ingreso_Inicial ? Carbon::parse($data->fecha_ingreso_Inicial)->locale('es') : null;
        $fechaFinContrato = $fechaIngreso->copy()->addDays(30);

        $nombreCompleto = $data->Nombre . ' ' . $data->Apellido_Paterno . ' ' . $data->Apellido_Materno;

        $domicilio = trim(
            ($data->Direccion ?? '') .
                ($data->Colonia ? ', ' . $data->Colonia : '')
        );

        $pdf = Pdf::loadView($vistaContrato, [
            'nombreCompleto' => $nombreCompleto,
            'puesto' => $data->Puesto ?? "SIN PUESTO",
            'idColaborador' => $idColaborador,
            'estatus_contratoDigital' => $contrato->status_contratos ?? 1,
            'status_anexos' => $contrato->status_anexos ?? 1,
            'edad' => $data->Edad,
            'Sexo' => $data->Sexo,
            'claveLector' => $contrato->clave_lector,
            'domicilio' => $domicilio,
            'rfc' => $data->RFC,
            'curp' => $data->CURP,
            'beneficiario' => $data->Emergencia_Nombre,
            'email' => $data->Email,
            'estado_civil' => $contrato->estado_civil ?? 'NO DEFINIDO',
            'fechaIngreso' => $fechaIngreso,
            'fechaIngresoInicial' => $fechaIngresoInicial,
            'fechaFinContrato' => $fechaFinContrato
        ]);


        $pdfContent = $pdf->output();


        $basePath = storage_path("app/public/Datos_Colaborador/$idColaborador/historial/");
        $pathActual = $basePath . "contrato_actual/";
        $pathPasados = $basePath . "contratos_pasados/";

        if (!file_exists($pathActual)) mkdir($pathActual, 0777, true);
        if (!file_exists($pathPasados)) mkdir($pathPasados, 0777, true);

        $currentFileName = "contrato_{$idColaborador}.pdf";
        $currentFilePath = $pathActual . $currentFileName;


        if (file_exists($currentFilePath)) {
            $timestamp = date('Y-m-d_H-i-s');
            rename($currentFilePath, $pathPasados . "contrato_{$idColaborador}_{$timestamp}.pdf");
        }


        file_put_contents($currentFilePath, $pdfContent);



        $rutaExterna = "C:/wamp64/www/ca/storage/app/public/Colaboradores/{$idColaborador}/";


        if (!file_exists($rutaExterna)) {
            mkdir($rutaExterna, 0777, true);
        }

        file_put_contents($rutaExterna . "Contrato_Digital.pdf", $pdfContent);



        DB::table('contratos')
            ->join('documentos', 'documentos.id_usuario', 'contratos.idColaborador')
            ->where('idColaborador', $idColaborador)
            ->update(['pdf_status' => 0, 'Contrato_Digital' => 1]);



        DB::table('documentos')
            ->where('id_usuario', $idColaborador)
            ->update(['Contrato_Digital' => 1]);


        return $pdf->stream("contrato_{$idColaborador}.pdf");
    }
}
