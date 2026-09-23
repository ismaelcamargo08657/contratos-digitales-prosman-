<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Facades\Image;


class INEController extends Controller
{
    public function guardarINE(Request $request)
    {
        try {

            ini_set('memory_limit', '512M');

            $request->validate([
                'idColaborador' => 'required|integer',

                'ine_anverso' => 'required|image|mimes:jpg,png,jpeg|max:25600',
                'ine_reverso' => 'required|image|mimes:jpg,png,jpeg|max:25600'
            ]);

            $id = $request->idColaborador;

            $folder = "public/Datos_Colaborador/$id";
            $historialFolder = "public/Datos_Colaborador/$id/historial";

            Storage::makeDirectory($folder);
            Storage::makeDirectory($historialFolder);

            $fecha = now()->format('Y-m-d_H-i-s');


            $names = ["ine_anverso_$id", "ine_reverso_$id"];
            foreach (Storage::files($folder) as $file) {
                foreach ($names as $name) {
                    if (strpos($file, $name) !== false) {
                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                        Storage::move($file, "$historialFolder/{$name}_$fecha.$ext");
                    }
                }
            }


            $manager = new ImageManager(new Driver());


            $anverso = $manager->read($request->file('ine_anverso'))
                ->orient()
                ->scaleDown(width: 1000)
                ->toJpeg(75);

            Storage::put(
                "$folder/ine_anverso_{$id}.jpg",
                (string) $anverso
            );

            $reverso = $manager->read($request->file('ine_reverso'))
                ->orient()
                ->scaleDown(width: 1000)
                ->toJpeg(75);

            Storage::put(
                "$folder/ine_reverso_{$id}.jpg",
                (string) $reverso
            );

            \DB::table('contratos')
                ->where('idColaborador', $id)
                ->update(['status_ine' => 2]);

            return back()->with('success', 'INE subida correctamente. Ahora está en validación.');
        } catch (\Throwable $th) {

            return back()->with('error', 'Error al guardar INE: ' . $th->getMessage() . ' en línea ' . $th->getLine());
        }
    }




    

    public function resetearINE(Request $request)
    {
        try {
            $id = auth()->user()->idColaborador;


            $statusIne = \DB::table('contratos')
                ->where('idColaborador', $id)
                ->value('status_ine');

            if ($statusIne != 3) {
                return back()->with('error', 'Tu INE no está en estado de rechazo.');
            }


            \DB::table('contratos')
                ->where('idColaborador', $id)
                ->update(['status_ine' => 1]);

            return back()->with('info', 'Por favor, sube nuevamente las fotos de tu INE asegurándote de que sean claras.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Ocurrió un error al intentar reiniciar el proceso.');
        }
    }
  public function guardarFirma(Request $request)
    {
        try {
            $request->validate([
                'idColaborador' => 'required|integer',
                'firma' => 'required|string|min:200'
            ], [
                'firma.required' => 'Debe firmar antes de guardar.',
                'firma.min' => 'La firma enviada no es válida.'
            ]);

            $id = $request->idColaborador;

            $status = \DB::table('contratos')
                ->where('idColaborador', $id)
                ->value('status_ine');

            if ($status != 0) {
                return back()->with('error', 'Tu INE no ha sido validada. No puedes firmar aún.');
            }

            $statusFirma = \DB::table('contratos')
                ->where('idColaborador', $id)
                ->value('status_firma');

            if ($statusFirma == 0) {
                return back()->with('error', 'Ya tienes una firma registrada. No puedes firmar nuevamente.');
            }

            // Validar que sea PNG (dibujo) o JPEG (foto optimizada)
            if (!preg_match('/^data:image\/(png|jpeg);base64,/', $request->firma)) {
                return back()->with('error', 'Formato de firma inválido.');
            }

            // Quitar el encabezado dinámicamente sin importar si es png o jpeg
            $image = preg_replace('/^data:image\/(png|jpeg);base64,/', '', $request->firma);
            $image = str_replace(' ', '+', $image);
            $decodedImage = base64_decode($image, true);

            if ($decodedImage === false || strlen($decodedImage) < 1000) {
                return back()->with('error', 'La firma está vacía o es inválida.');
            }

            $baseFolder = "public/Datos_Colaborador/$id";
            $historialFolder = "$baseFolder/historial";
            $firmasColaboradorFolder = "$historialFolder/firmas_colaborador";
            $firmasRegistradasFolder = "$historialFolder/firmas_registradas";

            \Storage::makeDirectory($baseFolder);
            \Storage::makeDirectory($historialFolder);
            \Storage::makeDirectory($firmasColaboradorFolder);
            \Storage::makeDirectory($firmasRegistradasFolder);

            $fileName = "firma_{$id}.png";
            $rutaActualFirma = "$firmasColaboradorFolder/$fileName";

            if (\Storage::exists($rutaActualFirma)) {
                $fecha = now()->format('Y-m-d_H-i-s');
                \Storage::move(
                    $rutaActualFirma,
                    "$firmasRegistradasFolder/firma_{$id}_{$fecha}.png"
                );
            }

            \Storage::put($rutaActualFirma, $decodedImage);

            \DB::table('contratos')
                ->where('idColaborador', $id)
                ->update(['status_firma' => 2]);

            return back()->with('success', 'Firma guardada correctamente.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Ocurrió un error al guardar la firma: ' . $th->getMessage());
        }
    }




    public function resetearFirma(Request $request)
    {
        try {
            $id = auth()->user()->idColaborador;

            $statusFirma = \DB::table('contratos')
                ->where('idColaborador', $id)
                ->value('status_firma');


            if ($statusFirma != 3) {
                return back()->with('error', 'Tu firma no está en estado de rechazo.');
            }


            \DB::table('contratos')
                ->where('idColaborador', $id)
                ->update(['status_firma' => 1]);

            return back()->with('info', 'Por favor, realiza nuevamente tu firma.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Ocurrió un error al intentar reiniciar la firma.');
        }
    }

    public function vistaIne()
    {
        try {

            $user = auth()->user();

            $contrato = \DB::table('contratos')
                ->where('idColaborador', $user->idColaborador)
                ->first();

            return view('contrats.firma_digital', [
                'status_ine' => $contrato->status_ine,
                'status_firma' => $contrato->status_firma
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Error al cargar la vista: ' . $th->getMessage());
        }
    }
}
