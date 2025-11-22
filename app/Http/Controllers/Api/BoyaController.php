<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Boya;
use App\Models\pH;
use App\Models\Conductividad;
use App\Models\Temperatura;
use App\Models\Turbidez;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BoyaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validar los datos recibidos
            $validated = $request->validate([
                'id_boya' => 'required|integer|exists:boyas,id',
                'nivel_ph' => 'required|numeric',
                'nivel_conductividad' => 'required|numeric|min:0',
                'nivel_turbidez' => 'required|numeric|min:0',
                'nivel_temperatura' => 'required|numeric'
            ]);

            DB::beginTransaction();

            // Crear registro en la tabla pH - SIN fecha_medicion
            $ph = pH::create([
                'id_boya' => $validated['id_boya'],
                'nivel_ph' => $validated['nivel_ph']
            ]);

            // Crear registro en la tabla Conductividad - SIN fecha_medicion
            $conductividad = Conductividad::create([
                'id_boya' => $validated['id_boya'],
                'nivel_conductividad' => $validated['nivel_conductividad']
            ]);

            // Crear registro en la tabla Turbidez - SIN fecha_medicion
            $turbidez = Turbidez::create([
                'id_boya' => $validated['id_boya'],
                'nivel_turbidez' => $validated['nivel_turbidez']
            ]);

            // Crear registro en la tabla Temperatura - SIN fecha_medicion
            $temperatura = Temperatura::create([
                'id_boya' => $validated['id_boya'],
                'nivel_temperatura' => $validated['nivel_temperatura']
            ]);

            DB::commit();

            // Retornar respuesta exitosa
            return response()->json([
                'message' => 'Datos de la boya registrados exitosamente',
                'data' => [
                    'ph' => $ph,
                    'conductividad' => $conductividad,
                    'turbidez' => $turbidez,
                    'temperatura' => $temperatura
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al registrar datos de la boya: ' . $e->getMessage());

            return response()->json([
                'message' => 'Error interno del servidor',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pH = pH::where('id_boya', $id)->latest()->first();
        $conductividad = Conductividad::where('id_boya', $id)->latest()->first();
        $temperatura = Temperatura::where('id_boya', $id)->latest()->first();
        $turbidez = Turbidez::where('id_boya', $id)->latest()->first();

        return response()->json([
            'message' => 'Últimos registros de la boya',
            'data' => [
                'ph' => $pH,
                'conductividad' => $conductividad,
                'temperatura' => $temperatura,
                'turbidez' => $turbidez
            ]
        ], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
