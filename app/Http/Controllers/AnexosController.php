<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AnexosController extends Controller
{

    private function obtenerDatosAnexos()
    {
        $idColaborador = auth()->user()->idColaborador;

        $data = DB::selectOne("
            SELECT Fecha_Nacimiento,
                col.Nombre,
                col.Apellido_Paterno,
                col.Apellido_Materno,
                comp.Fecha_Ingreso,
                comp.Puesto,
                ce.Nombre AS Nombre_Cedis,
                ce.Direccion AS Direccion_Cedis,
                ce.Responsable AS Responsable_Cedis
            FROM nxgcommx_intranet_cya.colaborador col
            LEFT JOIN nxgcommx_intranet_cya.complementos comp
                ON comp.id_colaborador = col.idColaborador
            LEFT JOIN nxgcommx_intranet_cya.cedis ce
                ON comp.zona = ce.id
            WHERE col.idColaborador = ?
            LIMIT 1
        ", [$idColaborador]);

        $contrato = DB::table('contratos')
            ->where('idColaborador', $idColaborador)
            ->first();

        return [
            'idColaborador' => $idColaborador,
            'nombreCompleto' => $data->Nombre . ' ' . $data->Apellido_Paterno . ' ' . $data->Apellido_Materno,
            'puesto' => $data->Puesto ?? "SIN PUESTO",
            'fechaIngreso' => $data->Fecha_Ingreso ?? "SIN FECHA",
            'nombreCedis' => $data->Nombre_Cedis ?? "SIN CEDIS",
            'direccionCedis' => $data->Direccion_Cedis ?? "SIN DIRECCIÓN DE CEDIS",
            'responsableCedis' => $data->Responsable_Cedis ?? "SIN RESPONSABLE",
            'status_anexos' => $contrato->status_anexos ?? 1,
        ];
    }

     
    public function mostrarCya()
    {
        $datos = $this->obtenerDatosAnexos();
        return view('contrats.anexos.anexoscya', $datos);
    }

    public function mostrarAfore()
    {
        $datos = $this->obtenerDatosAnexos();
        return view('contrats.anexos.anexosafore', $datos);
    }

    public function mostrarFarmacos()
    {
        $datos = $this->obtenerDatosAnexos();
        return view('contrats.anexos.anexosfarmacos', $datos);
    }

    public function mostrarUnid()
    {
        $datos = $this->obtenerDatosAnexos();
        return view('contrats.anexos.anexosunid', $datos);
    }
    
    public function mostrarTalisis()
    {
        $datos = $this->obtenerDatosAnexos();
        return view('contrats.anexos.anexostalisis', $datos);
    }

    public function mostrarDirego()
    {
        $datos = $this->obtenerDatosAnexos();
        return view('contrats.anexos.anexosdirego', $datos);
    }


public function mostrarCubres()
{
    $datos = $this->obtenerDatosAnexos();
    return view('contrats.anexos.anexoscubres', $datos);
}



    public function aceptarAnexo()
    {
        $idColaborador = auth()->user()->idColaborador;

        DB::table('contratos')
            ->where('idColaborador', $idColaborador)
            ->update(['status_anexos' => 0]);

  return redirect()->route('main')->with('success', 'Has aceptado correctamente tus anexos.');
    }
}

    //public function aceptarAnexo()
    //{
        //$idColaborador = auth()->user()->idColaborador;

        //DB::table('contratos')
          //  ->where('idColaborador', $idColaborador)
            //->update(['status_anexos' => 0]);

        //return redirect()->back()->with('success', '¡Has aceptado los anexos!');
   // }





   










